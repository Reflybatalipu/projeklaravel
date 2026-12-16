@extends('header')

@section('title', 'Dashboard Penduduk')

@section('hero')
    <p class="band-sapa">Selamat datang</p>
    <h1 class="band-judul">{{ $user->nama }}</h1>
    <p class="band-sub">Di sini Anda dapat melihat dan mengelola data keluarga Anda.</p>
@endsection

@section('content')

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 fw-semibold mb-4" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif

    @unless ($lengkap)
        <div class="alert alert-warning d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4" role="alert">
            <div>
                <strong>Data Anda belum lengkap.</strong>
                Lengkapi data penduduk agar layanan desa dapat diproses.
            </div>
            <a href="{{ route('profil.penduduk') }}" class="btn btn-primary">Lengkapi data penduduk</a>
        </div>
    @endunless

    {{-- Tab --}}
    <div class="nav tab-nav" role="tablist">
        <button type="button" role="tab"
                class="nav-link tab-btn {{ session('tab') != 'keluarga' ? 'active' : '' }}"
                aria-selected="{{ session('tab') != 'keluarga' ? 'true' : 'false' }}"
                onclick="pindahTab('biodata', this)">
            <i class="bi bi-person-vcard"></i> Biodata kepala keluarga
        </button>

        <button type="button" role="tab"
                class="nav-link tab-btn {{ session('tab') == 'keluarga' ? 'active' : '' }}"
                aria-selected="{{ session('tab') == 'keluarga' ? 'true' : 'false' }}"
                onclick="pindahTab('keluarga', this)">
            <i class="bi bi-people"></i> Anggota keluarga
            <span class="lencana lencana-netral py-0">{{ $anggotaKeluarga->count() }}</span>
        </button>
    </div>

    {{-- ===== Tab Biodata ===== --}}
    <div id="tab-biodata" class="tab-panel {{ session('tab') != 'keluarga' ? 'active' : '' }}" role="tabpanel">
        <div class="row g-4">

            {{-- Ringkasan --}}
            <div class="col-12">
                <section class="kartu">
                    <div class="kartu-isi d-flex flex-wrap align-items-center gap-4 gap-lg-5">
                        <div>
                            <div class="data-label">Status profil</div>
                            @if ($lengkap)
                                <span class="lencana lencana-sukses"><i class="bi bi-check-circle-fill"></i> Lengkap</span>
                            @else
                                <span class="lencana lencana-peringatan"><i class="bi bi-exclamation-triangle-fill"></i> Belum lengkap</span>
                            @endif
                        </div>
                        <div>
                            <div class="data-label">Nomor KK</div>
                            <div class="angka-besar fs-3 data-angka">{{ $kk->no_kk ?? '-' }}</div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-lg-6">
                <section class="kartu h-100">
                    <div class="kartu-isi">
                        <h2 class="kartu-judul"><i class="bi bi-person-circle"></i> Data akun</h2>
                        <dl class="mb-0">
                            <div class="baris-data">
                                <dt>Nama</dt>
                                <dd>{{ $user->nama }}</dd>
                            </div>
                            <div class="baris-data">
                                <dt>Username</dt>
                                <dd>{{ $user->username }}</dd>
                            </div>
                        </dl>
                    </div>
                </section>
            </div>

            <div class="col-lg-6">
                <section class="kartu h-100">
                    <div class="kartu-isi">
                        <h2 class="kartu-judul"><i class="bi bi-house-heart"></i> Data kartu keluarga</h2>
                        <dl class="mb-0">
                            <div class="baris-data">
                                <dt>No. KK</dt>
                                <dd class="data-angka">{{ $kk->no_kk ?? '-' }}</dd>
                            </div>
                            <div class="baris-data">
                                <dt>Rukun warga</dt>
                                <dd>
                                    @if ($kk?->rw)
                                        RW {{ $kk->rw->nomor_rw }} ({{ $kk->rw->nama_ketua }})
                                    @else
                                        <span class="data-kosong">Belum diisi</span>
                                    @endif
                                </dd>
                            </div>
                            <div class="baris-data">
                                <dt>Alamat</dt>
                                <dd>
                                    @if ($kk?->alamat)
                                        {{ $kk->alamat }}
                                    @else
                                        <span class="data-kosong">Belum diisi</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>
                </section>
            </div>

            <div class="col-12">
                <section class="kartu">
                    <div class="kartu-isi">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-2">
                            <h2 class="kartu-judul mb-0"><i class="bi bi-person-badge"></i> Data identitas kepala keluarga</h2>
                            <a href="{{ route('profil.penduduk') }}" class="btn btn-primary">
                                <i class="bi bi-pencil-square"></i>
                                {{ $lengkap ? 'Lihat data penduduk' : 'Lengkapi data penduduk' }}
                            </a>
                        </div>

                        @php
                            // Urutan tampilan; 'ttl' adalah gabungan tempat dan tanggal lahir
                            $identitas = [
                                'Nama lengkap'        => 'nama_lengkap',
                                'NIK'                 => 'nik',
                                'Hubungan keluarga'   => 'hubungan_keluarga',
                                'Jenis kelamin'       => 'jenis_kelamin',
                                'Tempat, tanggal lahir' => 'ttl',
                                'Agama'               => 'agama',
                                'Pendidikan'          => 'pendidikan',
                                'Pekerjaan'           => 'pekerjaan',
                                'Status perkawinan'   => 'status_perkawinan',
                                'Status kependudukan' => 'status_kependudukan',
                            ];
                        @endphp
                        <div class="row gx-5">
                            @foreach (array_chunk($identitas, 5, true) as $kolomTampil)
                                <dl class="col-lg-6 mb-0">
                                    @foreach ($kolomTampil as $label => $kolom)
                                        <div class="baris-data">
                                            <dt>{{ $label }}</dt>
                                            <dd class="{{ $kolom == 'nik' ? 'data-angka' : '' }}">
                                                @if ($kolom == 'ttl')
                                                    @if ($penduduk?->tempat_lahir && $penduduk?->tanggal_lahir)
                                                        {{ $penduduk->tempat_lahir }}, {{ $penduduk->tanggal_lahir->format('d-m-Y') }}
                                                    @else
                                                        <span class="data-kosong">Belum diisi</span>
                                                    @endif
                                                @elseif ($penduduk?->$kolom)
                                                    {{ $penduduk->$kolom }}
                                                @else
                                                    <span class="data-kosong">Belum diisi</span>
                                                @endif
                                            </dd>
                                        </div>
                                    @endforeach
                                </dl>
                            @endforeach
                        </div>
                    </div>
                </section>
            </div>

        </div>
    </div>

    {{-- ===== Tab Anggota Keluarga ===== --}}
    <div id="tab-keluarga" class="tab-panel {{ session('tab') == 'keluarga' ? 'active' : '' }}" role="tabpanel">
       <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 mb-1">Data anggota keluarga</h2>
            <p class="mb-0 text-secondary">{{ $anggotaKeluarga->count() }} anggota terdaftar dalam kartu keluarga Anda.</p>
        </div>

        @if ($lengkap)
            <a href="{{ url('/tambah_anggota') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah anggota keluarga
            </a>
        @else
            <button type="button"
                    class="btn btn-outline-secondary"
                    disabled
                    title="Lengkapi biodata kepala keluarga terlebih dahulu">
                <i class="bi bi-lock"></i> Lengkapi biodata dulu
            </button>
        @endif
    </div>

        @forelse ($anggotaKeluarga as $anggota)
            @php $aktif = $anggota->status_kependudukan == 'aktif'; @endphp
            <article class="kartu mb-4">
                <div class="kartu-isi">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-3 mb-4 border-bottom">
                        <div>
                            <h3 class="h5 mb-1">{{ $anggota->nama_lengkap }}</h3>
                            <p class="mb-0 data-angka text-secondary">NIK {{ $anggota->nik ?? '-' }}</p>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <span class="lencana {{ $aktif ? 'lencana-sukses' : 'lencana-netral' }}">
                                <i class="bi {{ $aktif ? 'bi-check-circle-fill' : 'bi-dash-circle-fill' }}"></i>
                                {{ ucfirst($anggota->status_kependudukan) }}
                            </span>
                            @if ($aktif)
                                <a href="{{ url('/edit_anggota/' . $anggota->id) }}" class="btn btn-outline-primary"
                                   aria-label="Ubah data {{ $anggota->nama_lengkap }}">
                                    <i class="bi bi-pencil-square"></i> Ubah data
                                </a>
                            @else
                                <span class="text-secondary fw-medium">
                                    <i class="bi bi-lock-fill"></i> Tidak dapat diubah
                                </span>
                            @endif
                        </div>
                    </div>

                    <dl class="grid-data">
                        <div><dt>Hubungan keluarga</dt><dd>{{ $anggota->hubungan_keluarga }}</dd></div>
                        <div><dt>Jenis kelamin</dt><dd>{{ $anggota->jenis_kelamin }}</dd></div>
                        <div>
                            <dt>Tempat, tanggal lahir</dt>
                            <dd>{{ $anggota->tempat_lahir }}, {{ $anggota->tanggal_lahir?->format('d-m-Y') ?? '-' }}</dd>
                        </div>
                        <div><dt>Agama</dt><dd>{{ $anggota->agama }}</dd></div>
                        <div><dt>Pendidikan</dt><dd>{{ $anggota->pendidikan }}</dd></div>
                        <div><dt>Pekerjaan</dt><dd>{{ $anggota->pekerjaan }}</dd></div>
                        <div><dt>Status perkawinan</dt><dd>{{ $anggota->status_perkawinan }}</dd></div>
                    </dl>
                </div>
            </article>
        @empty
            <div class="kartu text-center p-5">
                <i class="bi bi-people fs-1 text-primary"></i>
                <h3 class="h5 mt-3">Belum ada anggota keluarga</h3>

                @if ($lengkap)
                    <p class="text-secondary">Tambahkan anggota keluarga Anda agar datanya tercatat.</p>
                    <a href="{{ url('/tambah_anggota') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Tambah anggota keluarga
                    </a>
                @else
                    <p class="text-secondary mb-3">
                        Lengkapi biodata Kepala Keluarga terlebih dahulu sebelum menambahkan anggota keluarga.
                    </p>
                    <button type="button" class="btn btn-outline-secondary" disabled>
                        <i class="bi bi-lock"></i> Tambah anggota keluarga
                    </button>
                @endif
            </div>
        @endforelse
    </div>

@endsection

@section('footer')
@endsection
