@extends('header')

@section('title', 'Ubah Password')

@section('hero')
    <p class="band-sapa">Keamanan Akun</p>
    <h1 class="band-judul">Ubah Password</h1>
    <p class="band-sub">Perbarui kata sandi akun Anda secara berkala untuk menjaga keamanan data.</p>
@endsection

@section('content')
    <div class="mx-auto" style="max-width: 560px;">

        {{-- Info Strip --}}
        <div class="info-strip d-flex align-items-start gap-3 mb-4">
            <i class="bi bi-shield-lock-fill text-primary fs-5 mt-1"></i>
            <div>
                <div class="fw-bold text-body-emphasis">Tips Keamanan Kata Sandi</div>
                <div class="small text-secondary">
                    Gunakan minimal 8 karakter dengan kombinasi huruf dan angka yang mudah Anda ingat namun sulit ditebak orang lain.
                </div>
            </div>
        </div>

        {{-- Kartu Form Ubah Password --}}
        <section class="kartu">
            <div class="kartu-isi">
                <h2 class="kartu-judul mb-3">
                    <i class="bi bi-key"></i> Ganti Kata Sandi
                </h2>

                @if (session('success'))
                    <div class="alert alert-success rounded-4 mb-3">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger rounded-4 mb-3">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('simpan_password') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="password_lama" class="form-label">Password Lama</label>
                        <div class="input-group">
                            <input type="password"
                                   id="password_lama"
                                   name="password_lama"
                                   class="form-control @error('password_lama') is-invalid @enderror"
                                   autocomplete="current-password"
                                   placeholder="Masukkan password saat ini"
                                   required>
                            <button type="button" class="btn btn-outline-primary btn-lihat">Lihat</button>
                        </div>
                        @error('password_lama')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru</label>
                        <div class="input-group">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   autocomplete="new-password"
                                   placeholder="Minimal 8 karakter"
                                   minlength="8"
                                   required>
                            <button type="button" class="btn btn-outline-primary btn-lihat">Lihat</button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @else
                            <div class="form-text">Minimal 8 karakter.</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <div class="input-group">
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   class="form-control"
                                   autocomplete="new-password"
                                   placeholder="Ulangi password baru"
                                   minlength="8"
                                   required>
                            <button type="button" class="btn btn-outline-primary btn-lihat">Lihat</button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary w-100 w-sm-auto">
                            <i class="bi bi-check-lg"></i> Simpan Password
                        </button>
                    </div>
                </form>
            </div>
        </section>

    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.btn-lihat').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = btn.previousElementSibling;
                const tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                btn.textContent = tampil ? 'Sembunyi' : 'Lihat';
            });
        });
    </script>
@endpush