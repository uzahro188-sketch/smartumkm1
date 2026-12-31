<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartUMKM - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    @php
        $horizon = $horizon ?? 7;
        $totalOmzet = $totalOmzet ?? 0;
        $productCount = isset($products) ? $products->count() : 0;
        $lowStockProducts = $lowStockProducts ?? collect();
        $predictions = $predictions ?? collect();
    @endphp

    <div class="max-w-5xl mx-auto space-y-6">
        <!-- Navigasi Utama -->
        <nav class="bg-white p-4 rounded-lg shadow flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}" class="font-bold text-lg text-gray-800">SmartUMKM</a>
                @if(auth()->check() && auth()->user()->nama_usaha)
                    <span class="text-xs bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full font-medium">
                        {{ auth()->user()->nama_usaha }}
                    </span>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2 text-sm">
                <a href="{{ url('/dashboard') }}" class="px-3 py-1.5 rounded bg-blue-600 text-white font-medium">Dashboard</a>
                <a href="{{ url('/products') }}" class="px-3 py-1.5 rounded bg-gray-100 hover:bg-gray-200 text-gray-700">Produk</a>
                <a href="{{ url('/sales') }}" class="px-3 py-1.5 rounded bg-gray-100 hover:bg-gray-200 text-gray-700">Transaksi</a>
                <a href="{{ url('/reports') }}" class="px-3 py-1.5 rounded bg-gray-100 hover:bg-gray-200 text-gray-700">Laporan</a>

                @auth
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded bg-red-50 hover:bg-red-100 text-red-700">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </nav>

        <!-- Header & Pilihan Horizon Prediksi -->
        <div class="bg-white p-6 rounded-lg shadow flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Dashboard SmartUMKM</h1>
                <p class="text-sm text-gray-600 mt-1">
                    Selamat datang, {{ auth()->user()->name ?? 'Pengguna' }}. Ringkasan usaha, stok, dan prediksi permintaan.
                </p>
            </div>
            <div class="flex gap-2 text-sm">
                <a href="{{ url('/dashboard?horizon=7') }}"
                   class="px-3 py-2 rounded font-medium {{ $horizon == 7 ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Prediksi 7 Hari
                </a>
                <a href="{{ url('/dashboard?horizon=30') }}"
                   class="px-3 py-2 rounded font-medium {{ $horizon == 30 ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Prediksi 30 Hari
                </a>
            </div>
        </div>

        <!-- Kartu Ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-lg shadow">
                <div class="text-sm text-gray-500">Total Omzet</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">
                    Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                </div>
            </div>
            <div class="bg-white p-5 rounded-lg shadow">
                <div class="text-sm text-gray-500">Jumlah Produk Terdaftar</div>
                <div class="text-2xl font-bold text-gray-800 mt-1">
                    {{ $productCount }} Produk
                </div>
            </div>
            <div class="bg-white p-5 rounded-lg shadow">
                <div class="text-sm text-gray-500">Produk Stok Menipis (&le; 10)</div>
                <div class="text-2xl font-bold {{ $lowStockProducts->count() > 0 ? 'text-red-600' : 'text-emerald-600' }} mt-1">
                    {{ $lowStockProducts->count() }} Produk
                </div>
            </div>
        </div>

        <!-- Peringatan Stok Menipis -->
        @if($lowStockProducts->count() > 0)
            <div class="bg-amber-50 border border-amber-300 text-amber-900 p-4 rounded-lg text-sm">
                <div class="font-semibold mb-1">Peringatan Stok Menipis:</div>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($lowStockProducts as $item)
                        <li>{{ $item->nama }} — tersisa <strong>{{ $item->stok }} {{ $item->satuan }}</strong></li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tabel Prediksi Moving Average -->
        <div class="bg-white p-6 rounded-lg shadow overflow-x-auto">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                Prediksi Permintaan &amp; Rekomendasi Stok ({{ $horizon }} Hari ke Depan)
            </h2>
            <table class="w-full border-collapse border border-gray-300 text-sm">
                <thead>
                    <tr class="bg-gray-200 text-left">
                        <th class="border border-gray-300 p-2">Produk</th>
                        <th class="border border-gray-300 p-2 text-right">Stok Saat Ini</th>
                        <th class="border border-gray-300 p-2 text-right">Terjual (7 Hari)</th>
                        <th class="border border-gray-300 p-2 text-right">Rata-Rata / Hari</th>
                        <th class="border border-gray-300 p-2 text-right">Estimasi ({{ $horizon }} Hari)</th>
                        <th class="border border-gray-300 p-2 text-right">Saran Restok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($predictions as $row)
                        <tr>
                            <td class="border border-gray-300 p-2">{{ $row['nama'] }}</td>
                            <td class="border border-gray-300 p-2 text-right">{{ $row['stok'] }} {{ $row['satuan'] }}</td>
                            <td class="border border-gray-300 p-2 text-right">{{ $row['terjual_7_hari'] }}</td>
                            <td class="border border-gray-300 p-2 text-right">{{ number_format($row['rata_rata_harian'], 1) }}</td>
                            <td class="border border-gray-300 p-2 text-right font-semibold">{{ $row['estimasi'] }}</td>
                            <td class="border border-gray-300 p-2 text-right">
                                @if($row['saran_restok'] > 0)
                                    <span class="text-red-600 font-semibold">+{{ $row['saran_restok'] }}</span>
                                @else
                                    <span class="text-emerald-700 font-medium">Aman</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center p-4 text-gray-500">
                                Belum ada data produk atau transaksi untuk dihitung.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
