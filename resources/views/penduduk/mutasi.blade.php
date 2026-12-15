@extends('header')

@section('title', 'Pengajuan Mutasi Penduduk')

@section('hero')
    <p class="band-sapa">Layanan Kependudukan</p>
    <h1 class="band-judul">Pengajuan Mutasi Penduduk</h1>
    <p class="band-sub">
        No. KK <span class="data-angka">{{ $kk->no_kk }}</span> · Alamat: {{ $kk->alamat }}
    </p>
@endsection

@section('content')

    @php
        $tabAktif = old('jenis', session('tab', 'riwayat'));
        $lama  = fn ($jenis, $kolom) => old('jenis') == $jenis ? old($kolom) : '';
        $galat = fn ($jenis, $kolom) => old('jenis') == $jenis && $errors->has($kolom);

        $lencanaJenis = [
            'masuk'          => ['Mutasi Masuk', 'lencana-netral'],
            'tambah_anggota' => ['Anggota Baru', 'lencana-sukses'],
            'keluar'         => ['Mutasi Keluar', 'lencana-peringatan'],
            'meninggal'      => ['Meninggal', 'lencana-abu'],
        ];

        $lencanaStatus = function ($status) {
            if (str_contains($status, 'tolak')) {
                return ['Ditolak', 'lencana-bahaya', 'bi-x-circle-fill'];
            }
            if (str_contains($status, 'setuju') || str_contains($status, 'selesai')) {
                return ['Selesai', 'lencana-sukses', 'bi-check-circle-fill'];
            }
            return ['Menunggu', 'lencana-peringatan', 'bi-hourglass-split'];
        };
    @endphp

    <div class="mb-3">
        <a href="{{ route('beranda.penduduk') }}" class="tautan-kembali">
            <i class="bi bi-arrow-left"></i> Kembali ke dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success rounded-4 mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i>
            <strong>{{ session('success') }}</strong>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger rounded-4 mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            <strong>{{ session('error') }}</strong>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger rounded-4 mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            <strong>Pengajuan gagal dikirim. Periksa kembali kolom yang bertanda merah di bawah ini.</strong>
        </div>
    @endif

    {{-- NAVIGASI 4 TAB MUTASI --}}
    <div class="nav tab-nav mb-4" role="tablist">
        <button type="button" role="tab"
                class="nav-link tab-btn {{ $tabAktif == 'riwayat' ? 'active' : '' }}"
                aria-selected="{{ $tabAktif == 'riwayat' ? 'true' : 'false' }}"
                onclick="pindahTab('riwayat', this)">
            <i class="bi bi-clock-history me-1"></i> Riwayat Mutasi
            @if ($riwayatMutasi->count() > 0)
                <span class="lencana lencana-netral py-0 px-2 ms-1 data-angka">{{ $riwayatMutasi->count() }}</span>
            @endif
        </button>

        <button type="button" role="tab"
                class="nav-link tab-btn {{ $tabAktif == 'masuk' ? 'active' : '' }}"
                aria-selected="{{ $tabAktif == 'masuk' ? 'true' : 'false' }}"
                onclick="pindahTab('masuk', this)">
            1. Mutasi Masuk
        </button>

        <button type="button" role="tab"
                class="nav-link tab-btn {{ $tabAktif == 'keluar' ? 'active' : '' }}"
                aria-selected="{{ $tabAktif == 'keluar' ? 'true' : 'false' }}"
                onclick="pindahTab('keluar', this)">
            2. Mutasi Keluar
        </button>

        <button type="button" role="tab"
                class="nav-link tab-btn {{ $tabAktif == 'meninggal' ? 'active' : '' }}"
                aria-selected="{{ $tabAktif == 'meninggal' ? 'true' : 'false' }}"
                onclick="pindahTab('meninggal', this)">
            3. Meninggal
        </button>
    </div>

    {{-- =========================================================== --}}
    {{-- TAB 1: RIWAYAT PENGAJUAN MUTASI                             --}}
    {{-- =========================================================== --}}
    <div id="tab-riwayat" class="tab-panel {{ $tabAktif == 'riwayat' ? 'active' : '' }}" role="tabpanel">
        <div class="kartu-item d-flex align-items-start gap-3 mb-4">
            <i class="bi bi-info-circle-fill text-primary fs-5 mt-1"></i>
            <div>
                <div class="fw-bold text-body-emphasis">
                    Riwayat Pengajuan Mutasi Keluarga ({{ $riwayatMutasi->count() }})
                </div>
                <div class="small text-secondary">
                    Pantau status validasi dari Ketua RW. Klik <strong>Detail</strong> untuk melihat catatan pemeriksaan RW.
                </div>
            </div>
        </div>

        <div class="vstack gap-3">
            @forelse ($riwayatMutasi as $item)
                @php
                    [$labelJenis, $kelasJenis] = $lencanaJenis[$item->jenis] ?? [ucfirst($item->jenis), 'lencana-abu'];
                    [$labelStatus, $kelasStatus, $ikonStatus] = $lencanaStatus((string) $item->status);
                    $namaPenduduk = in_array($item->jenis, ['tambah_anggota', 'masuk'])
                        ? ($item->data['nama_lengkap'] ?? '-')
                        : ($item->penduduk->nama_lengkap ?? '-');
                    $tanggalAjuan = $item->created_at?->format('d-m-Y H:i') ?? '-';
                    $sorot = $kelasStatus === 'lencana-sukses' ? 'sorot-sukses' : '';
                @endphp

                <article class="kartu-item {{ $sorot }}">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div class="min-w-0 flex-grow-1">
                            <div class="kartu-item-meta mb-2">
                                <span class="lencana {{ $kelasStatus }}">
                                    <i class="bi {{ $ikonStatus }}"></i> {{ $labelStatus }}
                                </span>
                                <span class="lencana {{ $kelasJenis }}">
                                    {{ $labelJenis }}
                                </span>
                                <span class="small text-secondary data-angka">
                                    <i class="bi bi-clock"></i> {{ $tanggalAjuan }}
                                </span>
                            </div>

                            <h2 class="h5 fw-bold mb-1 text-break">{{ $namaPenduduk }}</h2>

                            @if ($item->keterangan)
                                <p class="small text-secondary mb-2">
                                    <i class="bi bi-chat-left-text me-1"></i> {{ $item->keterangan }}
                                </p>
                            @endif

                            @if ($item->catatan_rw)
                                <div class="kartu-item-meta">
                                    <span class="chip-info {{ $kelasStatus === 'lencana-bahaya' ? 'hangat' : '' }}">
                                        <i class="bi bi-chat-square-quote"></i>
                                        Catatan RW: {{ \Illuminate\Support\Str::limit($item->catatan_rw, 70) }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="d-flex gap-2 flex-shrink-0 pt-2 pt-md-0 border-top border-md-0">
                            <button type="button"
                                    class="btn btn-outline-primary btn-sm flex-grow-1 flex-md-grow-0"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalDetailMutasi"
                                    data-jenis="{{ $labelJenis }}"
                                    data-kelas-jenis="{{ $kelasJenis }}"
                                    data-nama="{{ $namaPenduduk }}"
                                    data-tanggal="{{ $tanggalAjuan }}"
                                    data-status="{{ $labelStatus }}"
                                    data-kelas-status="{{ $kelasStatus }}"
                                    data-ikon-status="{{ $ikonStatus }}"
                                    data-keterangan="{{ $item->keterangan ?: '-' }}"
                                    data-catatan="{{ $item->catatan_rw ?: '-' }}">
                                <i class="bi bi-eye"></i> Detail
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="kartu text-center p-5">
                    <i class="bi bi-inbox fs-1 text-primary"></i>
                    <h3 class="h5 mt-3">Belum ada pengajuan mutasi</h3>
                    <p class="text-secondary mb-0">
                        Pilih tab <strong>Mutasi Masuk</strong>, <strong>Mutasi Keluar</strong>, atau <strong>Meninggal</strong> di atas untuk membuat pengajuan baru.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- =========================================================== --}}
    {{-- TAB 2: FORM MUTASI MASUK                                    --}}
    {{-- =========================================================== --}}
    <div id="tab-masuk" class="tab-panel {{ $tabAktif == 'masuk' ? 'active' : '' }}" role="tabpanel">
        <section class="kartu kartu-form">
            <div class="kartu-isi">
                <h2 class="kartu-judul mb-1">
                    <i class="bi bi-person-plus"></i> Form Pengajuan Pindah Masuk
                </h2>
                <p class="small text-secondary mb-4">
                    Lengkapi biodata anggota baru yang pindah masuk ke dalam Kartu Keluarga ini.
                </p>

                <form action="{{ url('/mutasi/simpan') }}" method="POST">
                    @csrf
                    <input type="hidden" name="jenis" value="masuk">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nik_masuk" class="form-label">NIK (16 digit)</label>
                            <input type="text" name="nik" id="nik_masuk" maxlength="16" inputmode="numeric"
                                   value="{{ $lama('masuk', 'nik') }}"
                                   placeholder="Masukkan 16 digit NIK"
                                   class="form-control data-angka {{ $galat('masuk', 'nik') ? 'is-invalid' : '' }}" required>
                            @if ($galat('masuk', 'nik'))
                                <div class="invalid-feedback">{{ $errors->first('nik') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="nama_masuk" class="form-label">Nama lengkap</label>
                            <input type="text" name="nama_lengkap" id="nama_masuk"
                                   value="{{ $lama('masuk', 'nama_lengkap') }}"
                                   class="form-control {{ $galat('masuk', 'nama_lengkap') ? 'is-invalid' : '' }}" required>
                            @if ($galat('masuk', 'nama_lengkap'))
                                <div class="invalid-feedback">{{ $errors->first('nama_lengkap') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="hub_masuk" class="form-label">Hubungan keluarga</label>
                            <select name="hubungan_keluarga" id="hub_masuk"
                                    class="form-select {{ $galat('masuk', 'hubungan_keluarga') ? 'is-invalid' : '' }}" required>
                                <option value="">-- Pilih Hubungan Keluarga --</option>
                                @foreach (['Istri', 'Anak', 'Orang Tua', 'Mertua', 'Famili Lain'] as $opsi)
                                    <option value="{{ $opsi }}" {{ $lama('masuk', 'hubungan_keluarga') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                                @endforeach
                            </select>
                            @if ($galat('masuk', 'hubungan_keluarga'))
                                <div class="invalid-feedback">{{ $errors->first('hubungan_keluarga') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="jk_masuk" class="form-label">Jenis kelamin</label>
                            <select name="jenis_kelamin" id="jk_masuk"
                                    class="form-select {{ $galat('masuk', 'jenis_kelamin') ? 'is-invalid' : '' }}" required>
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                @foreach (['Laki-laki', 'Perempuan'] as $opsi)
                                    <option value="{{ $opsi }}" {{ $lama('masuk', 'jenis_kelamin') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                                @endforeach
                            </select>
                            @if ($galat('masuk', 'jenis_kelamin'))
                                <div class="invalid-feedback">{{ $errors->first('jenis_kelamin') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="tempat_lahir_masuk" class="form-label">Tempat lahir</label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir_masuk"
                                   value="{{ $lama('masuk', 'tempat_lahir') }}"
                                   class="form-control {{ $galat('masuk', 'tempat_lahir') ? 'is-invalid' : '' }}" required>
                            @if ($galat('masuk', 'tempat_lahir'))
                                <div class="invalid-feedback">{{ $errors->first('tempat_lahir') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="tanggal_lahir_masuk" class="form-label">Tanggal lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir_masuk"
                                   value="{{ $lama('masuk', 'tanggal_lahir') }}"
                                   class="form-control data-angka {{ $galat('masuk', 'tanggal_lahir') ? 'is-invalid' : '' }}" required>
                            @if ($galat('masuk', 'tanggal_lahir'))
                                <div class="invalid-feedback">{{ $errors->first('tanggal_lahir') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="agama_masuk" class="form-label">Agama</label>
                            <select name="agama" id="agama_masuk"
                                    class="form-select {{ $galat('masuk', 'agama') ? 'is-invalid' : '' }}" required>
                                <option value="">-- Pilih Agama --</option>
                                @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $opsi)
                                    <option value="{{ $opsi }}" {{ $lama('masuk', 'agama') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                                @endforeach
                            </select>
                            @if ($galat('masuk', 'agama'))
                                <div class="invalid-feedback">{{ $errors->first('agama') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="pendidikan_masuk" class="form-label">Pendidikan</label>
                            <select name="pendidikan" id="pendidikan_masuk"
                                    class="form-select {{ $galat('masuk', 'pendidikan') ? 'is-invalid' : '' }}" required>
                                <option value="">-- Pilih Pendidikan --</option>
                                @foreach (['Tidak Sekolah', 'SD', 'SMP', 'SMA', 'D1', 'D2', 'D3', 'S1', 'S2', 'S3'] as $opsi)
                                    <option value="{{ $opsi }}" {{ $lama('masuk', 'pendidikan') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                                @endforeach
                            </select>
                            @if ($galat('masuk', 'pendidikan'))
                                <div class="invalid-feedback">{{ $errors->first('pendidikan') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="pekerjaan_masuk" class="form-label">Pekerjaan</label>
                            <select name="pekerjaan" id="pekerjaan_masuk"
                                    class="form-select {{ $galat('masuk', 'pekerjaan') ? 'is-invalid' : '' }}" required>
                                <option value="">-- Pilih Pekerjaan --</option>
                                @foreach (['Belum Bekerja', 'Pelajar/Mahasiswa', 'Ibu Rumah Tangga', 'Petani', 'Buruh', 'Karyawan Swasta', 'PNS', 'TNI', 'POLRI', 'Wiraswasta', 'Pedagang', 'Sopir', 'Nelayan', 'Lainnya'] as $opsi)
                                    <option value="{{ $opsi }}" {{ $lama('masuk', 'pekerjaan') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                                @endforeach
                            </select>
                            @if ($galat('masuk', 'pekerjaan'))
                                <div class="invalid-feedback">{{ $errors->first('pekerjaan') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="kawin_masuk" class="form-label">Status perkawinan</label>
                            <select name="status_perkawinan" id="kawin_masuk"
                                    class="form-select {{ $galat('masuk', 'status_perkawinan') ? 'is-invalid' : '' }}" required>
                                <option value="">-- Pilih Status Perkawinan --</option>
                                @foreach (['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $opsi)
                                    <option value="{{ $opsi }}" {{ $lama('masuk', 'status_perkawinan') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                                @endforeach
                            </select>
                            @if ($galat('masuk', 'status_perkawinan'))
                                <div class="invalid-feedback">{{ $errors->first('status_perkawinan') }}</div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label for="alamat_asal" class="form-label">Alamat asal</label>
                            <input type="text" name="alamat_asal" id="alamat_asal"
                                   value="{{ $lama('masuk', 'alamat_asal') }}"
                                   placeholder="Alamat lengkap sebelum pindah"
                                   class="form-control {{ $galat('masuk', 'alamat_asal') ? 'is-invalid' : '' }}" required>
                            @if ($galat('masuk', 'alamat_asal'))
                                <div class="invalid-feedback">{{ $errors->first('alamat_asal') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="tgl_masuk" class="form-label">Tanggal pindah masuk</label>
                            <input type="date" name="tanggal_mutasi" id="tgl_masuk"
                                   value="{{ $lama('masuk', 'tanggal_mutasi') }}"
                                   class="form-control data-angka {{ $galat('masuk', 'tanggal_mutasi') ? 'is-invalid' : '' }}" required>
                            @if ($galat('masuk', 'tanggal_mutasi'))
                                <div class="invalid-feedback">{{ $errors->first('tanggal_mutasi') }}</div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label for="ket_masuk" class="form-label">Keterangan tambahan (opsional)</label>
                            <textarea name="keterangan" id="ket_masuk" rows="2" class="form-control">{{ $lama('masuk', 'keterangan') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary w-100 w-sm-auto">
                            <i class="bi bi-send"></i> Kirim Pengajuan Pindah Masuk
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    {{-- =========================================================== --}}
    {{-- TAB 3: FORM MUTASI KELUAR                                   --}}
    {{-- =========================================================== --}}
    <div id="tab-keluar" class="tab-panel {{ $tabAktif == 'keluar' ? 'active' : '' }}" role="tabpanel">
        <section class="kartu kartu-form">
            <div class="kartu-isi">
                <h2 class="kartu-judul mb-1">
                    <i class="bi bi-box-arrow-right"></i> Form Pengajuan Pindah Keluar
                </h2>
                <p class="small text-secondary mb-4">
                    Laporkan anggota keluarga yang pindah domisili ke luar wilayah.
                </p>

                <form action="{{ url('/mutasi/simpan') }}" method="POST">
                    @csrf
                    <input type="hidden" name="jenis" value="keluar">

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="penduduk_keluar" class="form-label">Pilih anggota keluarga</label>
                            <select name="penduduk_id" id="penduduk_keluar"
                                    class="form-select {{ $galat('keluar', 'penduduk_id') ? 'is-invalid' : '' }}" required>
                                <option value="">-- Pilih Anggota Aktif --</option>
                                @foreach ($anggotaAktif as $anggota)
                                    <option value="{{ $anggota->id }}"
                                        {{ $lama('keluar', 'penduduk_id') == $anggota->id ? 'selected' : '' }}>
                                        {{ $anggota->nama_lengkap }} ({{ $anggota->hubungan_keluarga }} - NIK: {{ $anggota->nik ?? 'Belum ada' }})
                                    </option>
                                @endforeach
                            </select>
                            @if ($galat('keluar', 'penduduk_id'))
                                <div class="invalid-feedback">{{ $errors->first('penduduk_id') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="tgl_keluar" class="form-label">Tanggal pindah keluar</label>
                            <input type="date" name="tanggal_mutasi" id="tgl_keluar"
                                   value="{{ $lama('keluar', 'tanggal_mutasi') }}"
                                   class="form-control data-angka {{ $galat('keluar', 'tanggal_mutasi') ? 'is-invalid' : '' }}" required>
                            @if ($galat('keluar', 'tanggal_mutasi'))
                                <div class="invalid-feedback">{{ $errors->first('tanggal_mutasi') }}</div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label for="alamat_tujuan" class="form-label">Alamat tujuan pindah</label>
                            <input type="text" name="alamat_tujuan" id="alamat_tujuan"
                                   value="{{ $lama('keluar', 'alamat_tujuan') }}"
                                   placeholder="Alamat lengkap tujuan pindah"
                                   class="form-control {{ $galat('keluar', 'alamat_tujuan') ? 'is-invalid' : '' }}" required>
                            @if ($galat('keluar', 'alamat_tujuan'))
                                <div class="invalid-feedback">{{ $errors->first('alamat_tujuan') }}</div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label for="ket_keluar" class="form-label">Keterangan tambahan (opsional)</label>
                            <textarea name="keterangan" id="ket_keluar" rows="2" class="form-control"
                                      placeholder="Contoh: Pindah mengikuti pekerjaan / menikah">{{ $lama('keluar', 'keterangan') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary w-100 w-sm-auto">
                            <i class="bi bi-send"></i> Kirim Pengajuan Pindah Keluar
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    {{-- =========================================================== --}}
    {{-- TAB 4: FORM MENINGGAL                                       --}}
    {{-- =========================================================== --}}
    <div id="tab-meninggal" class="tab-panel {{ $tabAktif == 'meninggal' ? 'active' : '' }}" role="tabpanel">
        <section class="kartu kartu-form">
            <div class="kartu-isi">
                <h2 class="kartu-judul mb-1">
                    <i class="bi bi-file-earmark-text"></i> Form Pengajuan Kematian (Meninggal)
                </h2>
                <p class="small text-secondary mb-4">
                    Laporkan peristiwa kematian anggota keluarga untuk pembaruan data kependudukan.
                </p>

                <form action="{{ url('/mutasi/simpan') }}" method="POST">
                    @csrf
                    <input type="hidden" name="jenis" value="meninggal">

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="penduduk_meninggal" class="form-label">Pilih anggota keluarga</label>
                            <select name="penduduk_id" id="penduduk_meninggal"
                                    class="form-select {{ $galat('meninggal', 'penduduk_id') ? 'is-invalid' : '' }}" required>
                                <option value="">-- Pilih Anggota Aktif --</option>
                                @foreach ($anggotaAktif as $anggota)
                                    <option value="{{ $anggota->id }}"
                                        {{ $lama('meninggal', 'penduduk_id') == $anggota->id ? 'selected' : '' }}>
                                        {{ $anggota->nama_lengkap }} ({{ $anggota->hubungan_keluarga }} - NIK: {{ $anggota->nik ?? 'Belum ada' }})
                                    </option>
                                @endforeach
                            </select>
                            @if ($galat('meninggal', 'penduduk_id'))
                                <div class="invalid-feedback">{{ $errors->first('penduduk_id') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="tgl_meninggal" class="form-label">Tanggal meninggal</label>
                            <input type="date" name="tanggal_mutasi" id="tgl_meninggal"
                                   value="{{ $lama('meninggal', 'tanggal_mutasi') }}"
                                   class="form-control data-angka {{ $galat('meninggal', 'tanggal_mutasi') ? 'is-invalid' : '' }}" required>
                            @if ($galat('meninggal', 'tanggal_mutasi'))
                                <div class="invalid-feedback">{{ $errors->first('tanggal_mutasi') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="tempat_meninggal" class="form-label">Tempat meninggal</label>
                            <input type="text" name="tempat_meninggal" id="tempat_meninggal"
                                   placeholder="Contoh: Rumah / RSUD"
                                   value="{{ $lama('meninggal', 'tempat_meninggal') }}"
                                   class="form-control {{ $galat('meninggal', 'tempat_meninggal') ? 'is-invalid' : '' }}" required>
                            @if ($galat('meninggal', 'tempat_meninggal'))
                                <div class="invalid-feedback">{{ $errors->first('tempat_meninggal') }}</div>
                            @endif
                        </div>

                        <div class="col-12">
                            <label for="ket_meninggal" class="form-label">Keterangan tambahan (opsional)</label>
                            <textarea name="keterangan" id="ket_meninggal" rows="2" class="form-control">{{ $lama('meninggal', 'keterangan') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary w-100 w-sm-auto">
                            <i class="bi bi-send"></i> Kirim Pengajuan Kematian
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    {{-- MODAL DETAIL RIWAYAT MUTASI (1 modal dinamis) --}}
    <div class="modal fade" id="modalDetailMutasi" tabindex="-1" aria-labelledby="judulDetailMutasi" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold mb-0" id="judulDetailMutasi">
                        <i class="bi bi-info-circle text-primary me-1"></i> Detail Pengajuan Mutasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <dl class="mb-0">
                        <div class="baris-data">
                            <dt>Jenis mutasi</dt>
                            <dd><span id="detailJenis" class="lencana"></span></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Nama penduduk</dt>
                            <dd id="detailNama"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Tanggal ajuan</dt>
                            <dd id="detailTanggal" class="data-angka"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Status validasi</dt>
                            <dd id="detailStatus"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Keterangan</dt>
                            <dd id="detailKeterangan" class="text-secondary"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Catatan RW</dt>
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
        document.getElementById('modalDetailMutasi')?.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            if (!btn) return;

            const elJenis = document.getElementById('detailJenis');
            elJenis.textContent = btn.dataset.jenis;
            elJenis.className = 'lencana ' + btn.dataset.kelasJenis;

            document.getElementById('detailNama').textContent = btn.dataset.nama;
            document.getElementById('detailTanggal').textContent = btn.dataset.tanggal;
            document.getElementById('detailKeterangan').textContent = btn.dataset.keterangan;

            document.getElementById('detailStatus').innerHTML =
                `<span class="lencana ${btn.dataset.kelasStatus}"><i class="bi ${btn.dataset.ikonStatus}"></i> ${btn.dataset.status}</span>`;

            const elCatatan = document.getElementById('detailCatatan');
            elCatatan.textContent = btn.dataset.catatan;
            elCatatan.className = (btn.dataset.kelasStatus === 'lencana-bahaya' && btn.dataset.catatan !== '-')
                ? 'text-danger fw-medium'
                : 'text-secondary';
        });
    </script>
@endpush

@section('footer')
@endsection