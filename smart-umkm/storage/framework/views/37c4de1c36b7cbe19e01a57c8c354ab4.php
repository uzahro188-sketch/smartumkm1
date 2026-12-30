<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartUMKM - Manajemen Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-4 text-gray-800">Manajemen Produk SmartUMKM</h1>

        <?php if(session('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <!-- Form Tambah Produk -->
        <form action="<?php echo e(route('products.store')); ?>" method="POST" class="grid grid-cols-2 gap-4 mb-6 bg-gray-50 p-4 rounded border">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
                <input type="text" name="nama" required class="w-full border rounded p-2">
            </div>
            <div>
    <label class="block text-sm font-medium text-gray-700">Kategori Produk</label>
    <select name="category_id" required class="w-full border rounded p-2 bg-white">
        <option value="">-- Pilih Kategori --</option>
        <?php if(isset($categories)): ?>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($cat->id); ?>"><?php echo e($cat->nama); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </select>
</div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                <input type="number" name="harga" required class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Stok</label>
                <input type="number" name="stok" required class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Satuan (Pcs/Kg/Bungkus)</label>
                <input type="text" name="satuan" required class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Masa Simpan (Hari)</label>
                <input type="number" name="masa_simpan_hari" class="w-full border rounded p-2">
            </div>
            <div class="col-span-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan Produk</button>
            </div>
        </form>

        <!-- Tabel Daftar Produk -->
        <h2 class="text-xl font-semibold mb-2">Daftar Produk</h2>
        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border border-gray-300 p-2">Nama</th>
                    <th class="border border-gray-300 p-2">Harga</th>
                    <th class="border border-gray-300 p-2">Stok</th>
                    <th class="border border-gray-300 p-2">Satuan</th>
                </tr>
            </thead>
            <tbody>
                <?php if(isset($products)): ?>
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="border border-gray-300 p-2"><?php echo e($product->nama); ?></td>
                        <td class="border border-gray-300 p-2">Rp <?php echo e(number_format($product->harga, 0, ',', '.')); ?></td>
                        <td class="border border-gray-300 p-2"><?php echo e($product->stok); ?></td>
                        <td class="border border-gray-300 p-2"><?php echo e($product->satuan); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="text-center p-4 text-gray-500">Belum ada data produk.</td>
                    </tr>
                    <?php endif; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html><?php /**PATH D:\smartumkm\smart-umkm\resources\views/products/index.blade.php ENDPATH**/ ?>