@extends('header')

@section('title', 'Rekap')

@push('styles')
    <style>
        .rekap-frame-wrap {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid var(--warna-garis);
            background: var(--warna-latar);
        }
        .rekap-frame {
            display: block;
            width: 100%;
            height: 75vh;
            min-height: 520px;
            border: 0;
        }
        @media (max-width: 767.98px) {
            .rekap-frame {
                height: 60vh;
                min-height: 380px;
            }
        }
        @media print {
            nav,
            footer,
            .band,
            .d-print-none {
                display: none !important;
            }
            body {
                background: #fff !important;
            }
        }
    </style>
@endpush

@section('hero')
    <p class="band-sapa">Laporan Kependudukan</p>
    <h1 class="band-judul">Rekap Pengajuan per RW</h1>
    <p class="band-sub">Periode {{ $periode }} — Pratinjau dan unduh laporan rekapitulasi dalam format PDF.</p>
@endsection

@section('content')

    {{-- Info Strip & Aksi Utama --}}
    <div class="info-strip d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4 d-print-none">
        <div class="d-flex align-items-start gap-3">
            <i class="bi bi-file-earmark-bar-graph-fill text-primary fs-5 mt-1"></i>
            <div>
                <div class="fw-bold text-body-emphasis d-flex flex-wrap align-items-center gap-2">
                    <span>Laporan Rekapitulasi</span>
                    <span class="lencana lencana-netral">{{ $periode }}</span>
                </div>
                <div class="small text-secondary">
                    Periksa pratinjau dokumen di bawah ini sebelum mencetak atau mengunduh versi PDF.
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
            <a href="{{ route('rekap_pdf') }}"
               target="_blank"
               rel="noopener"
               class="btn btn-outline-primary btn-sm flex-grow-1 flex-md-grow-0">
                <i class="bi bi-box-arrow-up-right"></i> Buka PDF
            </a>
            <a href="{{ route('rekap_pdf', ['unduh' => 1]) }}"
               class="btn btn-primary btn-sm flex-grow-1 flex-md-grow-0">
                <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
            </a>
        </div>
    </div>

    {{-- Kartu Pratinjau PDF --}}
    <section class="kartu">
        <div class="kartu-isi">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 d-print-none">
                <h2 class="kartu-judul mb-0">
                    <i class="bi bi-eye"></i> Pratinjau Dokumen
                </h2>
                <span class="small text-secondary d-md-none">
                    Jika pratinjau tidak tampil di HP, tekan <strong>Buka PDF</strong> atau <strong>Unduh PDF</strong>.
                </span>
            </div>

            <div class="rekap-frame-wrap">
                <iframe src="{{ route('rekap_pdf') }}"
                        title="Pratinjau Rekap {{ $periode }}"
                        class="rekap-frame"></iframe>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    @if (request('cetak'))
        <script>
            window.print();
        </script>
    @endif
@endpush