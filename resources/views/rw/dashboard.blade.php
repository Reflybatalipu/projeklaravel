@extends('rw.layout')

@section('judul', 'Dashboard')

@section('hero')
    <p class="band-sapa">Selamat datang, {{ $user->nama }}</p>
    <h1 class="band-judul">@yield('judul', 'Dashboard') RW {{ $rw->nomor_rw ?? '-' }}</h1>
    <p class="band-sub">Pantau pengajuan kependudukan, verifikasi akun warga, dan ringkasan data wilayah RW Anda.</p>
@endsection

@section('rw_content')

    {{-- Header Bagian Ringkasan --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <h2 class="kartu-judul mb-1">
                <i class="bi bi-speedometer2"></i> Ringkasan Wilayah
            </h2>
            <p class="small text-secondary mb-0">
                Status antrean validasi dan jumlah warga aktif di RW {{ $rw->nomor_rw ?? '-' }}.
            </p>
        </div>
        <span class="lencana lencana-netral data-angka">
            <i class="bi bi-geo-alt-fill"></i> RW {{ $rw->nomor_rw ?? '-' }}
        </span>
    </div>

    {{-- Kartu Statistik (2x1 + 1 penuh di HP, 3 sejajar di Desktop) --}}
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-6 col-md-4">
            <div class="kartu h-100">
                <div class="kartu-isi d-flex flex-column justify-content-between h-100">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="small fw-semibold text-secondary">Pengajuan</span>
                        <span class="lencana lencana-peringatan px-2 py-1">
                            <i class="bi bi-hourglass-split"></i>
                        </span>
                    </div>
                    <div>
                        <div class="angka-besar data-angka" style="color: var(--warna-peringatan);">
                            {{ number_format($jumlahMenunggu, 0, ',', '.') }}
                        </div>
                        <div class="small text-secondary mt-1">Menunggu validasi</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="kartu h-100">
                <div class="kartu-isi d-flex flex-column justify-content-between h-100">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="small fw-semibold text-secondary">Pendaftar Akun</span>
                        <span class="lencana lencana-sukses px-2 py-1">
                            <i class="bi bi-person-check"></i>
                        </span>
                    </div>
                    <div>
                        <div class="angka-besar data-angka" style="color: var(--warna-sukses);">
                            {{ number_format($jumlahPendaftar, 0, ',', '.') }}
                        </div>
                        <div class="small text-secondary mt-1">Menunggu verifikasi</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="kartu h-100">
                <div class="kartu-isi d-flex flex-column justify-content-between h-100">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="small fw-semibold text-secondary">Warga Aktif</span>
                        <span class="lencana lencana-netral px-2 py-1">
                            <i class="bi bi-people-fill"></i>
                        </span>
                    </div>
                    <div>
                        <div class="angka-besar data-angka">
                            {{ number_format($jumlahWarga, 0, ',', '.') }}
                        </div>
                        <div class="small text-secondary mt-1">Terdaftar di RW {{ $rw->nomor_rw ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Info Strip --}}
    <div class="kartu-item d-flex align-items-start gap-3">
        <i class="bi bi-info-circle-fill text-primary fs-5 mt-1"></i>
        <div>
            <div class="fw-bold text-body-emphasis">Selamat datang di Dashboard Ketua RW</div>
            <div class="small text-secondary">
                Silakan pilih menu navigasi di atas untuk mengelola pengajuan warga dan verifikasi akun pendaftar baru.
            </div>
        </div>
    </div>

@endsection