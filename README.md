# SmartUMKM

Aplikasi web berbasis **Laravel** untuk pengelolaan katalog produk, pencatatan transaksi penjualan, prediksi penjualan, dan rekomendasi usaha bagi pelaku UMKM—khususnya di wilayah Tegal (kuliner, kerajinan, serta pengembangan kategori seperti **Tempat Wisata**).

## Fitur Utama

* Autentikasi pengguna menggunakan Laravel Breeze (dengan dukungan peran seperti `admin` dan `pemilik_umkm` serta `nama_usaha` pada desain skema).
* Manajemen kategori dan produk (`/products`) dengan relasi `category` (`belongsTo`) dan pemuatan data melalui `ProductController`.
* Pencatatan transaksi (`/sales`) melalui `SaleController` yang menyimpan header penjualan (`sales`), rincian item (`sale_items`), dan mengurangi stok produk secara atomik di dalam `DB::transaction()`.
* Modul domain `Prediction` dan `Recommendation` untuk mendukung analisis proyeksi penjualan dan saran tindak lanjut usaha.

## Stack & Lingkungan

* **Framework & Auth:** Laravel, Laravel Breeze
* **Bahasa & Runtime:** PHP 8.2.12
* **Database Lokal:** SQLite (`database/database.sqlite`)
* **Frontend & Bundler:** Tailwind CSS v4 (`@tailwindcss/vite`), Vite v6
* **Lingkungan Pengembangan:** Windows, VS Code, Git Bash (`D:\smartumkm\smart-umkm`)

## Struktur Data Inti

| Tabel / Model | Fungsi |
| :--- | :--- |
| `users` (`User`) | Akun pengguna dan atribut usaha |
| `categories` (`Category`) | Pengelompokan produk/item (termasuk `Tempat Wisata`) |
| `products` (`Product`) | Katalog, harga, satuan, dan stok produk |
| `sales` (`Sale`) | Header transaksi (`tanggal`, `total`) |
| `sale_items` (`SaleItem`) | Detail item terjual (`sale_id`, `product_id`, `jumlah`, `harga_satuan`) |
| `predictions` (`Prediction`) | Data prediksi penjualan |
| `recommendations` (`Recommendation`) | Rekomendasi usaha |

## Instalasi & Menjalankan Lokal

1. Masuk ke direktori proyek di Git Bash:
   ```bash
   cd /d/smartumkm/smart-umkm
