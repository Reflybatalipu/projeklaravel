@extends('header')

@section('title', 'Beranda')
@section('band_kelas', 'band-besar')

@push('styles')
    <style>
        .beranda-kotak-jk {
            background: var(--warna-latar);
            border: 1px solid var(--warna-garis-halus);
            border-radius: 14px;
            padding: 14px 12px;
        }
        .rw-bar-trek {
            height: 10px;
            border-radius: 999px;
            background: var(--warna-latar);
            overflow: hidden;
        }
        .rw-bar-isi {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--warna-utama), var(--warna-terang));
            transition: width .4s ease;
        }
        .peta-frame {
            display: block;
            width: 100%;
            height: 380px;
            border: 0;
        }
        @media (max-width: 767.98px) {
            .hero-isi {
                flex-direction: column-reverse;
                text-align: center;
                gap: 18px;
            }
            .hero-info {
                justify-content: center;
            }
            .hero-logo {
                width: 88px;
                height: auto;
            }
            .peta-frame {
                height: 280px;
            }
        }
    </style>
@endpush

@section('hero')
    <div id="beranda" class="hero-isi">
        <div class="hero-teks">
            @if ($profil)
                <p class="band-sapa mb-1">Portal Informasi & Kependudukan</p>
                <h1 class="hero-judul">Selamat datang di {{ $profil->nama_kelurahan }}</h1>
                <p class="hero-info">
                    <span><i class="bi bi-geo-alt me-1"></i>Kec. {{ $profil->kecamatan }}</span>
                    <span><i class="bi bi-building me-1"></i>{{ $profil->kabupaten_kota }}</span>
                    @if (! empty($profil->provinsi))
                        <span><i class="bi bi-map me-1"></i>{{ $profil->provinsi }}</span>
                    @endif
                </p>
                <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2 mt-3">
                    <a href="{{ route('publik.profil') }}" class="btn btn-terang">
                        <i class="bi bi-building me-1"></i> Lihat Profil Lengkap
                    </a>
                </div>
            @else
                <h1 class="hero-judul">Selamat datang</h1>
                <p class="hero-info"><span>Data profil kelurahan belum diisi.</span></p>
            @endif
        </div>

        @if (file_exists(public_path('img/logo.png')))
            <img class="hero-logo" src="{{ asset('img/logo.png') }}" alt="Lambang kelurahan">
        @endif
    </div>
@endsection

