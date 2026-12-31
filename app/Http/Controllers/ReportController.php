<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->get('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->get('sampai', now()->toDateString());

        $sales = Sale::with('items.product')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalOmzet = $sales->sum('total');

        return view('reports.index', compact('sales', 'totalOmzet', 'dari', 'sampai'));
    }

    public function exportCsv(Request $request)
    {
        $dari = $request->get('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->get('sampai', now()->toDateString());

        $sales = Sale::with('items.product')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal', 'asc')
            ->get();

        $filename = "Laporan_Penjualan_SmartUMKM_{$dari}_sd_{$sampai}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($sales) {
            $file = fopen('php://output', 'w');
            // BOM UTF-8 agar rapi saat dibuka di Microsoft Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['ID Transaksi', 'Tanggal', 'Produk', 'Jumlah', 'Harga Satuan', 'Total Transaksi']);

            foreach ($sales as $sale) {
                foreach ($sale->items as $item) {
                    fputcsv($file, [
                        '#' . $sale->id,
                        $sale->tanggal,
                        $item->product->nama ?? 'Produk',
                        $item->jumlah,
                        $item->harga_satuan,
                        $sale->total,
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function printPdf(Request $request)
    {
        $dari = $request->get('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->get('sampai', now()->toDateString());

        $sales = Sale::with('items.product')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal', 'asc')
            ->get();

        $totalOmzet = $sales->sum('total');

        return view('reports.print', compact('sales', 'totalOmzet', 'dari', 'sampai'));
    }
}
