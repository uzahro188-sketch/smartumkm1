<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartUMKM - Laporan Penjualan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Navigasi -->
        <nav class="bg-white p-4 rounded-lg shadow flex flex-wrap items-center justify-between gap-3">
            <span class="font-bold text-lg text-gray-800">SmartUMKM</span>
            <div class="flex flex-wrap gap-2 text-sm">
                <a href="{{ url('/dashboard') }}" class="px-3 py-1.5 rounded bg-gray-100 hover:bg-gray-200 text-gray-700">Dashboard</a>
                <a href="{{ url('/products') }}" class="px-3 py-1.5 rounded bg-gray-100 hover:bg-gray-200 text-gray-700">Produk</a>
                <a href="{{ url('/sales') }}" class="px-3 py-1.5 rounded bg-gray-100 hover:bg-gray-200 text-gray-700">Transaksi</a>
                <a href="{{ url('/reports') }}" class="px-3 py-1.5 rounded bg-blue-600 text-white font-medium">Laporan</a>
            </div>
        </nav>

        <!-- Filter & Tombol Ekspor -->
        <div class="bg-white p-6 rounded-lg shadow space-y-4">
            <h1 class="text-2xl font-bold text-gray-800">Laporan Penjualan UMKM</h1>

            <form action="{{ route('reports.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                    <input type="date" name="dari" value="{{ $dari }}" class="border rounded p-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                    <input type="date" name="sampai" value="{{ $sampai }}" class="border rounded p-2 text-sm">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                    Tampilkan
                </button>
                <a href="{{ route('reports.export.csv', ['dari' => $dari, 'sampai' => $sampai]) }}"
                   class="bg-emerald-600 text-white px-4 py-2 rounded text-sm hover:bg-emerald-700">
                    Unduh Excel (CSV)
                </a>
                <a href="{{ route('reports.print', ['dari' => $dari, 'sampai' => $sampai]) }}" target="_blank"
                   class="bg-gray-700 text-white px-4 py-2 rounded text-sm hover:bg-gray-800">
                    Cetak / Simpan PDF
                </a>
            </form>
        </div>

        <!-- Tabel Laporan -->
        <div class="bg-white p-6 rounded-lg shadow overflow-x-auto">
            <table class="w-full border-collapse border border-gray-300 text-sm">
                <thead>
                    <tr class="bg-gray-200 text-left">
                        <th class="border border-gray-300 p-2">ID</th>
                        <th class="border border-gray-300 p-2">Tanggal</th>
                        <th class="border border-gray-300 p-2">Rincian Item</th>
                        <th class="border border-gray-300 p-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td class="border border-gray-300 p-2">#{{ $sale->id }}</td>
                            <td class="border border-gray-300 p-2">{{ $sale->tanggal }}</td>
                            <td class="border border-gray-300 p-2">
                                @foreach($sale->items as $item)
                                    <div>{{ $item->product->nama ?? 'Produk' }} ({{ $item->jumlah }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }})</div>
                                @endforeach
                            </td>
                            <td class="border border-gray-300 p-2 text-right font-semibold">
                                Rp {{ number_format($sale->total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center p-4 text-gray-500">Tidak ada transaksi pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-gray-100 font-bold">
                        <td colspan="3" class="border border-gray-300 p-2 text-right">Total Omzet Periode Ini:</td>
                        <td class="border border-gray-300 p-2 text-right text-blue-700">
                            Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</body>
</html>