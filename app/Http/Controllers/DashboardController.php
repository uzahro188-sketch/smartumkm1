<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $horizon = (int) $request->get('horizon', 7);
        if (!in_array($horizon, [7, 30])) {
            $horizon = 7;
        }

        $totalOmzet = Sale::sum('total') ?? 0;
        $products = Product::orderBy('nama')->get();
        $lowStockProducts = $products->where('stok', '<=', 10);

        $tanggalBatas = now()->subDays(7)->toDateString();

        $predictions = $products->map(function ($product) use ($tanggalBatas, $horizon) {
            $terjual7Hari = SaleItem::where('product_id', $product->id)
                ->whereHas('sale', function ($query) use ($tanggalBatas) {
                    $query->whereDate('tanggal', '>=', $tanggalBatas);
                })
                ->sum('jumlah') ?? 0;

            $rataRataHarian = $terjual7Hari / 7;
            $estimasi = (int) ceil($rataRataHarian * $horizon);
            $saranRestok = max(0, $estimasi - (int) $product->stok);

            return [
                'nama' => $product->nama,
                'stok' => $product->stok,
                'satuan' => $product->satuan,
                'terjual_7_hari' => $terjual7Hari,
                'rata_rata_harian' => $rataRataHarian,
                'estimasi' => $estimasi,
                'saran_restok' => $saranRestok,
            ];
        });

        return view('dashboard.index', compact(
            'horizon',
            'totalOmzet',
            'products',
            'lowStockProducts',
            'predictions'
        ));
    }
}