<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SaleController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)->orderBy('nama')->get();

        $sales = collect();
        if (Schema::hasTable('sales')) {
            $query = Sale::query();
            if (Schema::hasColumn('sales', 'id')) {
                $query->orderByDesc('id');
            }
            $sales = $query->get();
        }

        $saleItemsBySale = collect();
        $productMap = Product::pluck('nama', 'id');

        if (Schema::hasTable('sale_items') && $sales->isNotEmpty()) {
            $qtyCol = Schema::hasColumn('sale_items', 'jumlah')
                ? 'jumlah'
                : (Schema::hasColumn('sale_items', 'qty') ? 'qty' : null);

            $priceCol = Schema::hasColumn('sale_items', 'harga_satuan')
                ? 'harga_satuan'
                : (Schema::hasColumn('sale_items', 'harga') ? 'harga' : null);

            $saleItemsBySale = SaleItem::whereIn('sale_id', $sales->pluck('id'))
                ->get()
                ->groupBy('sale_id')
                ->map(function ($items) use ($productMap, $qtyCol, $priceCol) {
                    return $items->map(function ($item) use ($productMap, $qtyCol, $priceCol) {
                        return [
                            'nama_produk' => $productMap[$item->product_id] ?? ('Produk #' . $item->product_id),
                            'jumlah' => $qtyCol ? (int) ($item->{$qtyCol} ?? 0) : 0,
                            'harga_satuan' => $priceCol ? (float) ($item->{$priceCol} ?? 0) : 0,
                        ];
                    });
                });
        }

        return view('sales.index', compact('products', 'sales', 'saleItemsBySale'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stok < $request->jumlah) {
            return redirect()->back()->with(
                'error',
                'Stok tidak mencukupi! Sisa stok: ' . $product->stok . ' ' . $product->satuan
            );
        }

        DB::transaction(function () use ($request, $product) {
            $jumlah = (int) $request->jumlah;
            $hargaSatuan = (float) $product->harga;
            $totalHarga = $hargaSatuan * $jumlah;

            $saleData = [];
            if (Schema::hasColumn('sales', 'user_id') && auth()->check()) {
                $saleData['user_id'] = auth()->id();
            }
            if (Schema::hasColumn('sales', 'tanggal')) {
                $saleData['tanggal'] = now()->toDateString();
            }
            if (Schema::hasColumn('sales', 'total')) {
                $saleData['total'] = $totalHarga;
            } elseif (Schema::hasColumn('sales', 'total_harga')) {
                $saleData['total_harga'] = $totalHarga;
            }

            $sale = Sale::create($saleData);

            if (Schema::hasTable('sale_items')) {
                $itemData = [
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                ];

                if (Schema::hasColumn('sale_items', 'jumlah')) {
                    $itemData['jumlah'] = $jumlah;
                } elseif (Schema::hasColumn('sale_items', 'qty')) {
                    $itemData['qty'] = $jumlah;
                }

                if (Schema::hasColumn('sale_items', 'harga_satuan')) {
                    $itemData['harga_satuan'] = $hargaSatuan;
                } elseif (Schema::hasColumn('sale_items', 'harga')) {
                    $itemData['harga'] = $hargaSatuan;
                }

                if (Schema::hasColumn('sale_items', 'subtotal')) {
                    $itemData['subtotal'] = $totalHarga;
                }

                SaleItem::create($itemData);
            }

            $product->decrement('stok', $jumlah);
        });

        return redirect()->back()->with('success', 'Transaksi berhasil dicatat dan stok otomatis berkurang!');
    }
}