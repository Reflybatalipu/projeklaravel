{{--- @extends('header')
@section('content')
  <div class="card">
    <div class="container">
            <h3>Masukkan Data Login</h3>
            <br>
        <div>  

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <br>
    <form method="POST" action="{{ route('proses_login_admin') }}">
        @csrf
        
            <label for="username">Username</label><br>
            <input type="text" name="username" id="username"  value = {{ session('usn') }} >
        </div><br>

        <div>
            <label for="password">Password</label><br>
            <input type="password" name="password" id="password"  value = {{ session('pass') }} >
        </div><br>

        <button type="submit">Masuk</button>
    </form>
    
    </div>
  </div>
@endsection --}}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Akun</title>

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

        /* Card Login */
        .auth-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(24, 55, 168, 0.08);
            width: 100%;
            max-width: 480px; /* Disamakan dengan halaman registrasi */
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

        /* Tombol Masuk */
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

        /* Link Daftar (teks biasa, bukan tombol) */
        .link-daftar {
            color: var(--biru-navbar);
            font-weight: 600;
            text-decoration: none;
        }

        .link-daftar:hover {
            color: var(--biru-garis);
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- Wrapper Flexbox agar card otomatis ke tengah layar -->
    <div class="d-flex justify-content-center align-items-center min-vh-100 p-3">

        <!-- Card Login -->
        <div class="auth-card">

            <div class="text-center mb-4">
                <h3 class="fw-bold mb-2" style="color: var(--teks-judul);">Login Admin</h3>
                <p class="text-muted" style="font-size: 0.9rem;">Silahkan masuk sebagai Admin</p>
            </div>

            <!-- Alert untuk Pesan Sukses/Error -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('proses_login_admin') }}">
                @csrf

                <!-- 1. Username -->
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control"
                           value="{{ session('usn') }}" placeholder="Masukkan username"
                           autocomplete="username" required>
                </div>

                <!-- 2. Password -->
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control"
                           value="{{ session('pass') }}" placeholder="Masukkan password"
                           autocomplete="current-password" required>
                </div>

                <button type="submit" class="btn btn-navy w-100 mb-4">
                    MASUK
                </button>
            </form>

            <hr class="my-4" style="border-color: #dde5f5;">

            <!-- Link Daftar (bukan tombol) -->
            <div class="text-center">
                <a href="{{ url('/') }}" class="link-daftar" style="font-size: 0.85rem;">← Kembali ke beranda</a>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS (Untuk fitur close alert) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>