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
    <h2>Laporan Penjualan — <?php echo e(auth()->user()->nama_usaha ?? 'SmartUMKM'); ?></h2>
    <p>Periode: <?php echo e($dari); ?> s/d <?php echo e($sampai); ?></p>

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
            <?php $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>#<?php echo e($sale->id); ?></td>
                    <td><?php echo e($sale->tanggal); ?></td>
                    <td>
                        <?php $__currentLoopData = $sale->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div><?php echo e($item->product->nama ?? 'Produk'); ?> (<?php echo e($item->jumlah); ?> x Rp <?php echo e(number_format($item->harga_satuan, 0, ',', '.')); ?>)</div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </td>
                    <td class="text-right">Rp <?php echo e(number_format($sale->total, 0, ',', '.')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">Total Omzet</th>
                <th class="text-right">Rp <?php echo e(number_format($totalOmzet, 0, ',', '.')); ?></th>
            </tr>
        </tfoot>
    </table>
</body>
</html><?php /**PATH D:\smartumkm\smart-umkm\resources\views/reports/print.blade.php ENDPATH**/ ?>