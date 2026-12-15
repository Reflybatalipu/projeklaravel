@extends('header')

@section('title', 'Edit Data Anggota Keluarga')
@section('judul', 'Edit Data Anggota Keluarga')
@section('subjudul')
    Kepala keluarga: {{ $user->nama }} &middot; No. KK {{ $kk->no_kk }}
@endsection

@section('content')

<a href="{{ route('beranda.penduduk') }}" class="tautan-kembali"><i class="bi bi-arrow-left"></i> Kembali ke dashboard</a>

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Periksa kembali isian Anda!</strong> Terdapat kolom yang belum sesuai.
    </div>
@endif

<section class="kartu kartu-form">
    <div class="kartu-isi">
        <form method="POST" action="{{ url('/update_anggota/' . $anggota->id) }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nik" class="form-label">NIK (16 Digit)</label>
                    <input type="text" name="nik" id="nik" maxlength="16" inputmode="numeric"
                           value="{{ old('nik', $anggota->nik) }}"
                           class="form-control data-angka @error('nik') is-invalid @enderror"
                           {{ $anggota->nik ? 'readonly' : '' }}>
                    <div class="form-text">
                        @if ($anggota->nik)
                            <em>NIK sudah terkunci dan tidak dapat diubah.</em>
                        @else
                            <em>NIK belum diisi. Silakan lengkapi 16 digit NIK.</em>
                        @endif
                    </div>
                    @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap"
                           value="{{ old('nama_lengkap', $anggota->nama_lengkap) }}"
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
                            <option value="{{ $opsi }}" {{ old('hubungan_keluarga', $anggota->hubungan_keluarga) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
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
                            <option value="{{ $opsi }}" {{ old('jenis_kelamin', $anggota->jenis_kelamin) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('jenis_kelamin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                           value="{{ old('tempat_lahir', $anggota->tempat_lahir) }}"
                           class="form-control @error('tempat_lahir') is-invalid @enderror" required>
                    @error('tempat_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                           value="{{ old('tanggal_lahir', $anggota->tanggal_lahir ? \Carbon\Carbon::parse($anggota->tanggal_lahir)->format('Y-m-d') : '') }}"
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
                            <option value="{{ $opsi }}" {{ old('agama', $anggota->agama) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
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
                            <option value="{{ $opsi }}" {{ old('pendidikan', $anggota->pendidikan) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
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
                        @foreach (['Belum Bekerja', 'Pelajar/Mahasiswa', 'Ibu Rumah Tangga', 'Petani', 'Buruh', 'Karyawan Swasta', 'PNS', 'TNI', 'POLRI', 'Wiraswasta', 'Pedagang', 'Sopir', 'Nelayan', 'Lainnya'] as $opsi)
                            <option value="{{ $opsi }}" {{ old('pekerjaan', $anggota->pekerjaan) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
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
                            <option value="{{ $opsi }}" {{ old('status_perkawinan', $anggota->status_perkawinan) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('status_perkawinan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('beranda.penduduk') }}" class="btn btn-outline-primary">Kembali</a>
            </div>
        </form>
    </div>
</section>

@endsection

@section('footer')
@endsection
