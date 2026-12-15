@extends('header')

@section('title', 'Profil Kelurahan')
@section('band_kelas', 'band-kecil')

@section('hero')
    <div class="hero-isi">
        <div class="hero-teks">
            <p class="band-sapa mb-1">Informasi Instansi</p>
            <h1 class="hero-judul">Profil Kelurahan</h1>
            @if ($profil)
                <p class="band-sub mb-0">
                    {{ $profil->nama_kelurahan }} · Kec. {{ $profil->kecamatan }}, {{ $profil->kabupaten_kota }}
                </p>
            @endif
        </div>
    </div>
@endsection

@section('content')
    <section id="profil" class="mb-4">
        @if ($profil)
            {{-- Info Strip Ringkasan --}}
            <div class="kartu-item d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-building-fill text-primary fs-5 mt-1"></i>
                    <div>
                        <div class="fw-bold text-body-emphasis">{{ $profil->nama_kelurahan }}</div>
                        <div class="small text-secondary">
                            Kepala Kelurahan: <strong>{{ $profil->nama_lurah ?: '-' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="flex-shrink-0">
                    <span class="lencana lencana-netral data-angka">
                        <i class="bi bi-geo-alt-fill"></i> {{ $jumlahRw }} Wilayah RW
                    </span>
                </div>
            </div>

            {{-- Detail Profil (2 Kolom di Desktop, Menumpuk Rapi di HP) --}}
            <div class="row g-3 g-lg-4">
                {{-- Kartu 1: Identitas & Alamat --}}
                <div class="col-lg-7">
                    <article class="kartu h-100">
                        <div class="kartu-isi">
                            <h2 class="kartu-judul mb-3">
                                <i class="bi bi-info-circle"></i> Informasi Data Kelurahan
                            </h2>

                            <dl class="mb-0">
                                <div class="baris-data">
                                    <dt>Nama Kelurahan</dt>
                                    <dd class="fw-semibold">{{ $profil->nama_kelurahan }}</dd>
                                </div>
                                <div class="baris-data">
                                    <dt>Kepala Kelurahan</dt>
                                    <dd>{{ $profil->nama_lurah ?: '-' }}</dd>
                                </div>
                                <div class="baris-data">
                                    <dt>Kecamatan</dt>
                                    <dd>{{ $profil->kecamatan ?: '-' }}</dd>
                                </div>
                                <div class="baris-data">
                                    <dt>Kota</dt>
                                    <dd>{{ $profil->kabupaten_kota ?: '-' }}</dd>
                                </div>
                                <div class="baris-data">
                                    <dt>Alamat Kantor</dt>
                                    <dd>{{ $profil->alamat ?: '-' }}</dd>
                                </div>
                                <div class="baris-data">
                                    <dt>Kode Pos</dt>
                                    <dd class="data-angka">{{ $profil->kode_pos ?? '-' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </article>
                </div>

                {{-- Kartu 2: Kontak & Wilayah Administrasi --}}
                <div class="col-lg-5">
                    <article class="kartu h-100">
                        <div class="kartu-isi d-flex flex-column justify-content-between h-100">
                            <div>
                                <h2 class="kartu-judul mb-3">
                                    <i class="bi bi-telephone"></i> Kontak & Wilayah
                                </h2>

                                <dl class="mb-0">
                                    <div class="baris-data">
                                        <dt>Kontak Kelurahan</dt>
                                        <dd class="data-angka">
                                            @if (! empty($profil->telepon))
                                                <a href="tel:{{ $profil->telepon }}" class="text-decoration-none fw-semibold">
                                                    {{ $profil->telepon }}
                                                </a>
                                            @else
                                                <span class="text-secondary">-</span>
                                            @endif
                                        </dd>
                                    </div>
                                    <div class="baris-data">
                                        <dt>Email</dt>
                                        <dd class="text-break">
                                            @if (! empty($profil->email))
                                                <a href="mailto:{{ $profil->email }}" class="text-decoration-none fw-semibold">
                                                    {{ $profil->email }}
                                                </a>
                                            @else
                                                <span class="text-secondary">-</span>
                                            @endif
                                        </dd>
                                    </div>
                                    <div class="baris-data">
                                        <dt>Jumlah RW</dt>
                                        <dd class="data-angka fw-semibold">{{ $jumlahRw }} Wilayah</dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        @else
            <div class="info-strip d-flex align-items-start gap-3">
                <i class="bi bi-exclamation-circle-fill text-warning fs-5 mt-1"></i>
                <div>
                    <div class="fw-bold text-body-emphasis">Data profil belum tersedia</div>
                    <div class="small text-secondary">Data profil kelurahan belum diisi oleh admin.</div>
                </div>
            </div>
        @endif
    </section>
@endsection