@extends('header')

@section('title', 'Kelola Akun Warga')

@section('hero')
    <p class="band-sapa">Manajemen Akun</p>
    <h1 class="band-judul">Kelola Akun Penduduk</h1>
    <p class="band-sub">Cari data akun warga dan lakukan reset password sesuai verifikasi identitas.</p>
@endsection

@section('content')

    {{-- Bar Pencarian --}}
    <section class="kartu mb-4">
        <div class="kartu-isi">
            <form method="GET" action="{{ route('akun_warga') }}" class="filter-ringkas row g-2 align-items-end">
                <div class="col-12 col-md">
                    <label for="cari" class="form-label">Cari akun warga</label>
                    <input type="text"
                           id="cari"
                           name="cari"
                           value="{{ request('cari') }}"
                           class="form-control"
                           placeholder="Ketik NIK, nama lengkap, atau username...">
                </div>
                <div class="col-12 col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1 flex-md-grow-0">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    @if (request('cari'))
                        <a href="{{ route('akun_warga') }}" class="btn btn-outline-primary" title="Reset pencarian">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    {{-- Info Strip --}}
    <div class="info-strip d-flex align-items-start gap-3 mb-4">
        <i class="bi bi-info-circle-fill text-primary fs-5 mt-1"></i>
        <div>
            <div class="fw-bold text-body-emphasis">
                Daftar Akun Penduduk ({{ number_format($warga->total(), 0, ',', '.') }} akun)
            </div>
            <div class="small text-secondary">
                @if (request('cari'))
                    Menampilkan hasil pencarian untuk <strong>"{{ request('cari') }}"</strong>.
                @else
                    Pastikan kecocokan identitas KTP/KK fisik warga sebelum melakukan reset password.
                @endif
            </div>
        </div>
    </div>

    {{-- Daftar Kartu Akun Warga --}}
    <div class="vstack gap-3">
        @forelse ($warga as $w)
            @php
                $aktif = $w->aktif ?? true;
                $nik = $w->kartuKeluarga?->kepala?->nik;
                $nomorRw = $w->kartuKeluarga?->rw?->nomor_rw;
            @endphp

            <article class="kartu-item {{ $aktif ? 'sorot-sukses' : '' }}">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    {{-- Kiri: Status, Nama, Detail --}}
                    <div class="min-w-0">
                        <div class="kartu-item-meta mb-2">
                            @if ($aktif)
                                <span class="lencana lencana-sukses">
                                    <i class="bi bi-check-circle-fill"></i> Aktif
                                </span>
                            @else
                                <span class="lencana lencana-bahaya">
                                    <i class="bi bi-slash-circle-fill"></i> Nonaktif
                                </span>
                            @endif

                            <span class="lencana lencana-netral data-angka">
                                <i class="bi bi-geo-alt-fill"></i>
                                {{ $nomorRw ? 'RW ' . $nomorRw : 'Belum ada RW' }}
                            </span>
                        </div>

                        <h2 class="h5 fw-bold mb-2 d-flex align-items-center gap-2">
                            <i class="bi bi-person-circle text-primary"></i>
                            <span class="text-break">{{ $w->nama }}</span>
                        </h2>

                        <div class="kartu-item-meta">
                            <span class="chip-info data-angka">
                                <i class="bi bi-person-vcard"></i>
                                NIK: {{ $nik ?? '-' }}
                            </span>
                            <span class="chip-info">
                                <i class="bi bi-at"></i>
                                {{ $w->username }}
                            </span>
                        </div>
                    </div>

                    {{-- Kanan: Aksi --}}
                    <div class="d-flex gap-2 flex-shrink-0 pt-2 pt-md-0 border-top border-md-0">
                        <a href="{{ route('akun_warga', ['reset' => $w->id, 'cari' => request('cari'), 'page' => request('page')]) }}"
                           class="btn btn-outline-primary btn-sm flex-grow-1 flex-md-grow-0">
                            <i class="bi bi-key"></i> Reset Password
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="kartu text-center p-5">
                <i class="bi bi-people fs-1 text-primary"></i>
                <h3 class="h5 mt-3">Data tidak ditemukan</h3>
                <p class="text-secondary mb-3">
                    @if (request('cari'))
                        Tidak ada akun warga yang cocok dengan kata kunci "{{ request('cari') }}".
                    @else
                        Belum ada akun penduduk yang terdaftar di sistem.
                    @endif
                </p>
                @if (request('cari'))
                    <a href="{{ route('akun_warga') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i> Tampilkan Semua
                    </a>
                @endif
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if ($warga->hasPages())
        <div class="mt-4">
            {{ $warga->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif

    {{-- Modal Reset Password --}}
    @if ($dipilih)
        <div class="modal fade show d-block"
             id="modalResetPassword"
             tabindex="-1"
             role="dialog"
             aria-modal="true"
             aria-labelledby="judulResetPassword"
             style="background: rgba(18, 42, 133, .35); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-bottom px-4 py-3">
                        <div>
                            <h5 class="modal-title fw-bold mb-0" id="judulResetPassword">
                                <i class="bi bi-key text-primary me-1"></i> Reset Password Warga
                            </h5>
                            <small class="text-secondary">Cocokkan data dengan KTP fisik sebelum menyimpan.</small>
                        </div>
                        <a href="{{ route('akun_warga', ['cari' => request('cari'), 'page' => request('page')]) }}"
                           class="btn-close"
                           aria-label="Tutup"></a>
                    </div>

                    <form method="POST" action="{{ route('akun_warga_reset', $dipilih->id) }}">
                        @csrf
                        <div class="modal-body px-4 py-3">
                            <div class="p-3 rounded-3 border mb-3" style="background: var(--warna-latar);">
                                <dl class="mb-0">
                                    <div class="baris-data py-2">
                                        <dt>NIK</dt>
                                        <dd class="data-angka">{{ $dipilih->kartuKeluarga?->kepala?->nik ?? '-' }}</dd>
                                    </div>
                                    <div class="baris-data py-2">
                                        <dt>Nama</dt>
                                        <dd>{{ $dipilih->nama }}</dd>
                                    </div>
                                    <div class="baris-data py-2">
                                        <dt>Username</dt>
                                        <dd>{{ $dipilih->username }}</dd>
                                    </div>
                                </dl>
                            </div>

                            <label for="password" class="form-label">Password Baru</label>
                            <input type="text"
                                   id="password"
                                   name="password"
                                   minlength="8"
                                   required
                                   autocomplete="off"
                                   autofocus
                                   placeholder="Masukkan password baru..."
                                   class="form-control mb-1 @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Minimal 8 karakter. Catat dan serahkan langsung kepada warga bersangkutan.</div>
                        </div>

                        <div class="modal-footer border-top px-4 py-3">
                            <a href="{{ route('akun_warga', ['cari' => request('cari'), 'page' => request('page')]) }}"
                               class="btn btn-outline-primary btn-sm">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-check-lg"></i> Simpan Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

@endsection