@section('content')

    @php
        $totalJiwa  = $pria + $wanita;
        $persenPria = $totalJiwa > 0 ? round($pria / $totalJiwa * 100) : 0;
        $persenWanita = $totalJiwa > 0 ? (100 - $persenPria) : 0;
        $maxRw = $perRw->max('jumlah') ?: 1;
    @endphp

    {{-- ===== Statistik Penduduk ===== --}}
    <section id="statistik" class="mb-5">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="kartu-judul mb-1">
                    <i class="bi bi-bar-chart-fill"></i> Statistik Penduduk
                </h2>
                <p class="small text-secondary mb-0">
                    Gambaran jumlah penduduk aktif berdasarkan jenis kelamin dan sebaran wilayah RW.
                </p>
            </div>
            <span class="lencana lencana-netral data-angka">
                <i class="bi bi-people-fill"></i> Total: {{ number_format($totalJiwa, 0, ',', '.') }} jiwa
            </span>
        </div>

        <div class="row g-3 g-lg-4">
            {{-- Kartu 1: Perbandingan Jenis Kelamin --}}
            <div class="col-lg-6">
                <div class="kartu h-100">
                    <div class="kartu-isi d-flex flex-column justify-content-between h-100">
                        <div>
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                <h3 class="kartu-judul mb-0">
                                    <i class="bi bi-gender-ambiguous"></i> Perbandingan Jenis Kelamin
                                </h3>
                                <span class="small text-secondary data-angka">{{ number_format($totalJiwa, 0, ',', '.') }} jiwa</span>
                            </div>

                            <div class="row g-3 text-center">
                                <div class="col-6">
                                    <div class="beranda-kotak-jk">
                                        <div class="small fw-semibold text-secondary mb-1">
                                            <i class="bi bi-gender-male text-primary"></i> Pria
                                        </div>
                                        <div class="angka-besar data-angka">{{ number_format($pria, 0, ',', '.') }}</div>
                                        <div class="small text-secondary data-angka mt-1">{{ $persenPria }}%</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="beranda-kotak-jk">
                                        <div class="small fw-semibold text-secondary mb-1">
                                            <i class="bi bi-gender-female" style="color: var(--warna-terang);"></i> Wanita
                                        </div>
                                        <div class="angka-besar terang data-angka">{{ number_format($wanita, 0, ',', '.') }}</div>
                                        <div class="small text-secondary data-angka mt-1">{{ $persenWanita }}%</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($totalJiwa > 0)
                            <div class="mt-4">
                                <div class="batang" role="img"
                                     aria-label="Pria {{ $persenPria }} persen, wanita {{ $persenWanita }} persen">
                                    <span style="width: {{ $persenPria }}%"></span>
                                </div>
                                <div class="d-flex justify-content-between mt-2 small text-secondary data-angka">
                                    <span>Pria {{ $persenPria }}%</span>
                                    <span>Wanita {{ $persenWanita }}%</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Kartu 2: Sebaran Warga per RW --}}
            <div class="col-lg-6">
                <div class="kartu h-100">
                    <div class="kartu-isi">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                            <h3 class="kartu-judul mb-0">
                                <i class="bi bi-geo-alt"></i> Jumlah Warga per RW
                            </h3>
                            <span class="small text-secondary data-angka">{{ $perRw->count() }} RW</span>
                        </div>

                        @if ($perRw->isNotEmpty())
                            <div class="vstack gap-3">
                                @foreach ($perRw as $rw)
                                    @php
                                        $lebar = $rw->jumlah > 0 ? max(6, round(($rw->jumlah / $maxRw) * 100)) : 0;
                                    @endphp
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-semibold text-body-emphasis data-angka">RW {{ $rw->nomor_rw }}</span>
                                            <span class="chip-info data-angka py-0 px-2">
                                                {{ number_format($rw->jumlah, 0, ',', '.') }} jiwa
                                            </span>
                                        </div>
                                        <div class="rw-bar-trek">
                                            <div class="rw-bar-isi" style="width: {{ $lebar }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center text-secondary py-4">
                                <i class="bi bi-geo-alt fs-2 d-block mb-2 text-primary"></i>
                                Belum ada data RW.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Visi, Misi, & Peta Lokasi ===== --}}
    <section class="mb-4">
        @if ($profil)
            <div class="mb-3">
                <h2 class="kartu-judul mb-1">
                    <i class="bi bi-compass"></i> Visi & Misi Kelurahan
                </h2>
                <p class="small text-secondary mb-0">
                    Arah pembangunan dan pelayanan masyarakat {{ $profil->nama_kelurahan }}.
                </p>
            </div>

            <div class="row g-3 g-lg-4 mb-4">
                <div class="col-md-6">
                    <article class="kartu h-100">
                        <div class="kartu-isi">
                            <h3 class="kartu-judul mb-3">
                                <i class="bi bi-bullseye"></i> Visi
                            </h3>
                            <p class="mb-0 text-body" style="line-height: 1.75;">
                                {{ $profil->visi ?: '-' }}
                            </p>
                        </div>
                    </article>
                </div>

                <div class="col-md-6">
                    <article class="kartu h-100">
                        <div class="kartu-isi">
                            <h3 class="kartu-judul mb-3">
                                <i class="bi bi-list-check"></i> Misi
                            </h3>
                            <div class="mb-0 text-body" style="line-height: 1.75;">
                                {!! nl2br(e($profil->misi ?: '-')) !!}
                            </div>
                        </div>
                    </article>
                </div>
            </div>

            {{-- Peta Lokasi Kantor Kelurahan --}}
            <div class="kartu overflow-hidden">
                <div class="kartu-isi pb-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                    <div>
                        <h3 class="kartu-judul mb-1">
                            <i class="bi bi-map"></i> Peta Lokasi Kantor Kelurahan Tomulabutao Selatan
                        </h3>
                    </div>
                </div>
                <iframe
                    title="Peta lokasi Kantor Lurah Tomulabutao Selatan"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.622136261652!2d123.0383006793457!3d0.5681915000000017!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x32792de2ec9a36f9%3A0x706720753c3c4e05!2sKantor%20Lurah%20Tomulabutao%20Selatan!5e0!3m2!1sid!2sid!4v1764667528137!5m2!1sid!2sid"
                    class="peta-frame"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        @else
            <div class="info-strip d-flex align-items-start gap-3">
                <i class="bi bi-exclamation-circle-fill text-warning fs-5 mt-1"></i>
                <div>
                    <div class="fw-bold text-body-emphasis">Profil kelurahan belum tersedia</div>
                    <div class="small text-secondary">Data profil kelurahan belum diisi oleh admin.</div>
                </div>
            </div>
        @endif
    </section>

@endsection