@extends('rw.layout')

@section('judul', 'Pengajuan')

@section('hero')
    <p class="band-sapa">Ketua RW: {{ $user->nama }}</p>
    <h1 class="band-judul">@yield('judul', 'Pengajuan') RW {{ $rw->nomor_rw ?? '-' }}</h1>
    <p class="band-sub">Periksa detail pengajuan kependudukan warga lalu setujui atau tolak beserta alasannya.</p>
@endsection

@section('rw_content')
    @php
        $labelJenis = [
            'tambah_anggota' => 'Anggota Baru',
            'meninggal'      => 'Meninggal',
            'masuk'          => 'Mutasi Masuk',
            'keluar'         => 'Mutasi Keluar',
        ];
        $lencanaJenis = [
            'tambah_anggota' => 'lencana-sukses',
            'meninggal'      => 'lencana-abu',
            'masuk'          => 'lencana-netral',
            'keluar'         => 'lencana-peringatan',
        ];
        $tgl = fn ($v) => $v ? \Carbon\Carbon::parse($v)->format('d-m-Y') : '-';
        $namaPengajuan = fn ($p) => in_array($p->jenis, ['tambah_anggota', 'masuk'])
            ? ($p->data['nama_lengkap'] ?? '-')
            : ($p->penduduk->nama_lengkap ?? '-');
    @endphp

    {{-- SUB-TAB: 4 Jenis Pengajuan --}}
    <div class="nav tab-nav mb-4" role="tablist">
        @foreach ($daftarJenis as $j)
            @php $jumlah = $jumlahPerJenis[$j] ?? 0; @endphp
            <a href="{{ route('rw.pengajuan', ['jenis' => $j]) }}"
               role="tab"
               class="nav-link tab-btn {{ $jenis === $j ? 'active' : '' }}"
               aria-selected="{{ $jenis === $j ? 'true' : 'false' }}">
                <span>{{ $labelJenis[$j] }}</span>
                @if ($jumlah > 0)
                    <span class="lencana lencana-bahaya py-0 px-2 ms-1 data-angka">{{ $jumlah }}</span>
                @endif
            </a>
        @endforeach
    </div>

    {{-- Info Strip Antrean --}}
    <div class="info-strip d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-4">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-inbox-fill text-primary fs-5 mt-1"></i>
            <div>
                <div class="fw-bold text-body-emphasis d-flex flex-wrap align-items-center gap-2">
                    <span>Pengajuan Menunggu Validasi</span>
                    <span class="lencana {{ $lencanaJenis[$jenis] ?? 'lencana-netral' }}">
                        {{ $labelJenis[$jenis] }}
                    </span>
                </div>
                <div class="small text-secondary">
                    {{ $menunggu->count() }} pengajuan menunggu pemeriksaan Ketua RW.
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar Kartu Pengajuan Menunggu --}}
    <div class="vstack gap-3 mb-5">
        @forelse ($menunggu as $p)
            @php
                $isKepalaKeluarAtauMati = in_array($p->jenis, ['meninggal', 'keluar'])
                    && $p->penduduk?->hubungan_keluarga === 'Kepala Keluarga';
                $nama = $namaPengajuan($p);
            @endphp

            <article class="kartu-item">
                <div class="d-flex flex-column flex-lg-row align-items-lg-start justify-content-between gap-3">
                    {{-- Kiri: Info & Detail Pengajuan --}}
                    <div class="min-w-0 flex-grow-1">
                        <div class="kartu-item-meta mb-2">
                            <span class="lencana {{ $lencanaJenis[$p->jenis] ?? 'lencana-netral' }}">
                                {{ $labelJenis[$p->jenis] ?? ucfirst($p->jenis) }}
                            </span>
                            @if ($isKepalaKeluarAtauMati)
                                <span class="lencana lencana-bahaya">
                                    <i class="bi bi-exclamation-triangle-fill"></i> Kepala Keluarga
                                </span>
                            @endif
                            <span class="small text-secondary data-angka">
                                <i class="bi bi-calendar3"></i> {{ $p->created_at->format('d-m-Y') }}
                            </span>
                        </div>

                        <h2 class="h5 fw-bold mb-2 text-break">{{ $nama }}</h2>

                        <div class="kartu-item-meta mb-3">
                            <span class="chip-info data-angka">
                                <i class="bi bi-card-heading"></i>
                                KK: {{ $p->kartuKeluarga->no_kk ?? '-' }}
                            </span>
                            <span class="chip-info">
                                <i class="bi bi-house-door"></i>
                                Kepala: {{ $p->kartuKeluarga->kepala->nama_lengkap ?? '-' }}
                            </span>
                            @if (!empty($p->data['nik']))
                                <span class="chip-info data-angka">
                                    <i class="bi bi-person-vcard"></i>
                                    NIK: {{ $p->data['nik'] }}
                                </span>
                            @endif
                        </div>

                        {{-- Kotak Detail Peristiwa --}}
                        <div class="p-3 rounded-3 border small" style="background: var(--warna-latar);">
                            @if ($p->jenis === 'tambah_anggota')
                                <div>
                                    {{ $p->data['jenis_kelamin'] ?? '-' }},
                                    lahir di <strong>{{ $p->data['tempat_lahir'] ?? '-' }}</strong>,
                                    <span class="data-angka">{{ $tgl($p->data['tanggal_lahir'] ?? null) }}</span>
                                </div>

                            @elseif ($p->jenis === 'masuk')
                                <div>
                                    Pindah masuk <span class="data-angka fw-semibold">{{ $tgl($p->data['tanggal_mutasi'] ?? null) }}</span>
                                    dari <strong>{{ $p->data['alamat_asal'] ?? '-' }}</strong>
                                </div>
                                <div class="text-secondary mt-1">
                                    {{ $p->data['hubungan_keluarga'] ?? '-' }} ·
                                    {{ $p->data['jenis_kelamin'] ?? '-' }} ·
                                    Lahir {{ $p->data['tempat_lahir'] ?? '-' }}, {{ $tgl($p->data['tanggal_lahir'] ?? null) }}
                                </div>

                            @elseif ($p->jenis === 'keluar')
                                <div>
                                    Pindah keluar <span class="data-angka fw-semibold">{{ $tgl($p->data['tanggal_mutasi'] ?? null) }}</span>
                                    ke <strong>{{ $p->data['alamat_tujuan'] ?? '-' }}</strong>
                                </div>

                            @else
                                <div>
                                    Meninggal <span class="data-angka fw-semibold">{{ $tgl($p->data['tanggal_mutasi'] ?? null) }}</span>
                                    di <strong>{{ $p->data['tempat_meninggal'] ?? '-' }}</strong>
                                </div>
                            @endif

                            @if ($p->keterangan)
                                <div class="text-secondary mt-2 pt-2 border-top">
                                    <i class="bi bi-chat-left-text me-1"></i>
                                    <strong>Keterangan:</strong> {{ $p->keterangan }}
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Kanan: Aksi Setujui & Tolak --}}
                    <div class="d-flex flex-row flex-lg-column gap-2 flex-shrink-0 pt-2 pt-lg-0 border-top border-lg-0"
                         style="min-width: 140px;">
                        @if ($isKepalaKeluarAtauMati)
                            <button type="button"
                                    class="btn btn-success btn-sm flex-grow-1 flex-lg-grow-0"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalSetujui{{ $p->id }}">
                                <i class="bi bi-check-lg"></i> Setujui
                            </button>
                        @else
                            <form action="{{ route('rw.setujui', $p->id) }}"
                                  method="POST"
                                  class="m-0 flex-grow-1 flex-lg-grow-0"
                                  onsubmit="return confirm('Setujui pengajuan atas nama {{ addslashes($nama) }}?')">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm w-100">
                                    <i class="bi bi-check-lg"></i> Setujui
                                </button>
                            </form>
                        @endif

                        <button type="button"
                                class="btn btn-bahaya btn-sm flex-grow-1 flex-lg-grow-0"
                                data-bs-toggle="modal"
                                data-bs-target="#modalTolak"
                                data-action="{{ route('rw.tolak', $p->id) }}"
                                data-nama="{{ $nama }}">
                            <i class="bi bi-x-lg"></i> Tolak
                        </button>
                    </div>
                </div>
            </article>
        @empty
            <div class="kartu text-center p-5">
                <i class="bi bi-check2-circle fs-1 text-primary"></i>
                <h3 class="h5 mt-3">Tidak ada antrean pengajuan</h3>
                <p class="text-secondary mb-0">
                    Semua pengajuan <strong>{{ $labelJenis[$jenis] }}</strong> sudah selesai diproses.
                </p>
            </div>
        @endforelse
    </div>

    {{-- Riwayat Validasi (20 Terakhir) --}}
    <section class="kartu mb-4">
        <div class="kartu-isi">
            <h2 class="kartu-judul mb-3">
                <i class="bi bi-clock-history"></i> Riwayat Validasi (20 Terakhir) — {{ $labelJenis[$jenis] }}
            </h2>

            <div class="tabel-bungkus">
                <table class="table tabel-kel tabel-kartu align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">Jenis</th>
                            <th>Nama</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $p)
                            @php
                                $namaR = $namaPengajuan($p);
                                $disetujui = $p->status === \App\Models\Pengajuan::STATUS_SELESAI;
                                $kelasJenis = $lencanaJenis[$p->jenis] ?? 'lencana-netral';
                                $teksJenis = $labelJenis[$p->jenis] ?? ucfirst($p->jenis);
                            @endphp
                            <tr>
                                <td data-label="Jenis" class="text-center">
                                    <span class="lencana {{ $kelasJenis }}">{{ $teksJenis }}</span>
                                </td>
                                <td data-label="Nama">
                                    <span class="nama-lipat fw-semibold"
                                          role="button"
                                          tabindex="0"
                                          title="Klik untuk tampilkan/sembunyikan nama lengkap"
                                          onclick="this.classList.toggle('terbuka')">
                                        {{ $namaR }}
                                    </span>
                                </td>
                                <td data-label="Status" class="text-center">
                                    @if ($disetujui)
                                        <span class="lencana lencana-sukses">
                                            <i class="bi bi-check-circle-fill"></i> Disetujui
                                        </span>
                                    @else
                                        <span class="lencana lencana-bahaya">
                                            <i class="bi bi-x-circle-fill"></i> Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td data-label="Aksi" class="text-end text-nowrap">
                                    <button type="button"
                                            class="btn btn-outline-primary btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDetailRiwayat"
                                            data-nama="{{ $namaR }}"
                                            data-jenis="{{ $teksJenis }}"
                                            data-lencana="{{ $kelasJenis }}"
                                            data-diproses="{{ $p->diproses_at?->format('d-m-Y H:i') ?? '-' }}"
                                            data-disetujui="{{ $disetujui ? '1' : '0' }}"
                                            data-catatan="{{ $p->catatan_rw ?: '-' }}">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-4">Belum ada riwayat validasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Modal Pengalihan Kepala Keluarga (di luar kartu agar bebas konflik layout) --}}
    @foreach ($menunggu as $p)
        @php
            $isKepalaKeluarAtauMati = in_array($p->jenis, ['meninggal', 'keluar'])
                && $p->penduduk?->hubungan_keluarga === 'Kepala Keluarga';
        @endphp

        @if ($isKepalaKeluarAtauMati)
            @php
                $calonPengganti = $p->kartuKeluarga->anggotaAktif->where('id', '!=', $p->penduduk_id);
                $nama = $namaPengajuan($p);
            @endphp
            <div class="modal fade" id="modalSetujui{{ $p->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <form action="{{ route('rw.setujui', $p->id) }}" method="POST" class="modal-content">
                        @csrf
                        <div class="modal-header border-bottom px-4 py-3">
                            <h5 class="modal-title fw-bold mb-0">
                                <i class="bi bi-person-check text-success me-1"></i> Konfirmasi Persetujuan
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>

                        <div class="modal-body px-4 py-3">
                            <p class="mb-3">
                                <strong>{{ $nama }}</strong> berstatus sebagai
                                <span class="lencana lencana-netral">Kepala Keluarga</span>.
                            </p>

                            @if ($calonPengganti->isNotEmpty())
                                <label for="pengganti_{{ $p->id }}" class="form-label">Pilih Kepala Keluarga Pengganti</label>
                                <select id="pengganti_{{ $p->id }}" name="pengganti_kepala_id" class="form-select" required>
                                    <option value="">-- Pilih Anggota Aktif --</option>
                                    @foreach ($calonPengganti as $calon)
                                        <option value="{{ $calon->id }}">
                                            {{ $calon->nama_lengkap }} ({{ $calon->hubungan_keluarga }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text mt-2">
                                    Password akun KK akan otomatis direset untuk diserahkan kepada Kepala Keluarga baru.
                                </div>
                            @else
                                <div class="alert alert-warning rounded-4 mb-0">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                    Tidak ada anggota aktif lain di KK ini. Jika disetujui, akun KK akan otomatis berstatus <strong>nonaktif (arsip)</strong>.
                                </div>
                            @endif
                        </div>

                        <div class="modal-footer border-top px-4 py-3">
                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="bi bi-check-lg"></i> Konfirmasi Setujui
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endforeach

    {{-- Modal Tolak Pengajuan (1 modal dinamis untuk semua pengajuan) --}}
    <div class="modal fade" id="modalTolak" tabindex="-1" aria-labelledby="judulTolak" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="formTolak" class="modal-content">
                @csrf
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold mb-0" id="judulTolak">
                        <i class="bi bi-x-circle text-danger me-1"></i> Alasan Penolakan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <p class="mb-2 text-secondary">Masukkan alasan penolakan untuk pengajuan atas nama:</p>
                    <div class="fw-bold text-body-emphasis mb-3" id="namaTolak"></div>

                    <label for="catatan_rw" class="form-label">Catatan RW</label>
                    <textarea id="catatan_rw"
                              name="catatan_rw"
                              class="form-control"
                              rows="4"
                              maxlength="255"
                              placeholder="Tuliskan alasan penolakan dengan jelas..."
                              required></textarea>
                    <div class="form-text">Maksimal 255 karakter. Catatan ini akan terlihat oleh warga.</div>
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

    {{-- Modal Detail Riwayat (1 modal dinamis untuk semua baris riwayat) --}}
    <div class="modal fade" id="modalDetailRiwayat" tabindex="-1" aria-labelledby="judulDetailRiwayat" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold mb-0" id="judulDetailRiwayat">
                        <i class="bi bi-info-circle text-primary me-1"></i> Detail Riwayat Validasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <dl class="mb-0">
                        <div class="baris-data">
                            <dt>Nama lengkap</dt>
                            <dd id="detailNama"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Jenis pengajuan</dt>
                            <dd><span id="detailJenis" class="lencana"></span></dd>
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
                            <dt>Catatan RW</dt>
                            <dd id="detailCatatan" class="text-secondary"></dd>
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
        document.getElementById('modalTolak')?.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;
            document.getElementById('formTolak').action = btn.dataset.action;
            document.getElementById('namaTolak').textContent = btn.dataset.nama;
            document.getElementById('catatan_rw').value = '';
        });

        document.getElementById('modalDetailRiwayat')?.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;

            document.getElementById('detailNama').textContent = btn.dataset.nama;
            document.getElementById('detailDiproses').textContent = btn.dataset.diproses;
            document.getElementById('detailCatatan').textContent = btn.dataset.catatan;

            const elJenis = document.getElementById('detailJenis');
            elJenis.textContent = btn.dataset.jenis;
            elJenis.className = 'lencana ' + btn.dataset.lencana;

            const disetujui = btn.dataset.disetujui === '1';
            document.getElementById('detailStatus').innerHTML = disetujui
                ? '<span class="lencana lencana-sukses"><i class="bi bi-check-circle-fill"></i> Disetujui</span>'
                : '<span class="lencana lencana-bahaya"><i class="bi bi-x-circle-fill"></i> Ditolak</span>';
        });
    </script>
@endpush