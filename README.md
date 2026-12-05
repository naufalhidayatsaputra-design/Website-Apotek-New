# Website Apotek

Katalog informasi produk apotek dengan area pengelolaan untuk admin.
Dibangun dengan Laravel 13, PHP 8.3, Blade, Tailwind CSS 4, dan Vite.

Cakupan: menelusuri katalog dan detail produk (tanpa login) serta pengelolaan obat dan kategori oleh admin.
Tidak termasuk: keranjang, pembayaran, pengiriman, resep, konsultasi, rating/ulasan. Lihat `CLAUDE.md` untuk batasan proyek.

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite     # bila memakai SQLite (default)
php artisan migrate
php artisan storage:link           # wajib: agar gambar unggahan baru dapat diakses
npm install
npm run build                      # atau: npm run dev
php artisan serve
```

> Jika `.env` sudah ada dari versi sebelumnya, ubah `APP_LOCALE=id` dan tambahkan `APP_TIMEZONE=Asia/Jakarta`
> agar pesan validasi berbahasa Indonesia dan batas tanggal kedaluwarsa dihitung menurut waktu Indonesia.

## Membuat akun admin

Pendaftaran publik selalu menghasilkan akun konsumen biasa. Untuk menjadikan akun admin:

1. Daftar lewat halaman `/register`.
2. Jalankan: `php artisan apotek:make-admin email@anda.com`

Admin masuk lewat `/login` dan diarahkan ke `/admin`. Akun konsumen yang membuka URL admin mendapat 403.

## Data apotek

Alamat, telepon, jam operasional, dan sejenisnya **tidak di-hardcode**. Isi di `.env` (lihat bagian `APOTEK_*` pada `.env.example`).
Bagian yang kosong tidak ditampilkan di situs.

## Rute utama

| URL | Keterangan |
| --- | --- |
| `/` | Beranda |
| `/produk`, `/produk/{id}` | Katalog dan detail (publik) |
| `/tentang` | Tentang |
| `/admin` | Ringkasan (admin) |
| `/admin/obat` | Kelola obat: daftar, tambah, ubah, hapus (admin) |
| `/admin/kategori` | Kelola kategori (admin) |

URL lama `/obat`, `/obat/{id}`, dan `/about` dialihkan ke URL baru.

## Aturan data yang perlu diketahui

- Setiap obat wajib punya kategori; buat kategori terlebih dahulu.
- Produk yang tanggal kedaluwarsanya sudah lewat **tidak tampil** di katalog publik (detailnya 404), tetapi tetap terlihat di admin dengan label "Kedaluwarsa".
- Obat baru tidak boleh langsung kedaluwarsa. Mengedit data lama yang sudah kedaluwarsa tetap diizinkan.
- Situs tidak menyatakan ketersediaan stok karena database tidak memiliki data stok.
- Gambar unggahan baru disimpan di `storage/app/public/medicines` (JPG/PNG/WebP, maks. 2 MB, nama file acak).
  Gambar lama di `public/gambars` tetap dipakai dan tidak pernah dihapus oleh aplikasi.
- Tabel/model lama `obats`, `dummies` (`Obat`, `Dummy`) tidak dipakai lagi tetapi sengaja tidak dihapus.

## Pengujian

```bash
php artisan test
npm run build
```
