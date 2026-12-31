<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Penjualan SmartUMKM</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; margin: 24px; }
        h2 { margin-bottom: 4px; }
        p { margin-top: 0; color: #444; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6; }
        .text-right { text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <button class="no-print" onclick="window.print()" style="margin-bottom: 12px; padding: 6px 12px;">Cetak / Simpan PDF</button>
    <h2>Laporan Penjualan — {{ auth()->user()->nama_usaha ?? 'SmartUMKM' }}</h2>
    <p>Periode: {{ $dari }} s/d {{ $sampai }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Rincian Produk</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
                <tr>
                    <td>#{{ $sale->id }}</td>
                    <td>{{ $sale->tanggal }}</td>
                    <td>
                        @foreach($sale->items as $item)
                            <div>{{ $item->product->nama ?? 'Produk' }} ({{ $item->jumlah }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }})</div>
                        @endforeach
                    </td>
                    <td class="text-right">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">Total Omzet</th>
                <th class="text-right">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>