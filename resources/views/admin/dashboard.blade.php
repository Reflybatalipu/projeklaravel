@extends('header')

@section('title', 'Dashboard Admin')

@section('hero')
    <p class="band-sapa">Selamat datang</p>
    <h1 class="band-judul">{{ auth()->user()->nama ?? 'Admin' }}</h1>
    <p class="band-sub">Kelola akun, pantau peristiwa kependudukan, dan lihat rekap pengajuan per RW.</p>
@endsection

@section('content')

    {{-- Header Ringkas & Tanggal --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 mb-1">Ringkasan sistem</h2>
            <p class="mb-0 text-secondary">Gambaran umum data kependudukan dan aktivitas validasi RW.</p>
        </div>
        <span class="lencana lencana-netral">
            <i class="bi bi-calendar3"></i>
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </span>
    </div>

    {{-- Kartu Statistik --}}
    <div class="row g-3 g-lg-4 mb-4">
        @foreach ($statistik as $label => $nilai)
            <div class="col-6 col-xl-3">
                <section class="kartu h-100">
                    <div class="kartu-isi">
                        <div class="data-label mb-2">{{ $label }}</div>
                        <div class="angka-besar">
                            {{ number_format($nilai, 0, ',', '.') }}
                        </div>
                    </div>
                </section>
            </div>
        @endforeach
    </div>

    {{-- Aksi Kelola Akun --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <section class="kartu h-100">
                <div class="kartu-isi d-flex flex-column h-100">
                    <h2 class="kartu-judul"><i class="bi bi-person-badge"></i> Kelola akun RW</h2>
                    <p class="text-secondary mb-4">Tambah, ubah, atau hapus akun ketua RW di wilayah kelurahan.</p>
                    <div class="mt-auto">
                        <a href="{{ route('user_rw') }}" class="btn btn-primary">
                            <i class="bi bi-gear"></i> Kelola akun RW
                        </a>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-md-6">
            <section class="kartu h-100">
                <div class="kartu-isi d-flex flex-column h-100">
                    <h2 class="kartu-judul"><i class="bi bi-people"></i> Kelola akun penduduk</h2>
                    <p class="text-secondary mb-4">Pantau status akun dan reset password akun kartu keluarga penduduk.</p>
                    <div class="mt-auto">
                        <a href="{{ route('akun_warga') }}" class="btn btn-primary">
                            <i class="bi bi-key"></i> Kelola akun penduduk
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>

    {{-- Rekap Peristiwa per RW --}}
    <section class="kartu mb-4">
        <div class="kartu-isi">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <h2 class="kartu-judul mb-0">
                    <i class="bi bi-bar-chart-line"></i>
                    Rekap pengajuan per RW ({{ now()->locale('id')->translatedFormat('F') }})
                </h2>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('rekap') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-table"></i> Lihat rekap
                    </a>
                    <a href="{{ route('rekap_pdf', ['unduh' => 1]) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
                    </a>
                </div>
            </div>

            @php
                $maks = max(1, (int) $rekap->max('total'));
            @endphp

            <div class="vstack gap-3">
                @forelse ($rekap as $r)
                    @php
                        $persen = ($r['total'] / $maks) * 100;
                    @endphp
                    <div class="d-flex align-items-center gap-3">
                        <span class="fw-semibold text-secondary text-nowrap" style="min-width: 4.5rem;">
                            {{ $r['nama'] }}
                        </span>
                        <div class="batang flex-grow-1" style="background: var(--warna-chip);"
                             role="progressbar"
                             aria-valuenow="{{ $r['total'] }}"
                             aria-valuemin="0"
                             aria-valuemax="{{ $maks }}">
                            <span style="width: {{ $persen }}%;"></span>
                        </div>
                        <span class="fw-bold data-angka text-end text-nowrap" style="min-width: 3rem;">
                            {{ number_format($r['total'], 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <p class="text-secondary mb-0">Belum ada data rekap bulan ini.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Pantau Peristiwa --}}
    <section class="kartu mb-4">
        <div class="kartu-isi">
            <h2 class="kartu-judul mb-3"><i class="bi bi-activity"></i> Pantau peristiwa</h2>

            <form method="GET" class="filter-ringkas row g-2 align-items-end mb-4">
                <div class="col-6 col-md-4 col-lg-2">
                    <label for="filter_rw" class="form-label">RW</label>
                    <select name="rw" id="filter_rw" class="form-select">
                        <option value="">Semua RW</option>
                        @foreach ($rw as $rw)
                            <option value="{{ $rw->id }}" @selected(request('rw') == $rw->id)>
                                RW ({{ $rw->nomor_rw }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <label for="filter_jenis" class="form-label">Jenis</label>
                    <select name="jenis" id="filter_jenis" class="form-select">
                        <option value="">Semua jenis</option>
                        @foreach ($labelJenis as $key => $label)
                            <option value="{{ $key }}" @selected(request('jenis') === $key)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <label for="filter_status" class="form-label">Status</label>
                    <select name="status" id="filter_status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach (['menunggu', 'disetujui', 'ditolak'] as $s)
                            <option value="{{ $s }}" @selected(request('status') === $s)>
                                {{ ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-8 col-lg-4">
                    <label class="form-label">Rentang tanggal</label>
                    <div class="d-flex align-items-center gap-2">
                        <input type="date" name="dari" value="{{ request('dari') }}" class="form-control" aria-label="Tanggal mulai">
                        <span class="text-secondary small fw-semibold">s/d</span>
                        <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" aria-label="Tanggal akhir">
                    </div>
                </div>

                <div class="col-12 col-md-4 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    @if (request()->hasAny(['rw', 'jenis', 'status', 'dari', 'sampai']))
                        <a href="{{ url()->current() }}" class="btn btn-outline-primary" title="Reset filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>

            <div class="tabel-bungkus">
                <table class="table tabel-kel tabel-kartu align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Nama</th>
                            <th>RW</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peristiwa as $p)
                            @php
                                $nama = in_array($p->jenis, ['tambah_anggota', 'lahir', 'masuk'])
                                    ? ($p->data['nama_lengkap'] ?? '-')
                                    : ($p->penduduk->nama_lengkap ?? '-');

                                [$status, $kelasLencana, $ikonStatus] = !$p->diproses_at
                                    ? ['Menunggu', 'lencana-peringatan', 'bi-clock-fill']
                                    : ($p->status === \App\Models\Pengajuan::STATUS_SELESAI
                                        ? ['Disetujui', 'lencana-sukses', 'bi-check-circle-fill']
                                        : ['Ditolak', 'lencana-bahaya', 'bi-x-circle-fill']);

                                $namaRw = $p->kartuKeluarga?->rw?->nama_ketua;
                            @endphp
                            <tr>
                                <td data-label="Tanggal" class="data-angka text-nowrap">{{ $p->created_at->format('d-m-Y') }}</td>
                                <td data-label="Jenis">{{ $labelJenis[$p->jenis] ?? ucfirst($p->jenis) }}</td>
                                <td data-label="Nama">
                                    <span class="nama-lipat fw-semibold"
                                        role="button"
                                        tabindex="0"
                                        title="Klik untuk tampilkan/sembunyikan nama lengkap"
                                        onclick="this.classList.toggle('terbuka')">
                                        {{ $nama }}
                                    </span>
                                </td>
                                <td data-label="RW" class="text-nowrap">{{ $namaRw ? 'RW ' . $namaRw : '-' }}</td>
                                <td data-label="Status">
                                    <span class="lencana {{ $kelasLencana }}">
                                        <i class="bi {{ $ikonStatus }}"></i> {{ $status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">Tidak ada data peristiwa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($peristiwa->hasPages())
                <div class="mt-4">
                    {{ $peristiwa->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>

    {{-- Riwayat Validasi --}}
    <section class="kartu">
        <div class="kartu-isi">
            <h2 class="kartu-judul mb-3"><i class="bi bi-clock-history"></i> Riwayat validasi (20 terakhir)</h2>

            <div class="tabel-bungkus">
                <table class="table tabel-kel align-middle">
                    <thead class="text-center">
                        <tr>
                            <th>Jenis</th>
                            <th>Nama</th>
                            <th>No. KK</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $r)
                            @php
                                $lencanaJenis = match ($r['warna'] ?? '') {
                                    'bg-success' => 'lencana-sukses',
                                    'bg-warning text-dark', 'bg-warning' => 'lencana-peringatan',
                                    'bg-danger' => 'lencana-bahaya',
                                    'bg-secondary' => 'lencana-abu',
                                    default => 'lencana-netral',
                                };
                            @endphp
                            <tr>
                                <td class="text-center">
                                    <span class="lencana {{ $lencanaJenis }}">{{ $r['jenis'] }}</span>
                                </td>
                                <td>
                                    <span class="nama-lipat fw-semibold"
                                        role="button"
                                        tabindex="0"
                                        title="Klik untuk tampilkan/sembunyikan nama lengkap"
                                        onclick="this.classList.toggle('terbuka')">
                                        {{ $r['nama'] }}
                                    </span>
                                </td>
                                <td class="data-angka text-nowrap">{{ $r['no_kk'] }}</td>
                                <td class="text-end text-nowrap">
                                    <button type="button"
                                            class="btn btn-outline-primary btn-sm btn-detail-riwayat"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalDetailRiwayat"
                                            data-nama="{{ $r['nama'] }}"
                                            data-jenis="{{ $r['jenis'] }}"
                                            data-lencana="{{ $lencanaJenis }}"
                                            data-nokk="{{ $r['no_kk'] }}"
                                            data-diproses="{{ $r['diproses'] }}"
                                            data-disetujui="{{ $r['disetujui'] ? '1' : '0' }}"
                                            data-catatan="{{ $r['catatan'] ?: '-' }}">
                                        <i class="bi bi-eye"></i> Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-4">Belum ada riwayat validasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Modal Detail Riwayat (1 modal untuk semua baris) --}}
    <div class="modal fade" id="modalDetailRiwayat" tabindex="-1" aria-labelledby="modalDetailRiwayatLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold mb-0" id="modalDetailRiwayatLabel">
                        <i class="bi bi-info-circle text-primary me-1"></i> Detail Riwayat Validasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-4 py-3">
                    <dl class="mb-0">
                        <div class="baris-data">
                            <dt>Nama lengkap</dt>
                            <dd id="detailNama"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Jenis pengajuan</dt>
                            <dd><span id="detailJenis" class="lencana"></span></dd>
                        </div>
                        <div class="baris-data">
                            <dt>No. KK</dt>
                            <dd id="detailNoKk" class="data-angka"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Waktu diproses</dt>
                            <dd id="detailDiproses" class="data-angka"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Status</dt>
                            <dd id="detailStatus"></dd>
                        </div>
                        <div class="baris-data">
                            <dt>Catatan RW</dt>
                            <dd id="detailCatatan" class="text-secondary"></dd>
                        </div>
                    </dl>
                </div>
                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
    document.getElementById('modalDetailRiwayat')?.addEventListener('show.bs.modal', function (event) {
        const tombol = event.relatedTarget;
        if (!tombol) return;

        document.getElementById('detailNama').textContent = tombol.dataset.nama;
        document.getElementById('detailNoKk').textContent = tombol.dataset.nokk;
        document.getElementById('detailDiproses').textContent = tombol.dataset.diproses;
        document.getElementById('detailCatatan').textContent = tombol.dataset.catatan;

        const elJenis = document.getElementById('detailJenis');
        elJenis.textContent = tombol.dataset.jenis;
        elJenis.className = 'lencana ' + tombol.dataset.lencana;

        const disetujui = tombol.dataset.disetujui === '1';
        document.getElementById('detailStatus').innerHTML = disetujui
            ? '<span class="lencana lencana-sukses"><i class="bi bi-check-circle-fill"></i> Disetujui</span>'
            : '<span class="lencana lencana-bahaya"><i class="bi bi-x-circle-fill"></i> Ditolak</span>';
    });
    </script>
    @endpush

@endsection