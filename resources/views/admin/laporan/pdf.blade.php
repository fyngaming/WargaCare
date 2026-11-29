<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Tagihan Air Bersih</title>
    <style>
        @page {
            margin: 15mm 12mm 15mm 12mm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #333333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 {
            font-size: 15px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            color: #1e3a8a;
        }
        .header h2 {
            font-size: 12px;
            margin: 3px 0 0 0;
            color: #4b5563;
        }
        .header p {
            font-size: 10px;
            color: #6b7280;
            margin: 4px 0 0 0;
        }
        .summary-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 8px 12px;
            margin-bottom: 16px;
            border-radius: 6px;
        }
        .summary-box table {
            width: 100%;
        }
        .summary-box td {
            font-size: 10px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th, .data-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 7px;
            font-size: 9.5px;
        }
        .data-table th {
            background-color: #f1f5f9;
            font-weight: bold;
            color: #1e293b;
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .badge-lunas {
            color: #15803d;
            font-weight: bold;
        }
        .badge-belum {
            color: #b91c1c;
            font-weight: bold;
        }
        .signature-section {
            margin-top: 25px;
            width: 100%;
        }
        .signature-section table {
            width: 100%;
        }
        .signature-box {
            text-align: center;
            width: 45%;
        }
        .signature-line {
            margin-top: 55px;
            border-bottom: 1px solid #333333;
            width: 70%;
            display: inline-block;
        }
    </style>
</head>
<body>

    <!-- KOP Laporan Resmi -->
    <div class="header">
        <h1>PENGURUS {{ strtoupper($pengaturan->nama_lingkungan) }}</h1>
        <h2>LAPORAN PEMAKAIAN & PEMBAYARAN TAGIHAN AIR</h2>
        <p>Periode Bulan: <strong>{{ $namaBulan }} {{ $tahun }}</strong> &bull; Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }} WIB</p>
    </div>

    <!-- Kotak Ringkasan Keuangan & Pemakaian -->
    <div class="summary-box">
        <table>
            <tr>
                <td><strong>Total Pemakaian Air:</strong> {{ number_format($totalPemakaianM3 ?? $tagihans->sum('jumlah_pemakaian'), 1, ',', '.') }} m³</td>
                <td><strong>Total Tagihan:</strong> Rp{{ number_format($totalNominal, 0, ',', '.') }}</td>
                <td><strong>Pemasukan Lunas:</strong> <span style="color: #15803d; font-weight: bold;">Rp{{ number_format($totalLunas, 0, ',', '.') }}</span></td>
                <td><strong>Belum Lunas:</strong> <span style="color: #b91c1c; font-weight: bold;">Rp{{ number_format($totalBelumLunas, 0, ',', '.') }}</span></td>
            </tr>
        </table>
    </div>

    <!-- Tabel Rincian Data Tagihan Air Warga -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;" class="text-center">No</th>
                <th style="width: 22%;">Warga / Blok Rumah</th>
                <th style="width: 12%;" class="text-center">Meter Lalu</th>
                <th style="width: 12%;" class="text-center">Meter Ini</th>
                <th style="width: 11%;" class="text-center">Pemakaian</th>
                <th style="width: 11%;" class="text-right">Tarif/m³</th>
                <th style="width: 13%;" class="text-right">Total Tagihan</th>
                <th style="width: 15%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tagihans as $index => $tagihan)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $tagihan->user->name }}</strong><br>
                        <span style="color: #64748b; font-size: 8.5px;">{{ $tagihan->user->blok_rumah ?? '-' }} &bull; {{ $tagihan->user->no_hp }}</span>
                    </td>
                    <td class="text-center">{{ number_format($tagihan->meter_awal, 1, ',', '.') }} m³</td>
                    <td class="text-center"><strong>{{ number_format($tagihan->meter_akhir, 1, ',', '.') }} m³</strong></td>
                    <td class="text-center" style="font-weight: bold; color: #0369a1;">
                        {{ number_format($tagihan->jumlah_pemakaian, 1, ',', '.') }} m³
                    </td>
                    <td class="text-right">
                        Rp{{ number_format($tagihan->tarif_per_m3, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        <strong>Rp{{ number_format($tagihan->total_tagihan, 0, ',', '.') }}</strong>
                    </td>
                    <td class="text-center">
                        @if($tagihan->status === 'lunas')
                            <span class="badge-lunas">LUNAS ({{ $tagihan->metode_bayar === 'tunai_admin' ? 'Tunai' : 'QRIS' }})</span>
                        @elseif($tagihan->status === 'menunggu_verifikasi')
                            <span style="color: #b45309; font-weight: bold;">VERIFIKASI QRIS</span>
                        @else
                            <span class="badge-belum">BELUM LUNAS</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px; color: #94a3b8;">
                        Tidak ada data tagihan air pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f8fafc; font-weight: bold;">
                <td colspan="4" class="text-right">TOTAL PEMAKAIAN AIR:</td>
                <td class="text-center" style="color: #0369a1;">
                    {{ number_format($tagihans->sum('jumlah_pemakaian'), 1, ',', '.') }} m³
                </td>
                <td class="text-right">TOTAL LUNAS:</td>
                <td class="text-right" style="color: #15803d; font-size: 10.5px;">
                    Rp{{ number_format($totalLunas, 0, ',', '.') }}
                </td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <!-- Tanda Tangan -->
    <div class="signature-section">
        <table>
            <tr>
                <td class="signature-box">
                    Mengetahui,<br>
                    <strong>Ketua RT/RW</strong>
                    <div class="signature-line"></div>
                    <p style="margin: 4px 0 0 0;">( .................................................. )</p>
                </td>
                <td style="width: 10%;"></td>
                <td class="signature-box">
                    Dibuat Oleh,<br>
                    <strong>Pengelola / Bendahara RT</strong>
                    <div class="signature-line"></div>
                    <p style="margin: 4px 0 0 0;">( {{ auth()->user()->name ?? 'Pengurus' }} )</p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
