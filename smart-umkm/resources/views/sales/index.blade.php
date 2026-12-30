<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartUMKM - Transaksi Penjualan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Navigasi -->
        <nav class="bg-white p-4 rounded-lg shadow flex flex-wrap items-center justify-between gap-3">
            <a href="{{ url('/') }}" class="font-bold text-lg text-gray-800">SmartUMKM</a>
            <div class="flex flex-wrap gap-2 text-sm">
                <a href="{{ url('/dashboard') }}" class="px-3 py-1.5 rounded bg-gray-100 hover:bg-gray-200 text-gray-700">Dashboard</a>
                <a href="{{ url('/products') }}" class="px-3 py-1.5 rounded bg-gray-100 hover:bg-gray-200 text-gray-700">Produk</a>
                <a href="{{ url('/sales') }}" class="px-3 py-1.5 rounded bg-blue-600 text-white font-medium">Transaksi</a>
                <a href="{{ url('/reports') }}" class="px-3 py-1.5 rounded bg-gray-100 hover:bg-gray-200 text-gray-700">Laporan</a>
            </div>
        </nav>

        <!-- Notifikasi -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 p-4 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-300 text-red-800 p-4 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-800 p-4 rounded-lg text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Catat Penjualan -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h1 class="text-2xl font-bold text-gray-800 mb-4">Catat Transaksi Penjualan</h1>
            <form action="{{ url('/sales') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Produk</label>
                    <select name="product_id" required class="w-full border rounded p-2 text-sm">
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">
                                {{ $product->nama }} (Stok: {{ $product->stok }} {{ $product->satuan }} - Rp {{ number_format($product->harga, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Terjual</label>
                    <input type="number" name="jumlah" min="1" required placeholder="Contoh: 2" class="w-full border rounded p-2 text-sm">
                </div>
                <div>
                    <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded text-sm font-medium hover:bg-blue-700">
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>

        <!-- Riwayat Transaksi -->
        <div class="bg-white p-6 rounded-lg shadow overflow-x-auto">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Riwayat Transaksi Terbaru</h2>
            <table class="w-full border-collapse border border-gray-300 text-sm">
                <thead>
                    <tr class="bg-gray-200 text-left">
                        <th class="border border-gray-300 p-2">ID</th>
                        <th class="border border-gray-300 p-2">Tanggal</th>
                        <th class="border border-gray-300 p-2">Rincian Produk</th>
                        <th class="border border-gray-300 p-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                        @php
                            $items = $saleItemsBySale[$sale->id] ?? collect();
                            $tgl = $sale->tanggal ?? ($sale->created_at ? $sale->created_at->format('Y-m-d') : '-');
                            $nominal = $sale->total ?? ($sale->total_harga ?? 0);
                        @endphp
                        <tr>
                            <td class="border border-gray-300 p-2">#{{ $sale->id }}</td>
                            <td class="border border-gray-300 p-2">{{ $tgl }}</td>
                            <td class="border border-gray-300 p-2">
                                @forelse($items as $item)
                                    <div>{{ $item['nama_produk'] }} ({{ $item['jumlah'] }} x Rp {{ number_format($item['harga_satuan'], 0, ',', '.') }})</div>
                                @empty
                                    <span class="text-gray-400">-</span>
                                @endforelse
                            </td>
                            <td class="border border-gray-300 p-2 text-right font-semibold">
                                Rp {{ number_format($nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center p-4 text-gray-500">Belum ada transaksi penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>