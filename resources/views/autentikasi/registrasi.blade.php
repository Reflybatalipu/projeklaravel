<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun</title>

    <!-- 1. Bootstrap 5 via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- 2. Font Poppins via Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- 3. Custom Style -->
    <style>
        :root {
            --biru-navbar: #1837a8;
            --biru-garis: #0a74ff;
            --teks-judul: #14284b;
            --bg-color: #f0f4ff;
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Poppins', Arial, sans-serif;
            color: #1f2a44;
        }

        /* Card */
        .auth-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(24, 55, 168, 0.08);
            width: 100%;
            max-width: 480px; 
            padding: 3rem 2.5rem;
            border: none;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--teks-judul);
        }

        .form-control {
            padding: 0.75rem 1rem;
            border: 1.5px solid #cfd9ef;
            border-radius: 8px;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--biru-garis);
            box-shadow: 0 0 0 0.25rem rgba(10, 116, 255, 0.15);
        }

        /* Ikon panah dropdown pada <select> */
        select.form-control {
            appearance: none;           
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2314284b' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 12px;
            padding-right: 2.5rem;      
            cursor: pointer;
        }

        /* Warna ikon berubah saat focus */
        select.form-control:focus {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%230a74ff' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        }

        /* Tombol Daftar */
        .btn-navy {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 8px;
            background: linear-gradient(135deg, #1e48b4 0%, #17338a 100%);
            box-shadow: 0 4px 12px rgba(23, 51, 138, 0.25);
            font-weight: 600;
            color: #fff;
            transition: all 0.2s ease;
        }

        .btn-navy:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(23, 51, 138, 0.35);
            color: #fff;
        }

        /* Link Masuk */
        .link-masuk {
            color: var(--biru-navbar);
            font-weight: 600;
            text-decoration: none;
        }

        .link-masuk:hover {
            color: var(--biru-garis);
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- Wrapper Flexbox agar card otomatis ke tengah layar -->
    <div class="d-flex justify-content-center align-items-center min-vh-100 p-3">

        <!-- Card Registrasi -->
        <div class="auth-card">

            <div class="text-center mb-4">
                <h3 class="fw-bold mb-2" style="color: var(--teks-judul);">Registrasi Akun</h3>
                <p class="text-muted" style="font-size: 0.9rem;">Masukkan Data Kartu Keluarga dan Kepala Keluarga</p>
            </div>

            <form action="{{ route('prosesRegis') }}" method="POST">
                @csrf

                <!-- 1. No KK -->
                <div class="mb-3">
                    <label for="no_kk" class="form-label">No Kartu Keluarga (KK)</label>
                    <input type="text" name="no_kk" id="no_kk" value="{{ old('no_kk') }}"
                           class="form-control @error('no_kk') is-invalid @enderror"
                           maxlength="16" inputmode="numeric" placeholder="16 digit No KK" required>
                    @error('no_kk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- 2. NIK -->
                <div class="mb-3">
                    <label for="nik" class="form-label">NIK Kepala Keluarga</label>
                    <input type="text" name="nik" id="nik" value="{{ old('nik') }}"
                           class="form-control @error('nik') is-invalid @enderror"
                           maxlength="16" inputmode="numeric" placeholder="16 digit NIK" required>
                    @error('nik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- 3. Nama Lengkap -->
                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap') }}"
                           class="form-control @error('nama_lengkap') is-invalid @enderror"
                           placeholder="Sesuai KTP" required>
                    @error('nama_lengkap')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- 4. Rukun Warga (BARU) -->
                <div class="mb-3">
                    <label for="rukun_warga_id" class="form-label">Rukun Warga (RW)</label>
                    <select name="rukun_warga_id" id="rukun_warga_id"
                            class="form-control @error('rukun_warga_id') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih RW --</option>
                        @foreach ($daftarRw as $rw)
                            <option value="{{ $rw->id }}"
                                {{ old('rukun_warga_id') == $rw->id ? 'selected' : '' }}>
                                RW {{ $rw->nomor_rw }} - {{ $rw->nama_ketua }}
                            </option>
                        @endforeach
                    </select>
                    @error('rukun_warga_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>     

                <!-- 5. Username -->
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" value="{{ old('username') }}"
                           class="form-control @error('username') is-invalid @enderror"
                           placeholder="Username untuk login" autocomplete="username" required>
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- 6. Password -->
                <div class="mb-4">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Buat kata sandi" autocomplete="new-password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn btn-navy w-100 mb-4">
                    Daftar
                </button>
            </form>

            <hr class="my-4" style="border-color: #dde5f5;">

            <!-- Link Login -->
            <div class="text-center">
                <span class="text-muted" style="font-size: 0.85rem;">Sudah punya akun?</span>
                <a href="{{ url('/login') }}" class="link-masuk" style="font-size: 0.85rem;">Masuk sekarang</a>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS (Opsional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>