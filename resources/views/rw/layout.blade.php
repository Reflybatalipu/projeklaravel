@extends('header')

@section('content')
<div class="w-100 mx-auto mt-4 px-3" style="max-width: 1100px;">

    {{-- HEADER --}}
    {{-- <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0">@yield('judul', 'Dashboard') RW {{ $rw->nomor_rw ?? '-' }}</h3>
            <small class="text-muted">Ketua RW: {{ $user->nama }}</small>
        </div>
    </div> --}}

    {{-- NAVBAR (3 item) --}}
    {{-- <div class="nav tab-nav mb-4" role="tablist">

        <a href="{{ route('rw.dashboard') }}"
           role="tab"
           class="nav-link tab-btn {{ request()->routeIs('rw.dashboard') ? 'active' : '' }}"
           aria-selected="{{ request()->routeIs('rw.dashboard') ? 'true' : 'false' }}">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <a href="{{ route('rw.pengajuan') }}"
           role="tab"
           class="nav-link tab-btn {{ request()->routeIs('rw.pengajuan') ? 'active' : '' }}"
           aria-selected="{{ request()->routeIs('rw.pengajuan') ? 'true' : 'false' }}">
            <i class="bi bi-file-earmark-text"></i> Pengajuan
        </a>

        <a href="{{ route('rw.verifikasi') }}"
           role="tab"
           class="nav-link tab-btn {{ request()->routeIs('rw.verifikasi') ? 'active' : '' }}"
           aria-selected="{{ request()->routeIs('rw.verifikasi') ? 'true' : 'false' }}">
            <i class="bi bi-person-check"></i> Verifikasi Akun
            @if (($jumlahPendaftar ?? 0) > 0)
                <span class="badge bg-danger ms-1">{{ $jumlahPendaftar }}</span>
            @endif
        </a>

    </div> --}}

    {{-- FLASH MESSAGES --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- KONTEN — di-inject oleh child view --}}
    @yield('rw_content')

</div>
@endsection