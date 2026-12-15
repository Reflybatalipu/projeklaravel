@extends('rw.layout')

@section('judul', 'Verifikasi Akun')

@section('hero')
    <p class="band-sapa">Ketua RW: {{ $user->nama }}</p>
    <h1 class="band-judul">@yield('judul', 'Verifikasi Akun') RW {{ $rw->nomor_rw ?? '-' }}</h1>
    <p class="band-sub">Periksa kecocokan identitas pendaftar akun baru di wilayah RW Anda sebelum menyetujui atau menolak pendaftaran.</p>
@endsection

@section('rw_content')

    {{-- =========================================================== --}}
    {{-- BAGIAN 1: PENDAFTAR MENUNGGU VERIFIKASI                     --}}
    {{-- =========================================================== --}}
    <div class="info-strip d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-person-check-fill text-primary fs-5 mt-1"></i>
            <div>
                <div class="fw-bold text-body-emphasis d-flex flex-wrap align-items-center gap-2">
                    <span>Pendaftar Akun Menunggu Verifikasi</span>
                    @if ($pendaftarPending->count() > 0)
                        <span class="lencana lencana-bahaya data-angka">
                            {{ $pendaftarPending->count() }} pending
                        </span>
                    @endif
                </div>
                <div class="small text-secondary">
                    Pastikan NIK, No. KK, dan nama kepala keluarga sesuai dengan warga di RW {{ $rw->nomor_rw ?? '-' }} sebelum memverifikasi akun.
                </div>
            </div>
        </div>
    </div>

    <div class="vstack gap-3 mb-5">
        @forelse ($pendaftarPending as $pendaftar)
            @php
                $kepala = $pendaftar->kartuKeluarga?->kepala;
                $namaPendaftar = $kepala?->nama_lengkap ?? $pendaftar->nama;
                $nik = $kepala?->nik ?? '-';
                $noKk = $pendaftar->kartuKeluarga?->no_kk ?? '-';
            @endphp

            <article class="kartu-item">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                    {{-- Kiri: Status, Nama, Detail Identitas --}}
                    <div class="min-w-0 flex-grow-1">
                        <div class="kartu-item-meta mb-2">
                            <span class="lencana lencana-peringatan">
                                <i class="bi bi-hourglass-split"></i> Menunggu Verifikasi
                            </span>
                            <span class="small text-secondary data-angka">
                                <i class="bi bi-clock"></i>
                                Daftar: {{ $pendaftar->created_at?->format('d-m-Y H:i') ?? '-' }}
                            </span>
                        </div>

                        <h2 class="h5 fw-bold mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-person-circle text-primary"></i>
                            <span class="text-break">{{ $namaPendaftar }}</span>
                        </h2>

                        <div class="kartu-item-meta">
                            <span class="chip-info data-angka">
                                <i class="bi bi-person-vcard"></i>
                                NIK: {{ $nik }}
                            </span>
                            <span class="chip-info data-angka">
                                <i class="bi bi-card-heading"></i>
                                No. KK: {{ $noKk }}
                            </span>
                            <span class="chip-info">
                                <i class="bi bi-at"></i>
                                {{ $pendaftar->username }}
                            </span>
                        </div>
                    </div>

                    {{-- Kanan: Aksi Verifikasi & Tolak --}}
                    <div class="d-flex flex-row flex-lg-column gap-2 flex-shrink-0 pt-2 pt-lg-0 border-top border-lg-0"
                         style="min-width: 140px;">
                        <form action="{{ route('rw.verifikasiAkun', $pendaftar->id) }}"
                              method="POST"
                              class="m-0 flex-grow-1 flex-lg-grow-0"
                              onsubmit="return confirm('Verifikasi akun {{ addslashes($pendaftar->username) }}?')">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm w-100">
                                <i class="bi bi-check-lg"></i> Verifikasi
                            </button>
                        </form>

                        <button type="button"
                                class="btn btn-bahaya btn-sm flex-grow-1 flex-lg-grow-0"
                                data-bs-toggle="modal"
                                data-bs-target="#modalTolakAkun"
                                data-action="{{ route('rw.tolakAkun', $pendaftar->id) }}"
                                data-nama="{{ $namaPendaftar }}"
                                data-username="{{ $pendaftar->username }}">
                            <i class="bi bi-x-lg"></i> Tolak
                        </button>
                    </div>
                </div>
            </article>
        @empty
            <div class="kartu text-center p-5">
                <i class="bi bi-check2-circle fs-1 text-primary"></i>
                <h3 class="h5 mt-3">Tidak ada pendaftar menunggu</h3>
                <p class="text-secondary mb-0">Semua pendaftaran akun warga di RW ini sudah selesai diverifikasi.</p>
            </div>
        @endforelse
    </div>

    {{-- =========================================================== --}}
    {{-- BAGIAN 2: RIWAYAT VERIFIKASI (20 TERAKHIR)                  --}}
    {{-- =========================================================== --}}
    <section class="kartu mb-4">
        <div class="kartu-isi">
            <h2 class="kartu-judul mb-3">
                <i class="bi bi-clock-history"></i> Riwayat Verifikasi Akun (20 Terakhir)
            </h2>

            <div class="tabel-bungkus">
                <table class="table tabel-kel tabel-kartu align-middle">
                    <thead>
                        <tr>
                            <th>Nama Kepala Keluarga</th>
                            <th>No. KK</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayatVerifikasi as $warga)
                            @php
                                $kepala = $warga->kartuKeluarga?->kepala;
                                $namaWarga = $kepala?->nama_lengkap ?? $warga->nama;
                                $nikWarga = $kepala?->nik ?? '-';
                                $noKkWarga = $warga->kartuKeluarga?->no_kk ?? '-';
                                $catatan = ($warga->status_verifikasi === 'ditolak' && $warga->alasan_penolakan)
                                    ? $warga->alasan_penolakan
                                    : '-';
                            @endphp
                            <tr>
                                <td data-label="Nama">
                                    <span class="nama-lipat fw-semibold"
                                          role="button"
                                          tabindex="0"
                                          title="Klik untuk tampilkan/sembunyikan nama lengkap"
                                          onclick="this.classList.toggle('terbuka')">
                                        {{ $namaWarga }}
                                    </span>
                                </td>
                                <td data-label="No. KK" class="data-angka text-nowrap">{{ $noKkWarga }}</td>
                                <td data-label="Status" class="text-center">
                                    @if ($warga->status_verifikasi === 'terverifikasi')
                                        <span class="lencana lencana-sukses">
                                            <i class="bi bi-check-circle-fill"></i> Terverifikasi
                                        </span>
                                    @elseif ($warga->status_verifikasi === 'ditolak')
                                        <span class="lencana lencana-bahaya">
                                            <i class="bi bi-x-circle-fill"></i> Ditolak
                                        </span>
                                    @else
                                        <span class="lencana lencana-abu">
                                            {{ ucfirst($warga->status_verifikasi) }}
                                        </span>
                                    @endif
                                </td>
                                <td data-label="Aksi" class="text-end text-nowrap">
                                    <button type="button"
                                            class="btn btn-outline-primary btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDetailVerifikasi"
                                            data-nama="{{ $namaWarga }}"
                                            data-nik="{{ $nikWarga }}"
                                            data-nokk="{{ $noKkWarga }}"
                                            data-username="{{ $warga->username }}"
                                            data-diproses="{{ $warga->verified_at?->format('d-m-Y H:i') ?? '-' }}"
                                            data-status="{{ $warga->status_verifikasi }}"
                                            data-catatan="{{ $catatan }}">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-4">
                                    Belum ada riwayat verifikasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Modal Tolak Akun (1 modal dinamis) --}}
    <div class="modal fade" id="modalTolakAkun" tabindex="-1" aria-labelledby="judulTolakAkun" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="formTolakAkun" class="modal-content">
                @csrf
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold mb-0" id="judulTolakAkun">
                        <i class="bi bi-x-circle text-danger me-1"></i> Alasan Penolakan Akun
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <p class="mb-2 text-secondary">Masukkan alasan penolakan pendaftaran akun untuk:</p>
                    <div class="p-3 rounded-3 border mb-3" style="background: var(--warna-latar);">
                        <div class="fw-bold text-body-emphasis" id="tolakNama"></div>
                        <small class="text-secondary" id="tolakUsername"></small>
                    </div>

                    <label for="alasan_penolakan" class="form-label">Alasan Penolakan</label>
                    <textarea id="alasan_penolakan"
                              name="alasan_penolakan"
                              class="form-control"
                              rows="4"
                              maxlength="255"
                              placeholder="Tuliskan alasan penolakan dengan jelas..."
                              required></textarea>
                    <div class="form-text">Maksimal 255 karakter.</div>
                </div>

                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-bahaya btn-sm">
                        <i class="bi bi-x-lg"></i> Konfirmasi Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Detail Riwayat Verifikasi (1 modal dinamis) --}}
    <div class="modal fade" id="modalDetailVerifikasi" tabindex="-1" aria-labelledby="judulDetailVerifikasi" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold mb-0" id="judulDetailVerifikasi">
                        <i class="bi bi-info-circle text-primary me-1"></i> Detail Riwayat Verifikasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <dl class="mb-0">
                        <div class="baris-data">
                            <dt>Nama Kepala Keluarga</dt>
                            <dd id="detailNama"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>NIK</dt>
                            <dd id="detailNik" class="data-angka"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>No. KK</dt>
                            <dd id="detailNoKk" class="data-angka"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Username</dt>
                            <dd id="detailUsername"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Waktu diproses</dt>
                            <dd id="detailDiproses" class="data-angka"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Status</dt>
                            <dd id="detailStatus"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Catatan</dt>
                            <dd id="detailCatatan"></dd>
                        </div>
                    </dl>
                </div>
                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.getElementById('modalTolakAkun')?.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;

            document.getElementById('formTolakAkun').action = btn.dataset.action;
            document.getElementById('tolakNama').textContent = btn.dataset.nama;
            document.getElementById('tolakUsername').textContent = 'Username: ' + btn.dataset.username;
            document.getElementById('alasan_penolakan').value = '';
        });

        document.getElementById('modalDetailVerifikasi')?.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;

            document.getElementById('detailNama').textContent = btn.dataset.nama;
            document.getElementById('detailNik').textContent = btn.dataset.nik;
            document.getElementById('detailNoKk').textContent = btn.dataset.nokk;
            document.getElementById('detailUsername').textContent = btn.dataset.username;
            document.getElementById('detailDiproses').textContent = btn.dataset.diproses;

            const status = btn.dataset.status;
            const elStatus = document.getElementById('detailStatus');
            if (status === 'terverifikasi') {
                elStatus.innerHTML = '<span class="lencana lencana-sukses"><i class="bi bi-check-circle-fill"></i> Terverifikasi</span>';
            } else if (status === 'ditolak') {
                elStatus.innerHTML = '<span class="lencana lencana-bahaya"><i class="bi bi-x-circle-fill"></i> Ditolak</span>';
            } else {
                elStatus.innerHTML = `<span class="lencana lencana-abu">${status}</span>`;
            }

            const elCatatan = document.getElementById('detailCatatan');
            elCatatan.textContent = btn.dataset.catatan;
            elCatatan.className = (status === 'ditolak' && btn.dataset.catatan !== '-')
                ? 'text-danger fw-medium'
                : 'text-secondary';
        });
    </script>
@endpush