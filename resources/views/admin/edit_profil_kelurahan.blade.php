@extends('header')

@section('title', 'Edit Profil Kelurahan')

@section('hero')
    <p class="band-sapa">Informasi Instansi</p>
    <h1 class="band-judul">Edit Profil Kelurahan</h1>
    <p class="band-sub">Perbarui identitas, kontak, kepemimpinan, serta visi dan misi kelurahan.</p>
@endsection

@section('content')

    {{-- Info Strip & Tautan Pratinjau --}}
    <div class="info-strip d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-building-gear text-primary fs-5 mt-1"></i>
            <div>
                <div class="fw-bold text-body-emphasis">Data Profil Publik Kelurahan</div>
                <div class="small text-secondary">
                    Perubahan yang disimpan akan langsung tampil pada halaman profil kelurahan yang dapat diakses warga.
                </div>
            </div>
        </div>

        <div class="flex-shrink-0">
            <a href="{{ route('publik.profil') }}"
               target="_blank"
               rel="noopener"
               class="btn btn-outline-primary btn-sm w-100 w-md-auto">
                <i class="bi bi-box-arrow-up-right"></i> Lihat Halaman Publik
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-4 mb-4">
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali isian berikut:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('update_profil_kelurahan') }}" method="POST" class="vstack gap-4">
        @csrf
        @method('PUT')

        {{-- Kartu 1: Identitas & Alamat --}}
        <section class="kartu">
            <div class="kartu-isi">
                <h2 class="kartu-judul mb-3">
                    <i class="bi bi-geo-alt"></i> Identitas & Alamat
                </h2>

                <div class="row g-3">
                    <div class="col-12">
                        <label for="nama_kelurahan" class="form-label">Nama Kelurahan</label>
                        <input type="text"
                               id="nama_kelurahan"
                               name="nama_kelurahan"
                               class="form-control @error('nama_kelurahan') is-invalid @enderror"
                               value="{{ old('nama_kelurahan', $profil->nama_kelurahan ?? '') }}"
                               placeholder="Contoh: Kelurahan Tomulabutao Selatan">
                        @error('nama_kelurahan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="kecamatan" class="form-label">Kecamatan</label>
                        <input type="text"
                               id="kecamatan"
                               name="kecamatan"
                               class="form-control @error('kecamatan') is-invalid @enderror"
                               value="{{ old('kecamatan', $profil->kecamatan ?? '') }}">
                        @error('kecamatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="kabupaten_kota" class="form-label">Kabupaten/Kota</label>
                        <input type="text"
                               id="kabupaten_kota"
                               name="kabupaten_kota"
                               class="form-control @error('kabupaten_kota') is-invalid @enderror"
                               value="{{ old('kabupaten_kota', $profil->kabupaten_kota ?? '') }}">
                        @error('kabupaten_kota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="alamat" class="form-label">Alamat Lengkap</label>
                        <textarea id="alamat"
                                  name="alamat"
                                  rows="3"
                                  class="form-control @error('alamat') is-invalid @enderror"
                                  placeholder="Masukkan alamat kantor kelurahan">{{ old('alamat', $profil->alamat ?? '') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </section>

        {{-- Kartu 2: Kontak & Kepemimpinan --}}
        <section class="kartu">
            <div class="kartu-isi">
                <h2 class="kartu-judul mb-3">
                    <i class="bi bi-telephone"></i> Kontak & Kepemimpinan
                </h2>

                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label for="kode_pos" class="form-label">Kode Pos</label>
                        <input type="text"
                               id="kode_pos"
                               name="kode_pos"
                               inputmode="numeric"
                               maxlength="10"
                               class="form-control data-angka @error('kode_pos') is-invalid @enderror"
                               value="{{ old('kode_pos', $profil->kode_pos ?? '') }}">
                        @error('kode_pos')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="telepon" class="form-label">Telepon</label>
                        <input type="text"
                               id="telepon"
                               name="telepon"
                               inputmode="tel"
                               class="form-control data-angka @error('telepon') is-invalid @enderror"
                               value="{{ old('telepon', $profil->telepon ?? '') }}">
                        @error('telepon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="email" class="form-label">Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $profil->email ?? '') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="nama_lurah" class="form-label">Nama Lurah</label>
                        <input type="text"
                               id="nama_lurah"
                               name="nama_lurah"
                               class="form-control @error('nama_lurah') is-invalid @enderror"
                               value="{{ old('nama_lurah', $profil->nama_lurah ?? '') }}"
                               placeholder="Nama lengkap beserta gelar (jika ada)">
                        @error('nama_lurah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </section>

        {{-- Kartu 3: Visi & Misi --}}
        <section class="kartu">
            <div class="kartu-isi">
                <h2 class="kartu-judul mb-3">
                    <i class="bi bi-bullseye"></i> Visi & Misi
                </h2>

                <div class="row g-3">
                    <div class="col-12">
                        <label for="visi" class="form-label">Visi</label>
                        <textarea id="visi"
                                  name="visi"
                                  rows="3"
                                  class="form-control @error('visi') is-invalid @enderror">{{ old('visi', $profil->visi ?? '') }}</textarea>
                        @error('visi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="misi" class="form-label">Misi</label>
                        <textarea id="misi"
                                  name="misi"
                                  rows="5"
                                  class="form-control @error('misi') is-invalid @enderror">{{ old('misi', $profil->misi ?? '') }}</textarea>
                        @error('misi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4" style="border-color: var(--warna-garis);">

                <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2">
                    <a href="{{ route('publik.profil') }}" class="btn btn-outline-primary">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </section>
    </form>

@endsection