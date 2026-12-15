@extends('header')

@section('title', 'Lengkapi Data Penduduk')
@section('judul', 'Lengkapi Data Penduduk')
@section('subjudul', 'Isi data kartu keluarga dan data kepala keluarga Anda.')

@section('content')

<a href="{{ route('beranda.penduduk') }}" class="tautan-kembali"><i class="bi bi-arrow-left"></i> Kembali ke dashboard</a>

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Periksa kembali isian Anda!</strong> Terdapat kolom yang belum sesuai.
    </div>
@endif

<form action="{{ route('profil.penduduk.update') }}" method="POST">
    @csrf
    @method('PUT')

    <section class="kartu kartu-form mb-4">
        <div class="kartu-isi">
            <h2 class="kartu-judul mb-3"><i class="bi bi-house-heart"></i> Data Kartu Keluarga</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="no_kk" class="form-label">No. KK</label>
                    <input type="text" id="no_kk" value="{{ $kk->no_kk }}" class="form-control data-angka" disabled>
                </div>
                <div class="col-md-6">
                    <label for="rukun_warga_id" class="form-label">Rukun Warga (RW)</label>
                    <select name="rukun_warga_id" id="rukun_warga_id" class="form-select @error('rukun_warga_id') is-invalid @enderror" required>
                        <option value="">-- Pilih RW --</option>
                        @foreach ($daftarRw as $rw)
                            <option value="{{ $rw->id }}"
                                {{ old('rukun_warga_id', $kk->rukun_warga_id) == $rw->id ? 'selected' : '' }}>
                                RW {{ $rw->nomor_rw }} - {{ $rw->nama_ketua }}
                            </option>
                        @endforeach
                    </select>
                    @error('rukun_warga_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat', $kk->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </section>

    <section class="kartu kartu-form mb-4">
        <div class="kartu-isi">
            <h2 class="kartu-judul mb-3"><i class="bi bi-person-badge"></i> Data Kepala Keluarga</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nik" class="form-label">NIK</label>
                    <input type="text" id="nik" value="{{ $penduduk->nik }}" class="form-control data-angka" disabled>
                </div>
                <div class="col-md-6">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap"
                           value="{{ old('nama_lengkap', $penduduk->nama_lengkap) }}"
                           class="form-control @error('nama_lengkap') is-invalid @enderror" required>
                    @error('nama_lengkap')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        @foreach (['Laki-laki', 'Perempuan'] as $opsi)
                            <option value="{{ $opsi }}" {{ old('jenis_kelamin', $penduduk->jenis_kelamin) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('jenis_kelamin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                           value="{{ old('tempat_lahir', $penduduk->tempat_lahir) }}"
                           class="form-control @error('tempat_lahir') is-invalid @enderror" required>
                    @error('tempat_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                           value="{{ old('tanggal_lahir', $penduduk->tanggal_lahir?->format('Y-m-d')) }}"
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
                            <option value="{{ $opsi }}" {{ old('agama', $penduduk->agama) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('agama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="pendidikan" class="form-label">Pendidikan Terakhir</label>
                    <select name="pendidikan" id="pendidikan" class="form-select @error('pendidikan') is-invalid @enderror" required>
                        <option value="">-- Pilih Pendidikan --</option>
                        @foreach (['Tidak Sekolah', 'SD', 'SMP', 'SMA', 'D1', 'D2', 'D3', 'S1', 'S2', 'S3'] as $opsi)
                            <option value="{{ $opsi }}" {{ old('pendidikan', $penduduk->pendidikan) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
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
                            <option value="{{ $opsi }}" {{ old('pekerjaan', $penduduk->pekerjaan) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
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
                            <option value="{{ $opsi }}" {{ old('status_perkawinan', $penduduk->status_perkawinan) == $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
                        @endforeach
                    </select>
                    @error('status_perkawinan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </section>

    <div class="d-flex flex-wrap gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('beranda.penduduk') }}" class="btn btn-outline-primary">Batal</a>
    </div>
</form>

@endsection