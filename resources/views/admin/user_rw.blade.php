@extends('header')

@section('title', 'Kelola Akun RW')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <style>
        .ts-wrapper.single .ts-control {
            min-height: 48px;
            padding: .55rem .9rem;
            border-radius: var(--radius-isian);
            border-color: #B9C6EA;
            background: #fff;
            display: flex;
            align-items: center;
        }
        .ts-wrapper.focus .ts-control {
            border-color: var(--warna-terang);
            box-shadow: 0 0 0 .25rem rgba(10, 124, 255, .18);
        }
    </style>
@endpush

@section('hero')
    <p class="band-sapa">Manajemen Wilayah & Akun</p>
    <h1 class="band-judul">Kelola Akun RW</h1>
    <p class="band-sub">Tambah, ubah, dan kelola akun ketua RW di wilayah Tomulabutao Selatan.</p>
@endsection

@section('content')
    @php
        $totalRw = $rw->count();
        $rwAktif = $rw->filter(fn ($r) => $r->nama_ketua && $akun->get($r->id))->count();
        $rwBelum = $totalRw - $rwAktif;
    @endphp

    {{-- Baris Ringkasan + Tombol Tambah --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div class="d-flex flex-wrap gap-2">
            <div class="kartu-item">
                <div class="stat-mini-label">Ketua Aktif</div>
                <div class="stat-mini-angka">{{ $rwAktif }}</div>
            </div>
            <div class="kartu-item peringatan">
                <div class="stat-mini-label">Belum Ada Ketua</div>
                <div class="stat-mini-angka">{{ $rwBelum }}</div>
            </div>
        </div>

        <div>
            <button type="button"
                    class="btn btn-primary btn-sm w-100 w-md-auto"
                    data-bs-toggle="modal"
                    data-bs-target="#modalRw"
                    data-action="{{ route('tambah_rw') }}">
                <i class="bi bi-plus-lg"></i> Tambah RW
            </button>
        </div>
    </div>

    {{-- Info Strip --}}
    <div class="kartu-item d-flex align-items-start gap-3 mb-4">
        <i class="bi bi-info-circle-fill text-primary fs-5 mt-1"></i>
        <div>
            <div class="fw-bold text-body-emphasis">Daftar Wilayah Rukun Warga ({{ $totalRw }} RW)</div>
            <div class="small text-secondary">
                Klik <strong>Edit</strong> untuk menetapkan ketua RW dari warga setempat atau memperbarui username dan password akun.
            </div>
        </div>
    </div>

    {{-- Daftar Kartu RW --}}
    <div class="vstack gap-3">
        @forelse ($rw as $r)
            @php
                $akunRw = $akun->get($r->id);
                $diubah = collect([$r->updated_at, $akunRw?->updated_at])->filter()->max();
                $sudahAdaKetua = !empty($r->nama_ketua) && $akunRw;
            @endphp

            <article class="kartu-item {{ $sudahAdaKetua ? 'sorot-sukses' : '' }}">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    {{-- Kiri: Status, Judul, Info --}}
                    <div class="min-w-0">
                        <div class="kartu-item-meta mb-2">
                            @if ($sudahAdaKetua)
                                <span class="lencana lencana-sukses">
                                    <i class="bi bi-check-circle-fill"></i> Aktif
                                </span>
                            @else
                                <span class="lencana lencana-peringatan">
                                    <i class="bi bi-exclamation-circle-fill"></i> Belum Ditetapkan
                                </span>
                            @endif

                            <span class="small text-secondary data-angka">
                                <i class="bi bi-clock"></i>
                                Diubah: {{ $diubah ? $diubah->timezone('Asia/Makassar')->format('d/m/Y H:i') : '-' }}
                            </span>
                        </div>

                        <h2 class="h5 fw-bold mb-1 d-flex align-items-center gap-2">
                            <i class="bi bi-geo-alt-fill text-primary"></i>
                            <span>RW {{ $r->nomor_rw }}</span>
                        </h2>

                        <p class="mb-2 text-body fw-medium d-flex align-items-center gap-2">
                            <i class="bi bi-person-badge text-secondary"></i>
                            @if ($r->nama_ketua)
                                <span>{{ $r->nama_ketua }}</span>
                            @else
                                <span class="data-kosong">Belum ada ketua RW</span>
                            @endif
                        </p>

                        <div class="kartu-item-meta">
                            <span class="chip-info">
                                <i class="bi bi-at"></i>
                                {{ $akunRw?->username ?? 'Belum ada username' }}
                            </span>
                            <span class="chip-info {{ $akunRw ? 'sukses' : 'hangat' }} data-angka">
                                <i class="bi bi-calendar-plus"></i>
                                Dibuat: {{ $akunRw?->created_at?->timezone('Asia/Makassar')->format('d/m/Y') ?? '-' }}
                            </span>
                        </div>
                    </div>

                    {{-- Kanan: Aksi --}}
                    <div class="d-flex gap-2 flex-shrink-0 pt-2 pt-md-0 border-top border-md-0">
                        <button type="button"
                                class="btn btn-primary btn-sm flex-grow-1 flex-md-grow-0"
                                data-bs-toggle="modal"
                                data-bs-target="#modalRw"
                                data-action="{{ route('update_rw', $r->id) }}"
                                data-id="{{ $r->id }}"
                                data-nomor="{{ $r->nomor_rw }}"
                                data-ketua="{{ $r->nama_ketua ?? '' }}"
                                data-username="{{ $akunRw?->username ?? '' }}">
                            <i class="bi bi-pencil-square"></i> Edit
                        </button>

                        <button type="button"
                                class="btn btn-outline-primary btn-sm flex-grow-1 flex-md-grow-0"
                                data-bs-toggle="modal"
                                data-bs-target="#modalRiwayatRw"
                                data-id="{{ $r->id }}"
                                data-nomor="{{ $r->nomor_rw }}">
                            <i class="bi bi-clock-history"></i> Riwayat
                            @if ($r->riwayatKetua->count() > 0)
                                <span class="lencana lencana-netral py-0 px-2 ms-1">{{ $r->riwayatKetua->count() }}</span>
                            @endif
                        </button>
                    </div>
                </div>
            </article>
        @empty
            <div class="kartu text-center p-5">
                <i class="bi bi-geo-alt fs-1 text-primary"></i>
                <h3 class="h5 mt-3">Belum ada data RW</h3>
                <p class="text-secondary mb-3">Tambahkan wilayah RW terlebih dahulu untuk mulai mengelola akun ketua RW.</p>
                <button type="button"
                        class="btn btn-primary btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalRw"
                        data-action="{{ route('tambah_rw') }}">
                    <i class="bi bi-plus-lg"></i> Tambah RW
                </button>
            </div>
        @endforelse
    </div>

    {{-- Modal Tambah / Edit RW --}}
    <div class="modal fade" id="modalRw" tabindex="-1" aria-labelledby="judul" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="formRw" class="modal-content">
                @csrf
                <input type="hidden" name="rw_id" id="rw_id">

                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold mb-0" id="judul"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    @if (count($errors))
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif

                    <div class="mb-3">
                        <label for="nomor_rw" class="form-label">Nomor RW</label>
                        <input name="nomor_rw" id="nomor_rw" class="form-control" required
                               inputmode="numeric" pattern="[0-9]{1,3}" maxlength="3"
                               placeholder="Contoh: 01" title="Hanya angka">
                    </div>

                    <div class="edit-only">
                        <div class="mb-3">
                            <label for="penduduk_id" class="form-label">Ketua RW</label>
                            <select name="penduduk_id" id="penduduk_id"></select>
                            <div class="form-text" id="infoKetua"></div>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input name="username" id="username" class="form-control" required>
                        </div>

                        <div class="mb-1">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control" minlength="8">
                                <button type="button" class="btn btn-outline-primary" id="lihatPassword">Lihat</button>
                            </div>
                            <div class="form-text" id="infoPassword"></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
    {{-- Modal Riwayat Pergantian Ketua RW --}}
    <div class="modal fade" id="modalRiwayatRw" tabindex="-1" aria-labelledby="judulRiwayatRw" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold mb-0" id="judulRiwayatRw">
                        <i class="bi bi-clock-history text-primary me-1"></i> Riwayat Ketua RW
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-4 py-3" id="isiRiwayatRw"></div>
                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const el = id => document.getElementById(id);

            const semuaPenduduk = {!! json_encode(
                $penduduk->map(fn ($p) => [
                    'value' => (string) $p->id,
                    'nama'  => $p->nama,
                    'sub'   => $p->username,
                    'rw_id' => $p->kartuKeluarga?->rukun_warga_id,
                ])->values()
            ) !!};

            const pilih = new TomSelect('#penduduk_id', {
                valueField: 'value',
                labelField: 'nama',
                searchField: ['nama', 'sub'],
                plugins: ['dropdown_input'],
                maxOptions: 100,
                render: {
                    option: (d, esc) => `
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-semibold flex-shrink-0"
                                  style="width:34px;height:34px">${esc((d.nama || '?').charAt(0).toUpperCase())}</span>
                            <div class="lh-sm">
                                <div class="fw-semibold">${esc(d.nama)}</div>
                                <div class="small text-muted">@${esc(d.sub || '')}</div>
                            </div>
                        </div>`,
                    item: (d, esc) => `<div>${esc(d.nama)}</div>`,
                    no_results: () => '<div class="p-2 text-muted">Tidak ada warga di RW ini</div>'
                }
            });

            let edit = false,
                punyaAkun = false;

            const aturPassword = () => {
                const wajib = !edit || !punyaAkun;
                el('password').required = wajib;
                el('password').placeholder = (edit && punyaAkun) ? '•••••••• (tersimpan)' : '';
                el('infoPassword').textContent = wajib
                    ? 'Wajib diisi, minimal 8 karakter'
                    : (pilih.getValue() !== ''
                        ? 'Ketua diganti, sebaiknya isi password baru'
                        : 'Kosongkan jika tidak ingin mengganti password');
            };

            const isi = btn => {
                const d = btn.dataset;
                edit = !!d.id;
                punyaAkun = !!d.username;

                el('formRw').reset();
                el('password').type = 'password';
                el('lihatPassword').textContent = 'Lihat';
                el('formRw').action = d.action;
                el('rw_id').value = d.id || '';
                el('judul').textContent = edit ? 'Edit RW & Akun' : 'Tambah RW';
                el('nomor_rw').value = d.nomor || '';
                el('username').value = d.username || '';

                document.querySelectorAll('.edit-only').forEach(div => {
                    div.classList.toggle('d-none', !edit);
                });
                el('username').disabled = !edit;
                el('password').disabled = !edit;

                if (edit) {
                    const rwId = String(d.id);
                    pilih.clear(true);
                    pilih.clearOptions();
                    pilih.addOptions(semuaPenduduk.filter(p => String(p.rw_id) === rwId));
                    pilih.enable();

                    el('infoKetua').textContent = d.ketua
                        ? 'Ketua sekarang: ' + d.ketua + '. Kosongkan jika tetap.'
                        : 'Belum ada ketua. Pilih dari warga RW ini.';
                } else {
                    pilih.disable();
                    el('infoKetua').textContent = '';
                }

                aturPassword();
            };

            pilih.on('change', aturPassword);
            el('modalRw').addEventListener('show.bs.modal', e => e.relatedTarget && isi(e.relatedTarget));

            el('nomor_rw').addEventListener('input', e => {
                e.target.value = e.target.value.replace(/\D/g, '');
                if (!edit) el('username').value = e.target.value ? 'rw' + e.target.value : '';
            });

            el('lihatPassword').addEventListener('click', () => {
                const tampil = el('password').type === 'password';
                el('password').type = tampil ? 'text' : 'password';
                el('lihatPassword').textContent = tampil ? 'Sembunyi' : 'Lihat';
            });

            @if(count($errors))
                const old = @json(old());
                const selector = old.rw_id ? `[data-id="${old.rw_id}"]` : '[data-bs-target="#modalRw"]:not([data-id])';
                isi(document.querySelector(selector));
                el('nomor_rw').value = old.nomor_rw || '';
                el('username').value = old.username || '';
                pilih.setValue(old.penduduk_id || '');
                new bootstrap.Modal('#modalRw').show();
            @endif

            const dataRiwayatRw = {!! json_encode(
                $rw->mapWithKeys(fn ($r) => [
                    $r->id => $r->riwayatKetua->map(fn ($log) => [
                        'lama'    => $log->nama_ketua_lama,
                        'baru'    => $log->nama_ketua_baru,
                        'admin'   => $log->admin?->nama ?? 'Admin',
                        'tanggal' => $log->created_at?->timezone('Asia/Makassar')->format('d/m/Y H:i') ?? '-',
                    ])->values(),
                ])
            ) !!};

            el('modalRiwayatRw')?.addEventListener('show.bs.modal', e => {
                const btn = e.relatedTarget;
                if (!btn) return;

                const rwId = btn.dataset.id;
                const nomor = btn.dataset.nomor;
                const daftar = dataRiwayatRw[rwId] || [];

                el('judulRiwayatRw').innerHTML = `<i class="bi bi-clock-history text-primary me-1"></i> Riwayat Ketua RW ${nomor}`;

                if (!daftar.length) {
                    el('isiRiwayatRw').innerHTML = `
                        <div class="text-center text-secondary py-4">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada riwayat pergantian ketua untuk RW ${nomor}.
                        </div>`;
                    return;
                }

                el('isiRiwayatRw').innerHTML = '<div class="vstack gap-3">' + daftar.map(item => `
                    <div class="p-3 rounded-3 border" style="background: var(--warna-latar);">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                            <span class="lencana ${item.lama ? 'lencana-netral' : 'lencana-sukses'}">
                                ${item.lama ? 'Pergantian Ketua' : 'Penetapan Awal'}
                            </span>
                            <small class="text-secondary data-angka">${item.tanggal}</small>
                        </div>
                        <div class="fw-bold text-body-emphasis mt-2">
                            ${item.lama ? `<span class="text-secondary fw-normal">${item.lama}</span> <i class="bi bi-arrow-right mx-1 text-primary"></i> ` : ''}${item.baru}
                        </div>
                        <small class="text-secondary d-block mt-1">
                            <i class="bi bi-person-check"></i> Dicatat oleh: ${item.admin}
                        </small>
                    </div>
                `).join('') + '</div>';
            });
        });
    </script>
@endpush