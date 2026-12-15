@php
    $beranda = url('/');
    $peran = auth()->check() ? (auth()->user()->peran ?? null) : null;
    $adaLogo = file_exists(public_path('img/logo.png'));
    $namaAkun = auth()->check() ? (auth()->user()->name ?? auth()->user()->nama ?? 'Akun') : null;
@endphp
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Sistem Kependudukan') - Tomulabutao Selatan</title>
        <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0">
        <link href="{{ asset('css/tomulabutao.css') }}" rel="stylesheet">
        @stack('styles')
        
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </head>
    <body>
        
        <header class="nav-kaca" id="navKaca">
            <a class="nav-merek" href="{{ $beranda }}">
                @if ($adaLogo)
                    <img src="{{ asset('img/logo.png') }}" alt="" class="nav-logo">
                @else
                    <span class="nav-logo nav-logo-teks" aria-hidden="true">TS</span>
                @endif
                <span class="nav-nama">{{ $profil->nama_kelurahan ?? 'Tomulabutao Selatan' }}</span>
            </a>

            <button type="button" class="nav-toggle d-lg-none" id="navToggle"
                    aria-label="Buka menu" aria-controls="navMenu" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>


            <nav class="nav-menu" id="navMenu" aria-label="Menu utama">
                <ul class="nav-daftar">
                @guest
                    @guest
                    <li><a class="nav-tautan {{ request()->routeIs('publik.index') ? 'aktif' : '' }}" href="{{ route('publik.index') }}">Beranda</a></li>
                    <li><a class="nav-tautan {{ request()->routeIs('publik.profil') ? 'aktif' : '' }}" href="{{ route('publik.profil') }}">Profil</a></li>
                @endguest
                @endguest
                
                    @auth
                        @if ($peran === 'admin')
                            <li><a class="nav-tautan {{ request()->routeIs('dashboard_admin') ? 'aktif' : '' }}"
                                   href="{{ route('dashboard_admin') }}">Dashboard</a></li>
                           
                            <li class="dropdown d-none d-lg-block">
                                <a class="nav-tautan dropdown-toggle {{ request()->routeIs('user_rw', 'form_user_rw', 'edit_user_rw', 'akun_warga*') ? 'aktif' : '' }}"
                                   href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Kelola Akun</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item {{ request()->routeIs('admin.verifikasi') ? 'aktiv' : '' }}"
                                        href="{{ route('admin.verifikasi') }}">
                                        Verifikasi Akun
                                        @if (($jumlahPendaftar ?? 0) > 0)
                                            <span class="lencana lencana-bahaya ms-2 py-0">{{ $jumlahPendaftar }}</span>
                                        @endif
                                    </a></li>
                                    <li><a class="dropdown-item {{ request()->routeIs('user_rw', 'form_user_rw', 'edit_user_rw') ? 'active' : '' }}"
                                           href="{{ route('user_rw') }}">Akun RW</a></li>
                                    <li><a class="dropdown-item {{ request()->routeIs('akun_warga*') ? 'active' : '' }}"
                                           href="{{ route('akun_warga') }}">Akun Penduduk</a></li>
                                    
                                </ul>
                            </li>
                            <li class="d-lg-none">
                                <div class="nav-sub">Kelola akun</div>
                                <a class="nav-tautan {{ request()->routeIs('user_rw', 'form_user_rw', 'edit_user_rw') ? 'aktif' : '' }}"
                                   href="{{ route('user_rw') }}">Akun RW</a>
                                <a class="nav-tautan {{ request()->routeIs('akun_warga*') ? 'aktif' : '' }}"
                                   href="{{ route('akun_warga') }}">Akun Penduduk</a>
                            </li>
                            <li><a class="nav-tautan {{ request()->routeIs('rekap*') ? 'aktif' : '' }}"
                                   href="{{ route('rekap') }}">Rekap</a></li>
                            <li><a class="nav-tautan {{ request()->routeIs('edit_profil_kelurahan') ? 'aktif' : '' }}"
                                   href="{{ route('edit_profil_kelurahan') }}">Profil Kelurahan</a></li>

                        @elseif ($peran === 'ketua_rw')
                            <li><a class="nav-tautan {{ request()->routeIs('rw.dashboard') ? 'aktif' : '' }}"
                                   href="{{ route('rw.dashboard') }}">Dashboard</a></li>
                            <li><a class="nav-tautan {{ request()->routeIs('rw.pengajuan') ? 'aktif' : '' }}"
                                href="{{ route('rw.pengajuan') }}">
                                Pengajuan
                                @if (($jumlahPengajuanMenunggu ?? 0) > 0)
                                    <span class="lencana lencana-bahaya ms-2 py-0">{{ $jumlahPengajuanMenunggu }}</span>
                                @endif
                            </a></li>
                            <li><a class="nav-tautan {{ request()->routeIs('rw.verifikasi') ? 'aktif' : '' }}"
                                href="{{ route('rw.verifikasi') }}">
                                Verifikasi Akun
                                @if (($jumlahPendaftar ?? 0) > 0)
                                    <span class="lencana lencana-bahaya ms-2 py-0">{{ $jumlahPendaftar }}</span>
                                @endif
                            </a></li>

                        @elseif (Route::has('beranda.penduduk'))
                            <li><a class="nav-tautan {{ request()->routeIs('beranda.penduduk') ? 'aktif' : '' }}"
                                   href="{{ route('beranda.penduduk') }}">Dashboard</a></li>
                            <li><a class="nav-tautan {{ request()->routeIs('mutasi') ? 'aktif' : '' }}"
                                   href="{{ route('mutasi') }}">Pengajuan</a></li>
                        @endif
                    @endauth
                </ul>

                <div class="nav-aksi">
                    @guest
                        <div class="dropdown d-none d-lg-block">
                            <button class="btn-nav dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Login</button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('login') }}">Login Penduduk</a></li>
                                <li><a class="dropdown-item" href="{{ route('rw.login') }}">Login RW</a></li>
                            </ul>
                        </div>
                        <div class="d-lg-none">
                            <div class="nav-sub">Login sebagai</div>
                            <a class="nav-tautan" href="{{ route('login') }}">Masyarakat</a>
                            <a class="nav-tautan" href="{{ route('rw.login') }}">RW</a>
                        </div>
                    @endguest

                    @auth
                        @if ($peran === 'admin')
                            {{-- Desktop: menu turun berisi Ubah Password dan Keluar --}}
                            <div class="dropdown d-none d-lg-block">
                                <button class="btn-nav dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-circle"></i>
                                    <span class="d-inline-block text-truncate" style="max-width: 140px;">{{ $namaAkun }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item {{ request()->routeIs('ubah_password*') ? 'active' : '' }}"
                                           href="{{ route('ubah_password') }}"><i class="bi bi-key me-2"></i>Ubah Password</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout_admin') }}" class="m-0">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                            {{-- HP: langsung di panel menu --}}
                            <div class="d-lg-none">
                                <div class="nav-sub">{{ $namaAkun }}</div>
                                <a class="nav-tautan {{ request()->routeIs('ubah_password*') ? 'aktif' : '' }}"
                                   href="{{ route('ubah_password') }}">Ubah Password</a>
                                <form method="POST" action="{{ route('logout_admin') }}" class="nav-keluar mt-2">
                                    @csrf
                                    <button type="submit" class="btn-nav"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                                </form>
                            </div>
                        @else
                            {{-- RW memakai rw.logout, penduduk memakai logout --}}
                            @php $ruteKeluar = $peran === 'rw' ? 'rw.logout' : 'logout'; @endphp
                            @if (Route::has($ruteKeluar))
                                <form method="POST" action="{{ route($ruteKeluar) }}" class="nav-keluar">
                                    @csrf
                                    <button type="submit" class="btn-nav"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                                </form>
                            @endif
                        @endif
                    @endauth
                </div>
            </nav>
        </header>
        @hasSection('hero')
            <section class="band @yield('band_kelas')">
                <div class="wadah">@yield('hero')</div>
            </section>
        @elseif (View::hasSection('judul'))
            <section class="band @yield('band_kelas')">
                <div class="wadah">
                    <h1 class="band-judul">@yield('judul')</h1>
                    @hasSection('subjudul')
                        <p class="band-sub">@yield('subjudul')</p>
                    @endif
                </div>
            </section>
        @else
            <div class="band band-tipis" aria-hidden="true"></div>
        @endif

        <main class="wadah isi-halaman">
            {{-- Pesan sesi untuk halaman admin (dulu ditampilkan oleh layout admin lama) --}}
            @if ($peran === 'admin')
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif
            @endif

            @yield('content')
        </main>

        <footer class="footer-sistem py-4 text-center">
            <div class="wadah">
                &copy; {{ date('Y') }} Tomulabutao Selatan. Sistem Kependudukan.
            </div>
        </footer>

        <script>
        function pindahTab(namaTab, tombol) {
            document.querySelectorAll('.tab-panel').forEach(function (panel) {
                panel.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(function (btn) {
                btn.classList.remove('active');
                btn.setAttribute('aria-selected', 'false');
            });

            document.getElementById('tab-' + namaTab).classList.add('active');
            tombol.classList.add('active');
            tombol.setAttribute('aria-selected', 'true');
        }
        (function () {
            var nav = document.getElementById('navKaca');
            var tombol = document.getElementById('navToggle');
            var menu = document.getElementById('navMenu');

            function perbarui() {
                nav.classList.toggle('is-scrolled', window.scrollY > 10);
            }
            function atur(buka) {
                menu.classList.toggle('terbuka', buka);
                nav.classList.toggle('menu-terbuka', buka);
                tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
                tombol.setAttribute('aria-label', buka ? 'Tutup menu' : 'Buka menu');
            }

            tombol.addEventListener('click', function () { atur(!menu.classList.contains('terbuka')); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { atur(false); } });
            document.addEventListener('click', function (e) { if (!nav.contains(e.target)) { atur(false); } });
            menu.addEventListener('click', function (e) { if (e.target.closest('a.nav-tautan')) { atur(false); } });
            window.addEventListener('resize', function () { if (window.innerWidth >= 992) { atur(false); } });
            window.addEventListener('scroll', perbarui, { passive: true });
            perbarui();
            
            var ids = ['beranda', 'statistik', 'profil'].filter(function (i) { return document.getElementById(i); });
            if (ids.length) {
                var tautan = document.querySelectorAll('.nav-tautan[href*="#"]');
                var spy = function () {
                    var aktif = ids[0];
                    ids.forEach(function (i) {
                        if (document.getElementById(i).getBoundingClientRect().top <= 140) { aktif = i; }
                    });
                    tautan.forEach(function (a) {
                        a.classList.toggle('aktif', a.getAttribute('href').split('#')[1] === aktif);
                    });
                };
                window.addEventListener('scroll', spy, { passive: true });
                spy();
            }
        })();
        </script>
        @stack('scripts')
        @yield('footer')
    </body>
</html>