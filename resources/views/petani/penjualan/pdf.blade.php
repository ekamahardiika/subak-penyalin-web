<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan Pribadi - {{ $namaPetani }}</title>
    <style>
        @page {
            margin: 24px 28px 34px 28px;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 10.5px;
            color: #1f2937;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }

        /* Kop Dokumen Resmi */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2.5px solid #065f46;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .kop-logo-cell {
            width: 76px;
            vertical-align: middle;
            padding: 0 12px 10px 0;
        }
        .kop-logo {
            max-width: 68px;
            max-height: 58px;
            width: auto;
            height: auto;
            display: block;
        }
        .kop-text-cell {
            vertical-align: middle;
            padding-bottom: 10px;
        }
        .kop-instansi {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #059669;
            margin: 0 0 2px 0;
        }
        .kop-judul {
            font-size: 15.5px;
            font-weight: bold;
            color: #064e3b;
            margin: 0 0 3px 0;
            text-transform: uppercase;
        }
        .kop-sub {
            font-size: 9px;
            color: #6b7280;
            margin: 0;
        }

        /* Info Petani & Periode */
        .meta-box {
            width: 100%;
            border-collapse: collapse;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            margin-bottom: 14px;
        }
        .meta-box td {
            padding: 7px 10px;
            font-size: 9.5px;
            color: #334155;
            border: none;
        }
        .meta-label {
            font-weight: bold;
            color: #065f46;
        }

        /* Ringkasan */
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 14px -8px;
        }
        .summary-card-sky {
            background-color: #f0f9ff;
            border: 1px solid #bae6fd;
            padding: 8px 12px;
            width: 50%;
        }
        .summary-card-emerald {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            padding: 8px 12px;
            width: 50%;
        }
        .summary-title {
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #4b5563;
            margin: 0 0 3px 0;
            font-weight: bold;
        }
        .summary-value-sky {
            font-size: 13px;
            font-weight: bold;
            color: #0369a1;
            margin: 0;
        }
        .summary-value-emerald {
            font-size: 13px;
            font-weight: bold;
            color: #065f46;
            margin: 0;
        }

        /* Tabel Data */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        .data-table th {
            background-color: #065f46;
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 7px 8px;
            border: 1px solid #065f46;
            text-align: left;
        }
        .data-table th.text-right,
        .data-table td.text-right {
            text-align: right;
        }
        .data-table th.text-center,
        .data-table td.text-center {
            text-align: center;
        }
        .data-table td {
            padding: 6.5px 8px;
            font-size: 9.5px;
            border: 1px solid #d1d5db;
            color: #1f2937;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .empty-cell {
            text-align: center !important;
            padding: 18px !important;
            color: #6b7280 !important;
            font-style: italic;
        }
        .total-row td {
            background-color: #ecfdf5 !important;
            color: #064e3b !important;
            font-weight: bold;
            font-size: 10px;
            border-top: 1.5px solid #059669;
        }

        /* Tanda Tangan */
        .ttd-wrap {
            width: 100%;
            margin-top: 24px;
            page-break-inside: avoid;
        }
        .ttd-box {
            width: 220px;
            margin-left: auto;
            text-align: center;
            font-size: 9.5px;
            color: #374151;
        }
        .ttd-space {
            height: 60px;
        }
        .ttd-name {
            padding-top: 2px;
            font-weight: bold;
            color: #111827;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: -18px;
            left: 0;
            right: 0;
            font-size: 8.5px;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
            padding-top: 5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <table class="kop-table">
        <tr>
            <td class="kop-logo-cell">
                <img src="{{ public_path('logo/Logosubak.png') }}" alt="Logo Subak Penyalin" class="kop-logo">
            </td>
            <td class="kop-text-cell">
                <p class="kop-instansi">Subak Penyalin</p>
                <h1 class="kop-judul">Laporan Penjualan Pribadi</h1>
                <p class="kop-sub">Petani: <strong>{{ $namaPetani }}</strong> &bull; Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WITA</p>
            </td>
        </tr>
    </table>

    <table class="meta-box">
        <tr>
            <td>
                <span class="meta-label">Nama Petani:</span> {{ $namaPetani }}
            </td>
            <td class="text-right">
                <span class="meta-label">Periode:</span>
                {{ \Illuminate\Support\Carbon::parse($startDate)->translatedFormat('d M Y') }}
                s/d
                {{ \Illuminate\Support\Carbon::parse($endDate)->translatedFormat('d M Y') }}
            </td>
        </tr>
    </table>

    <table class="summary-table">
        <tr>
            <td class="summary-card-sky">
                <p class="summary-title">Total Volume Terjual</p>
                <p class="summary-value-sky">{{ number_format($totalKg, 2, ',', '.') }} KG</p>
            </td>
            <td class="summary-card-emerald">
                <p class="summary-title">Total Pendapatan Bersih</p>
                <p class="summary-value-emerald">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 34px;">No</th>
                <th style="width: 105px;">No. Order</th>
                <th>Produk / Komoditas</th>
                <th class="text-right" style="width: 75px;">KG Terjual</th>
                <th class="text-right" style="width: 95px;">Harga Satuan (Rp)</th>
                <th class="text-right" style="width: 110px;">Pendapatan (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penjualan as $index => $alloc)
                @php
                    $subtotal = $alloc->jumlah_kg * ($alloc->orderItem->harga_satuan ?? 0);
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $alloc->orderItem->order->no_order ?? '-' }}</strong></td>
                    <td>{{ $alloc->petaniStock->product->nama_produk ?? '-' }}</td>
                    <td class="text-right">{{ number_format($alloc->jumlah_kg, 2, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($alloc->orderItem->harga_satuan ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right"><strong>{{ number_format($subtotal, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-cell">Tidak ada data penjualan untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($penjualan->count() > 0)
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" class="text-right">Total Keseluruhan</td>
                    <td class="text-right">{{ number_format($totalKg, 2, ',', '.') }} KG</td>
                    <td></td>
                    <td class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="ttd-wrap">
        <div class="ttd-box">
            <div>Disahkan pada {{ now()->translatedFormat('d F Y') }}</div>
            <div class="ttd-space"></div>
            <div class="ttd-name">{{ $namaPetani }}</div>
        </div>
    </div>

    <div class="footer">
        Dokumen ini dihasilkan secara otomatis oleh Sistem Subak Penyalin.
    </div>
</body>
</html>