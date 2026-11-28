<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembayaran Retribusi Lingkungan</title>
    <style>
        @page {
            margin: 20mm 15mm 20mm 15mm;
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
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
            color: #1e3a8a;
        }
        .header h2 {
            font-size: 13px;
            margin: 3px 0 0 0;
            color: #4b5563;
        }
        .header p {
            font-size: 10px;
            color: #6b7280;
            margin: 4px 0 0 0;
        }
        .report-info {
            margin-bottom: 15px;
            font-size: 11px;
        }
        .report-info table {
            width: 100%;
        }
        .summary-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 10px 15px;
            margin-bottom: 20px;
            border-radius: 6px;
        }
        .summary-box table {
            width: 100%;
        }
        .summary-box td {
            font-size: 11px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .data-table th, .data-table td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            font-size: 10px;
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
            margin-top: 30px;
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
            margin-top: 60px;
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
        <h2>LAPORAN PEMBAYARAN IURAN & RETRIBUSI LINGKUNGAN</h2>
        <p>Periode Bulan: <strong>{{ $namaBulan }} {{ $tahun }}</strong> &bull; Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }} WIB</p>
    </div>

    <!-- Kotak Ringkasan Keuangan -->
    <div class="summary-box">
        <table>
            <tr>
                <td><strong>Total Tagihan Diterbitkan:</strong> Rp{{ number_format($totalNominal, 0, ',', '.') }}</td>
                <td><strong>Total Telah Lunas (Pemasukan):</strong> <span style="color: #15803d; font-weight: bold;">Rp{{ number_format($totalLunas, 0, ',', '.') }}</span></td>
                <td><strong>Tunggakan / Belum Lunas:</strong> <span style="color: #b91c1c; font-weight: bold;">Rp{{ number_format($totalBelumLunas, 0, ',', '.') }}</span></td>
            </tr>
        </table>
    </div>

    <!-- Tabel Rincian Data Tagihan Warga -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;" class="text-center">No</th>
                <th style="width: 24%;">Nama Kepala Keluarga</th>
                <th style="width: 14%;">Blok Rumah</th>
                <th style="width: 18%;">Rincian Hitungan</th>
                <th style="width: 14%;" class="text-right">Total Tagihan</th>
                <th style="width: 13%;" class="text-center">Status</th>
                <th style="width: 13%;">Metode Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tagihans as $index => $tagihan)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $tagihan->user->name }}</strong><br>
                        <span style="color: #64748b; font-size: 9px;">WA: {{ $tagihan->user->no_hp }}</span>
                    </td>
                    <td>{{ $tagihan->user->blok_rumah }}</td>
                    <td style="font-size: 9px;">
                        Lebar: {{ $tagihan->lebar_rumah }}m | Anggota: {{ $tagihan->jumlah_anggota_keluarga }} org<br>
                        Dasar: Rp{{ number_format($tagihan->biaya_dasar, 0, ',', '.') }}
                    </td>
                    <td class="text-right">
                        <strong>Rp{{ number_format($tagihan->total_tagihan, 0, ',', '.') }}</strong>
                    </td>
                    <td class="text-center">
                        @if($tagihan->status === 'lunas')
                            <span class="badge-lunas">LUNAS</span>
                        @elseif($tagihan->status === 'menunggu_verifikasi')
                            <span style="color: #b45309; font-weight: bold;">VERIFIKASI</span>
                        @else
                            <span class="badge-belum">BELUM LUNAS</span>
                        @endif
                    </td>
                    <td>
                        @if($tagihan->metode_bayar === 'tunai_admin')
                            Tunai (Bendahara)
                        @elseif($tagihan->metode_bayar === 'qris')
                            QRIS (Transfer)
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px; color: #94a3b8;">
                        Tidak ada data tagihan pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f8fafc; font-weight: bold;">
                <td colspan="4" class="text-right">TOTAL PEMASUKAN LUNAS:</td>
                <td class="text-right" style="color: #15803d; font-size: 11px;">
                    Rp{{ number_format($totalLunas, 0, ',', '.') }}
                </td>
                <td colspan="2"></td>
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
                    <strong>Bendahara RT/RW</strong>
                    <div class="signature-line"></div>
                    <p style="margin: 4px 0 0 0;">( {{ auth()->user()->name ?? 'Pengurus' }} )</p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
