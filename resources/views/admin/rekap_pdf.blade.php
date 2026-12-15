<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 2cm 2cm 2cm 2cm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.4;
            color: #000000;
            margin: 0;
            padding: 0;
        }
        .kop {
            text-align: center;
            border-bottom: 3px double #000000;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }
        .kop h2 {
            margin: 0;
            font-size: 16pt;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .kop p {
            margin: 2px 0 0;
            font-size: 12pt;
        }
        .judul-laporan {
            text-align: center;
            margin-bottom: 18px;
        }
        .judul-laporan h3 {
            margin: 0;
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
        }
        .judul-laporan .periode {
            margin-top: 4px;
            font-size: 11pt;
        }
        h4 {
            margin: 18px 0 8px;
            font-size: 12pt;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 11pt;
        }
        th, td {
            border: 1px solid #000000;
            padding: 6px 8px;
            vertical-align: middle;
        }
        th {
            background-color: #f0f0f0;
            color: #000000;
            font-weight: bold;
            text-align: center;
        }
        .tengah {
            text-align: center;
        }
        tfoot td {
            background-color: #f9f9f9;
            font-weight: bold;
        }
        .kecil {
            width: 50%;
        }
        .catatan {
            margin-top: 16px;
            padding: 8px 10px;
            border: 1px solid #000000;
            font-size: 11pt;
        }
        .cetak {
            margin-top: 24px;
            text-align: right;
            font-size: 10pt;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="kop">
        <h2>SISTEM KEPENDUDUKAN</h2>
        <p>Kelurahan Tomulabutao Selatan</p>
    </div>

    <div class="judul-laporan">
        <h3>REKAP PENGAJUAN PER RW</h3>
        <div class="periode">Periode: {{ $periode }}</div>
    </div>

    <h4>A. Per Jenis Pengajuan</h4>
    <table>
        <thead>
            <tr>
                <th style="width: 35px;">No</th>
                <th>RW</th>
                @foreach ($detail['jenis'] as $kode => $nama)
                    <th>{{ $nama }}</th>
                @endforeach
                <th style="width: 65px;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($detail['baris'] as $b)
                <tr>
                    <td class="tengah">{{ $loop->iteration }}</td>
                    <td>{{ $b['nama'] }}</td>
                    @foreach ($detail['jenis'] as $kode => $nama)
                        <td class="tengah">{{ $b['per_jenis'][$kode] }}</td>
                    @endforeach
                    <td class="tengah"><strong>{{ $b['total'] }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $detail['jenis']->count() + 3 }}" class="tengah">Belum ada data RW.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($detail['baris']->count())
            <tfoot>
                <tr>
                    <td colspan="2" class="tengah">Total Keseluruhan</td>
                    @foreach ($detail['jenis'] as $kode => $nama)
                        <td class="tengah">{{ $detail['baris']->sum(fn ($b) => $b['per_jenis'][$kode]) }}</td>
                    @endforeach
                    <td class="tengah">{{ $detail['baris']->sum('total') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <h4>B. Per Status Pengajuan</h4>
    <table class="kecil">
        <thead>
            <tr>
                <th>Status</th>
                <th style="width: 100px;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($detail['status'] as $kode => $nama)
                <tr>
                    <td>{{ $nama }}</td>
                    <td class="tengah">{{ $detail['per_status'][$kode] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="tengah">Belum ada pengajuan bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="catatan">
        <strong>Keterangan:</strong> {{ $keterangan }}
    </div>

    <div class="cetak">
        Dicetak pada: {{ $dicetak }}
    </div>
</body>
</html>