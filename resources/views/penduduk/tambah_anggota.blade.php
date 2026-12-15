@extends('header')

@section('title', 'Tambah Anggota Keluarga')
@section('judul', 'Tambah Anggota Keluarga')
@section('subjudul', 'Isi data anggota keluarga yang akan ditambahkan ke kartu keluarga Anda.')

@section('content')

<a href="{{ route('beranda.penduduk') }}" class="tautan-kembali"><i class="bi bi-arrow-left"></i> Kembali ke dashboard</a>

@if (session('error'))
    <div class="alert alert-danger" role="alert">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Periksa kembali isian Anda!</strong> Terdapat kolom yang belum sesuai.
    </div>
@endif

{{-- Identitas kepala keluarga --}}
<section class="kartu kartu-form mb-4">
    <div class="kartu-isi">
        <h2 class="kartu-judul"><i class="bi bi-person-badge"></i> Kepala keluarga</h2>
        <dl class="mb-0">
            <div class="baris-data">
                <dt>Nama</dt>
                <dd>{{ $penduduk->nama_lengkap }}</dd>
            </div>
            <div class="baris-data">
                <dt>NIK</dt>
                <dd class="data-angka">{{ $penduduk->nik }}</dd>
            </div>
        </dl>
    </div>
</section>

{{-- Form tambah anggota keluarga --}}
<section class="kartu kartu-form">
    <div class="kartu-isi">
        <h2 class="kartu-judul mb-3"><i class="bi bi-person-plus"></i> Data anggota keluarga</h2>
        <form action="{{ route('simpanAnggotaKeluarga') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nik" class="form-label">NIK (16 Digit)</label>
                    <input type="text" name="nik" id="nik" maxlength="16" inputmode="numeric"
                           value="{{ old('nik') }}"
                           class="form-control @error('nik') is-invalid @enderror">
                    @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap"
                           value="{{ old('nama_lengkap') }}"
                           class="form-control @error('nama_lengkap') is-invalid @enderror" required>
                    @error('nama_lengkap')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="hubungan_keluarga" class="form-label">Hubungan Keluarga</label>
                    <select name="hubungan_keluarga" id="hubungan_keluarga" class="form-select @error('hubungan_keluarga') is-invalid @enderror" required>
                        <option value="">-- Pilih Hubungan Keluarga --</option>
                        @foreach (['Istri', 'Anak', 'Orang Tua', 'Mertua', 'Famili Lain'] as $opsi)
                            <option value="{{ $opsi }}" {{ old('hubungan_keluarga') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('hubungan_keluarga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        @foreach (['Laki-laki', 'Perempuan'] as $opsi)
                            <option value="{{ $opsi }}" {{ old('jenis_kelamin') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('jenis_kelamin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                           value="{{ old('tempat_lahir') }}"
                           class="form-control @error('tempat_lahir') is-invalid @enderror" required>
                    @error('tempat_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                           value="{{ old('tanggal_lahir') }}"
                           class="form-control @error('tanggal_lahir') is-invalid @enderror" required>
                    @error('tanggal_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="agama" class="form-label">Agama</label>
                    <select name="agama" id="agama" class="form-select @error('agama') is-invalid @enderror" required>
                        <option value="">-- Pilih Agama --</option>
                        @foreach (['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $opsi)
                            <option value="{{ $opsi }}" {{ old('agama') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('agama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="pendidikan" class="form-label">Pendidikan</label>
                    <select name="pendidikan" id="pendidikan" class="form-select @error('pendidikan') is-invalid @enderror" required>
                        <option value="">-- Pilih Pendidikan --</option>
                        @foreach (['Tidak Sekolah', 'SD', 'SMP', 'SMA', 'D1', 'D2', 'D3', 'S1', 'S2', 'S3'] as $opsi)
                            <option value="{{ $opsi }}" {{ old('pendidikan') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('pendidikan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="pekerjaan" class="form-label">Pekerjaan</label>
                    <select name="pekerjaan" id="pekerjaan" class="form-select @error('pekerjaan') is-invalid @enderror" required>
                        <option value="">-- Pilih Pekerjaan --</option>
                        @foreach (['Belum Bekerja', 'Pelajar/Mahasiswa', 'Ibu Rumah Tangga', 'Petani', 'Buruh', 'Karyawan Swasta', 'PNS', 'TNI', 'Polri', 'Wiraswasta', 'Pedagang', 'Sopir', 'Nelayan'] as $opsi)
                            <option value="{{ $opsi }}" {{ old('pekerjaan') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('pekerjaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="status_perkawinan" class="form-label">Status Perkawinan</label>
                    <select name="status_perkawinan" id="status_perkawinan" class="form-select @error('status_perkawinan') is-invalid @enderror" required>
                        <option value="">-- Pilih Status Perkawinan --</option>
                        @foreach (['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $opsi)
                            <option value="{{ $opsi }}" {{ old('status_perkawinan') == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('status_perkawinan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Simpan Anggota</button>
                <button type="button" class="btn btn-outline-primary" onclick="window.history.back();">Kembali</button>
            </div>
        </form>
    </div>
</section>

@endsection

@section('footer')
@endsection
