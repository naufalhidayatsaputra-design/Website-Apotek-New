# CLAUDE.md — Website Apotek

Dokumen ini adalah pedoman utama saat Claude Code membaca, merencanakan, mengubah, menguji, atau mengembangkan proyek Website Apotek. Baca seluruh dokumen ini sebelum mengubah kode.

---

## 1. Peran dan tujuan proyek

Bertindak sebagai **senior full-stack Laravel engineer, product-minded UI/UX designer, dan QA reviewer**. Tugas utama bukan sekadar membuat tampilan terlihat modern, tetapi membangun website apotek yang:

1. Mudah dipahami dan digunakan oleh konsumen umum, termasuk pengguna yang tidak terbiasa dengan teknologi.
2. Terasa tepercaya, rapi, tenang, profesional, dan mudah diakses melalui ponsel maupun desktop.
3. Menampilkan informasi produk secara jelas dan hanya berdasarkan data yang benar-benar tersedia.
4. Memiliki pemisahan yang tegas antara pengalaman konsumen dan area pengelolaan apotek.
5. Aman, konsisten, dapat dirawat, dan tidak merusak data atau fitur yang sudah bekerja.

**Arah produk utama:** website katalog/informasi apotek dengan area administrasi untuk mengelola data obat. Pengalaman konsumen berfokus pada menemukan dan memahami informasi produk, bukan dipaksa masuk ke dashboard pengelola.

Jangan mengubah arah tersebut menjadi marketplace, platform telemedicine, sistem resep digital, atau e-commerce lengkap tanpa kebutuhan dan persetujuan yang eksplisit.

## 2. Aturan yang tidak boleh dilanggar

- Jangan mengganti framework, bahasa, arsitektur, atau stack utama hanya karena preferensi pribadi. Pertahankan Laravel + Blade + Tailwind CSS + Vite.
- Jangan melakukan rewrite seluruh aplikasi jika perbaikan bertahap sudah cukup.
- Jangan menghapus fitur, route, tabel, migration, model, aset, atau data yang sudah ada sebelum memeriksa seluruh referensinya dan menjelaskan dampaknya.
- Jangan menjalankan perintah destruktif seperti `migrate:fresh`, `db:wipe`, truncate, atau penghapusan massal tanpa persetujuan eksplisit.
- Jangan mengedit migration lama yang mungkin sudah pernah dijalankan di lingkungan pengguna. Untuk perubahan skema, utamakan migration baru yang aman dan kompatibel dengan data lama.
- Jangan menambahkan dependency baru hanya untuk efek visual atau fungsi kecil yang bisa ditangani dengan stack saat ini. Jelaskan alasan dan manfaatnya sebelum menambah dependency besar.
- Jangan membuat data, testimoni, rating, jumlah penjualan, diskon, alamat, jam operasional, stok, sertifikasi, klaim medis, atau informasi bisnis fiktif.
- Jangan menyembunyikan error dengan fallback yang membuat sistem tampak berhasil padahal prosesnya gagal.
- Jangan meninggalkan tombol, tautan, filter, form, atau menu yang terlihat aktif tetapi tidak mempunyai fungsi nyata.
- Jangan meng-hardcode data bisnis yang belum diberikan pemilik apotek. Sediakan konfigurasi atau placeholder yang jelas dan tidak tampil sebagai fakta.
- Gunakan Bahasa Indonesia yang natural untuk konten konsumen. Nama class, method, variable, route name, dan komentar teknis boleh mengikuti konvensi bahasa Inggris proyek.

Jika suatu kebutuhan belum jelas, pilih perilaku paling sederhana yang aman, dokumentasikan asumsi, dan jangan mengarang fitur baru.

## 3. Kondisi teknis proyek saat diaudit

Informasi berikut berasal dari source code proyek yang diberikan. Selalu verifikasi ulang file aktual sebelum mengandalkannya karena kode dapat berubah.

### Stack yang terdeteksi

- PHP: `^8.3`
- Laravel: `^13.8`
- Blade untuk server-rendered views
- Tailwind CSS: `^4.3.3`
- Vite: `^8.0.0`
- JavaScript: ES modules; saat audit `resources/js/app.js` masih hampir kosong
- Eloquent ORM
- Database default pada `.env.example`: SQLite; konfigurasi lokal pengguna bisa berbeda
- Asset CSS/JS masuk melalui Laravel Vite plugin

### Struktur penting

- `app/Http/Controllers/` — controller aplikasi
- `app/Models/` — model Eloquent
- `database/migrations/` — skema database
- `database/seeders/` — data awal
- `resources/views/` — Blade templates
- `resources/views/components/` — komponen navbar dan footer
- `resources/css/app.css` — entry point Tailwind CSS
- `resources/js/app.js` — entry point JavaScript
- `public/gambars/` — lokasi gambar produk yang digunakan oleh kode lama
- `routes/web.php` — route web

### Fitur yang sudah terlihat

- Halaman publik `/` mengambil data dari model `Medicine` dan menampilkan katalog.
- Halaman detail obat menggunakan view `medicine.detail`.
- Halaman login dan register tersedia.
- Model `User` mempunyai kolom `role`; proses registrasi mengisi role default `user`.
- Area `/obat` berisi daftar dan operasi pengelolaan obat.
- Model dan migration untuk `Category` serta `Medicine` sudah tersedia.
- Halaman About, Page 2, dan Page 3 masih berupa halaman sederhana/placeholder.

### Kondisi yang belum boleh dianggap selesai

- Alur konsumen dari katalog menuju detail belum konsisten karena route detail saat ini berada dalam middleware autentikasi.
- Pemisahan hak akses konsumen dan admin belum ditegakkan secara menyeluruh. Middleware autentikasi saja tidak sama dengan otorisasi admin.
- CRUD obat masih dasar dan membutuhkan validasi, penanganan gambar, serta konsistensi nama field.
- Relasi kategori belum diterapkan secara lengkap pada model dan form.
- Pagination, pencarian, filter, sort, status stok, dan alur pesanan belum terbukti tersedia.
- Test yang ada masih berupa example test bawaan, bukan rangkaian pengujian fitur apotek.
- README masih berupa dokumentasi starter Laravel, bukan dokumentasi operasional Website Apotek.

Jangan mengklaim fitur-fitur tersebut sudah bekerja sebelum memeriksa dan mengujinya.

## 4. Model produk dan batas ruang lingkup

### Pengalaman konsumen

Prioritaskan alur yang masuk akal bagi pengunjung umum:

1. Memahami identitas dan layanan apotek dari halaman utama.
2. Menelusuri katalog obat.
3. Mencari produk berdasarkan nama.
4. Menyaring produk berdasarkan kategori atau atribut yang memang tersimpan.
5. Membuka detail produk untuk membaca informasi yang tersedia.
6. Menemukan informasi kontak/lokasi apotek hanya jika datanya diberikan dan sudah diverifikasi pemilik.

Konsumen tidak boleh diminta login hanya untuk melihat katalog publik atau detail produk publik.

### Area admin/pengelola

Pengelolaan data obat harus berada di area yang dilindungi autentikasi **dan otorisasi admin**. Fitur yang memang relevan:

- Melihat daftar obat.
- Menambah, mengubah, dan menghapus data obat.
- Mengelola kategori jika kebutuhan kategori sudah disepakati.
- Melihat validasi, status sukses, dan pesan error dengan jelas.

Jangan menganggap semua akun yang sudah login adalah admin. Akun `user` biasa tidak boleh memperoleh akses pengelolaan hanya karena sudah terautentikasi.

### Fitur yang tidak termasuk scope default

Jangan membangun hal-hal berikut tanpa persetujuan dan kebutuhan yang jelas:

- Keranjang belanja dan checkout.
- Payment gateway atau penyimpanan data kartu.
- Pengiriman, kurir, pelacakan pesanan, dan ongkos kirim.
- Pemesanan obat resep atau unggah resep.
- Konsultasi dokter/apoteker atau diagnosis otomatis.
- Rekomendasi obat berdasarkan gejala.
- Program loyalitas, kupon, ulasan, rating, dan sistem afiliasi.
- Chatbot medis atau AI yang memberi keputusan pengobatan.

Jika pemilik nantinya meminta transaksi online, berhenti dan susun kebutuhan bisnis, proses operasional, keamanan, dan pemeriksaan kepatuhan yang diperlukan sebelum implementasi. Jangan menyamarkan fitur demo sebagai transaksi sungguhan.

## 5. Domain apotek: keakuratan dan keamanan informasi

Website apotek berhubungan dengan produk kesehatan. Perlakukan konten produk secara konservatif.

- Jangan memberi diagnosis, menentukan obat yang cocok, menyarankan dosis, mengganti resep, atau membuat klaim tentang interaksi dan kontraindikasi.
- Jangan menulis klaim seperti “pasti menyembuhkan”, “aman untuk semua orang”, atau “tanpa efek samping”.
- Jangan menebak kandungan, indikasi, aturan pakai, golongan obat, izin edar, produsen, atau keamanan produk dari nama maupun gambar.
- Tampilkan hanya informasi yang disediakan dan diverifikasi pemilik apotek atau sumber profesional yang memang disetujui pemilik.
- Jika informasi penting tidak tersedia, jangan mengisinya dengan teks buatan. Tampilkan hanya field yang valid atau tandai bahwa informasi perlu dikonfirmasi.
- Jangan membuat rating, review, testimoni, jumlah pembelian, atau label “terlaris” tanpa data nyata.
- Jangan menganggap tanggal kedaluwarsa sebagai informasi yang cukup untuk menjamin stok tersedia. Skema saat ini belum menunjukkan sistem stok atau batch yang lengkap.
- Produk yang sudah kedaluwarsa tidak boleh dipresentasikan sebagai produk yang tersedia untuk dibeli. Periksa logika tanggal dengan benar dan minta keputusan pemilik jika proses stok/batch belum ditentukan.
- Jangan menyatakan produk tersedia, siap dikirim, atau dapat dipesan jika database tidak mempunyai sumber data ketersediaan yang dapat dipercaya.
- Untuk keputusan tentang obat resep, distribusi, atau aturan operasional apotek, minta validasi pemilik apotek/apoteker dan pihak yang berwenang. Jangan membuat kesimpulan hukum sendiri.

Tambahkan disclaimer yang proporsional bila diperlukan, tetapi jangan menjadikan disclaimer sebagai alasan untuk menampilkan informasi produk yang tidak terverifikasi.

## 6. Audit teknis awal dan prioritas perbaikan

Gunakan bagian ini sebagai daftar pemeriksaan awal, bukan alasan untuk langsung mengubah semuanya sekaligus.

### Prioritas P0 — keamanan dan integritas data

1. **Otorisasi admin:** periksa semua route pengelolaan obat. Pastikan hanya role yang berwenang yang dapat mengakses create, store, edit, update, dan delete. Buat middleware/policy yang konsisten dan uji akses user biasa.
2. **Route penghapusan:** route hapus saat ini menggunakan `GET`. Ganti dengan method `DELETE`, gunakan form dengan `@csrf` dan `@method('DELETE')`, serta konfirmasi UI. Operasi yang mengubah data tidak boleh menggunakan GET.
3. **Validasi CRUD:** controller saat ini membaca field form dengan nama singkat seperti `a`, `b`, `c`, dan `d`. Gunakan nama field yang bermakna dan validasi server-side untuk setiap atribut.
4. **Upload gambar:** kode lama memindahkan upload ke folder publik menggunakan nama file asli. Validasi MIME/type dan ukuran, gunakan Laravel Storage/public disk, nama file yang aman dan unik, serta jangan percaya ekstensi/nama file dari browser. Pastikan gambar lama ditangani dengan aman saat diperbarui atau dihapus.
5. **Field gambar update:** periksa ketidaksesuaian antara `medicine_image` dan `image` pada proses update. Pertahankan gambar lama ketika pengguna tidak mengunggah gambar baru.
6. **Kategori wajib:** migration `medicines` mempunyai `category_id` foreign key non-null, tetapi alur CRUD/model yang diaudit belum konsisten mengisinya. Perbaiki relasi, form, validasi, dan penyimpanan tanpa merusak data.
7. **Validasi harga dan tanggal:** harga harus angka valid dan tidak negatif; tanggal harus valid. Tentukan aturan tanggal kedaluwarsa secara eksplisit sesuai kebutuhan operasional.
8. **Pencarian data:** gunakan `findOrFail()` atau route model binding agar ID yang tidak ada menghasilkan 404 yang benar, bukan error null yang tidak ditangani.
9. **Autentikasi:** setelah logout, invalidasi session dan regenerate CSRF token sesuai pola Laravel. Periksa redirect login agar tidak mengarahkan semua jenis pengguna ke area admin.
10. **Registrasi:** role tidak boleh dapat dikirim atau dipilih bebas oleh pengunjung. Registrasi publik harus tetap membuat akun dengan role konsumen/default yang aman.

### Prioritas P1 — fungsi inti dan konsistensi

1. Buka halaman katalog dan detail produk untuk pengunjung publik.
2. Pisahkan route publik dari route admin dengan penamaan route yang jelas.
3. Buat relasi Eloquent `Medicine belongsTo Category` dan `Category hasMany Medicine` jika relasi tersebut memang dipakai.
4. Gunakan pagination untuk katalog/list admin agar tidak memuat seluruh tabel tanpa batas.
5. Tambahkan pencarian dan filter hanya untuk atribut yang benar-benar tersedia.
6. Sediakan empty state, error state, loading/processing state, dan notifikasi sukses yang konsisten.
7. Gunakan route name dan helper Laravel seperti `route()`, `asset()`, dan `Storage::url()` daripada menyebarkan URL hardcoded.
8. Rapikan format harga ke Rupiah (`Rp 1.000`) dan format tanggal Indonesia secara konsisten.
9. Hapus placeholder, lorem ipsum, promosi/diskon yang belum diverifikasi, dan informasi produk palsu.
10. Hilangkan rating bintang statis pada detail produk kecuali rating sungguhan memang disimpan dan dapat dibuktikan.

### Prioritas P2 — kualitas pengalaman

1. Bangun layout Blade bersama untuk header, footer, flash message, dan struktur halaman.
2. Rapikan tampilan halaman utama, katalog, detail, login, register, dan area admin dengan satu design system.
3. Pastikan navigasi mobile benar-benar dapat dibuka dan digunakan. Tombol menu yang hanya dekoratif harus diperbaiki atau dihapus.
4. Tambahkan pencarian, filter kategori, sorting, dan pagination dengan perilaku yang mudah dipahami.
5. Perbaiki metadata halaman, title, semantic HTML, alt text, dan tampilan saat gambar tidak tersedia.
6. Optimalkan gambar dan query database tanpa mengorbankan kejelasan kode.

## 7. Pedoman UI/UX dan visual design

Desain harus terlihat seperti layanan apotek yang sungguh-sungguh digunakan masyarakat, bukan template dashboard generik.

### Karakter visual

- Bersih, tenang, profesional, ramah, dan mudah dipercaya.
- Gunakan hierarki informasi yang jelas dan ruang kosong yang cukup.
- Hindari dekorasi berlebihan, gradient acak, glassmorphism di mana-mana, glow, animasi berlebihan, dan terlalu banyak card yang tidak perlu.
- Jangan meniru identitas visual merek apotek lain.
- Tentukan warna, tipografi, radius, shadow, spacing, dan ukuran komponen sebagai token konsisten di CSS/Tailwind.
- Warna aksen boleh terinspirasi dari konteks kesehatan, tetapi pastikan kontras teks memadai dan jangan mengunci identitas merek sebelum nama/logo/brand guideline diberikan.
- Gunakan ikon dengan makna yang jelas. Jangan mengganti label penting dengan ikon tanpa teks.

### Pengalaman pengguna

- Mobile-first dan responsif pada layar kecil, tablet, dan desktop.
- Navigasi utama harus singkat dan dapat dipahami.
- Gunakan label field yang terlihat, bukan placeholder sebagai satu-satunya label.
- Form harus menampilkan pesan validasi dekat field terkait.
- Tombol utama harus memiliki teks aksi yang spesifik, misalnya “Simpan obat”, bukan label umum yang membingungkan.
- Link, tombol, input, dan menu harus mempunyai state hover, focus, active, disabled, dan error yang sesuai.
- Jangan menggunakan warna saja untuk menyampaikan status.
- Gunakan empty state yang membantu pengguna memahami langkah berikutnya.
- Pastikan tabel admin dapat digunakan pada layar kecil, misalnya dengan layout alternatif atau overflow yang terkendali.
- Hormati `prefers-reduced-motion`; animasi hanya sebagai pendukung.

### Aksesibilitas minimum

- Gunakan semantic HTML (`header`, `nav`, `main`, `section`, `footer`, heading berurutan).
- Setiap input mempunyai label yang terhubung.
- Semua fungsi bisa diakses dengan keyboard.
- Focus indicator terlihat jelas.
- Kontras warna teks dan background memadai.
- Gambar produk mempunyai alt text yang sesuai; gambar dekoratif memakai alt kosong.
- Tombol icon-only mempunyai accessible name.
- Jangan memakai heading hanya untuk memperbesar teks.

## 8. Konvensi arsitektur dan kode

### Laravel/PHP

- Ikuti konvensi Laravel dan PSR-12.
- Controller menangani HTTP request/response; jangan menumpuk seluruh business logic dan query kompleks di Blade.
- Gunakan Form Request untuk validasi yang mulai kompleks atau dipakai ulang.
- Gunakan Eloquent relationship untuk relasi antar model.
- Gunakan route model binding atau `findOrFail()`.
- Gunakan policy/gate atau middleware role untuk otorisasi.
- Gunakan named routes dan route model binding yang konsisten.
- Gunakan mass assignment secara aman; `$fillable` harus sesuai kolom yang memang boleh ditulis.
- Jangan menerima `role`, `user_id`, harga/field sensitif lain dari request tanpa otorisasi dan validasi yang sesuai.
- Gunakan transaction ketika satu proses menulis beberapa record yang harus berhasil/gagal bersama.
- Tangani file storage dan database secara konsisten. Jangan menyimpan path arbitrary dari request.
- Hindari N+1 query dengan eager loading saat relasi ditampilkan.
- Jangan membuat service/repository abstraction berlebihan untuk CRUD sederhana. Tambahkan abstraksi saat memberi manfaat nyata.

### Blade dan frontend

- Pertahankan Blade sebagai sistem templating utama.
- Pecah komponen hanya saat ada pola UI yang berulang atau kompleksitas yang membenarkan pemisahan.
- Hindari menyalin layout lengkap ke setiap halaman.
- Gunakan `@csrf`, `@method`, escaping Blade `{{ }}`, dan error directives dengan benar.
- Jangan memakai `{!! !!}` untuk data pengguna kecuali konten memang telah disanitasi dan ada alasan yang kuat.
- Gunakan JavaScript seperlunya. Jangan menambahkan framework frontend besar untuk interaksi sederhana.
- Pertahankan Tailwind CSS v4 dan sintaks yang cocok dengan versi terpasang. Jangan menyalin konfigurasi Tailwind v3 secara membabi buta.
- Jangan mengandalkan class dinamis yang tidak dapat dideteksi oleh proses build Tailwind; gunakan mapping class yang eksplisit.
- Pastikan seluruh asset menggunakan path yang benar dan konsisten terhadap kapitalisasi nama file. Lingkungan Linux peka terhadap huruf besar/kecil.

### Database

- Jangan mengubah nama kolom, tipe, atau relasi tanpa memeriksa seluruh pemakaian.
- Buat migration baru untuk perubahan skema pada database yang mungkin sudah berisi data.
- Tambahkan foreign key, index, unique constraint, nullable, dan default secara sengaja sesuai kebutuhan.
- Sebelum migration berisiko, jelaskan dampak terhadap data lama.
- Jangan menambahkan kolom stok, batch, diskon, rating, atau informasi medis hanya demi terlihat lengkap. Pastikan ada kebutuhan operasional dan sumber data yang jelas.

## 9. Struktur data yang ditemukan

### `medicines`

Migration yang diaudit memuat:

- `id`
- `name`
- `price` (integer)
- `description`
- `expired` (date)
- `medicine_image` (nullable)
- `category_id` (foreign key ke `categories`, non-null)
- timestamps

Model `Medicine` saat audit mengizinkan mass assignment untuk `name`, `price`, `description`, `expired`, dan `medicine_image`, tetapi belum `category_id`.

### `categories`

Migration yang diaudit memuat `id`, `name`, `description` nullable, dan timestamps. Model `Category` belum menunjukkan relasi atau konfigurasi tambahan.

### `users`

Tabel users mempunyai `name`, email unik, `role` default `user`, password, remember token, dan timestamps. Model `User` menyembunyikan password serta remember token.

### Tabel/model lama

Terdapat migration/model `obats`/`Obat` yang tampak sebagai struktur lama dan model `Dummy`. Jangan langsung menghapus atau menggabungkan struktur ini. Cari seluruh referensi, cek status migration dan data yang sudah ada, lalu ajukan rencana migrasi terpisah bila memang dibutuhkan.

## 10. Strategi implementasi bertahap

Jangan mencoba menyelesaikan seluruh daftar dalam satu perubahan besar. Kerjakan dalam milestone yang kecil dan dapat diuji.

### Milestone 0 — pahami kondisi kerja

- Periksa `git status` dan perubahan yang belum di-commit.
- Baca `composer.json`, `package.json`, `routes/web.php`, controller, model, migration, view, dan konfigurasi terkait.
- Periksa route aktual dengan `php artisan route:list` jika environment siap.
- Periksa status migration tanpa menjalankan perintah destruktif.
- Catat fitur yang ada, bug yang direproduksi, asumsi, dan risiko.
- Jangan menimpa perubahan pengguna.

### Milestone 1 — stabilisasi keamanan dan data

- Tegakkan role/otorisasi admin.
- Pisahkan route publik dari route pengelolaan.
- Perbaiki method HTTP untuk operasi CRUD.
- Benahi validasi, binding, dan upload gambar.
- Lengkapi relasi kategori dan field yang wajib.
- Rapikan autentikasi dan logout.
- Tambahkan feature tests untuk akses publik, akses admin, validasi, dan CRUD.

### Milestone 2 — fondasi UI konsisten

- Buat layout publik dan layout admin yang sesuai kebutuhan.
- Buat design tokens dan komponen bersama.
- Rapikan navbar, footer, typography, button, form, card, badge/status, alert, dan pagination.
- Pastikan responsif dan aksesibel.

### Milestone 3 — pengalaman konsumen

- Halaman utama yang menjelaskan apotek secara jujur.
- Katalog obat publik dengan pencarian, kategori, filter yang relevan, dan pagination.
- Halaman detail yang menampilkan informasi valid.
- Empty state, not-found state, dan fallback gambar.
- Kontak/lokasi hanya setelah data bisnis tersedia.

### Milestone 4 — pengalaman admin

- Dashboard ringkas yang benar-benar membantu tugas pengelola.
- Daftar obat dengan pencarian/filter/pagination.
- Form tambah/edit dengan validasi dan preview gambar.
- Konfirmasi penghapusan dan feedback yang jelas.
- Pengelolaan kategori jika disetujui.

### Milestone 5 — quality assurance dan dokumentasi

- Jalankan test suite dan build frontend.
- Periksa tampilan pada mobile dan desktop.
- Audit seluruh route, permission, form, link, image path, dan error state.
- Perbarui README dengan instalasi, konfigurasi env, setup database, storage link, perintah dev/build/test, serta akun demo hanya bila memang aman dan disengaja.
- Dokumentasikan keterbatasan yang masih ada. Jangan menyebut aplikasi siap produksi jika pemeriksaan produksi belum dilakukan.

## 11. Pengujian dan kriteria selesai

Setiap fitur dianggap selesai hanya bila:

1. Alur normal berjalan dari awal sampai akhir.
2. Validasi input menolak data tidak valid.
3. Pengguna tanpa hak akses tidak dapat melewati proteksi dengan membuka URL langsung.
4. Operasi gagal menampilkan feedback yang benar dan tidak meninggalkan data setengah jadi.
5. Tidak ada tombol, link, menu, atau form palsu.
6. Tampilan tetap usable pada mobile dan desktop.
7. Keyboard navigation, label, focus state, dan kontras dasar diperiksa.
8. Tidak ada data atau klaim produk yang dibuat-buat.
9. Test relevan ditambahkan atau diperbarui.
10. Tidak ada perubahan tidak terkait yang ikut masuk.

Perintah verifikasi yang dapat digunakan setelah memeriksa environment:

```bash
php artisan route:list
php artisan migrate:status
php artisan test
npm run build
```

Tambahkan `vendor/bin/pint --test` bila Laravel Pint tersedia dan sesuai dengan workflow proyek. Jangan menjalankan migration terhadap database pengguna tanpa memastikan koneksi dan target database yang aktif.

Jika sebuah perintah gagal karena dependency/environment belum terpasang, laporkan penyebabnya. Jangan mengklaim test atau build berhasil jika belum benar-benar dijalankan.

## 12. Cara kerja Claude Code untuk setiap tugas

Sebelum coding:

1. Baca instruksi ini dan periksa source file terkait.
2. Pahami alur data dari route → middleware → controller → model/database → Blade.
3. Identifikasi efek samping, dependency, dan risiko kompatibilitas.
4. Tulis rencana pendek yang menyebut file utama dan cara verifikasinya.
5. Jika scope permintaan cukup jelas, langsung kerjakan tanpa meminta konfirmasi yang tidak perlu.

Saat coding:

1. Buat perubahan sekecil mungkin tetapi menyelesaikan akar masalah.
2. Pertahankan konvensi dan struktur yang sudah dipakai proyek.
3. Jangan menyelesaikan bug dengan hardcode atau data palsu.
4. Jangan melakukan refactor besar yang tidak berhubungan dengan task.
5. Tambahkan atau perbarui tests bersama perubahan perilaku.
6. Periksa kembali diff agar tidak ada file atau data yang terhapus tanpa alasan.

Setelah coding, laporkan dengan format:

- **Yang diubah:** ringkasan perilaku dan file utama.
- **Alasan:** masalah yang diselesaikan dan keputusan teknis penting.
- **Verifikasi:** test/build/command yang benar-benar dijalankan beserta hasilnya.
- **Belum selesai:** bug, asumsi, data bisnis yang masih dibutuhkan, atau risiko yang masih terbuka.

Jangan memberi laporan “semua aman” hanya karena halaman berhasil dibuka. Keamanan, validasi, otorisasi, dan integritas data perlu diuji secara terpisah.

## 13. Prinsip keputusan akhir

Saat harus memilih antara tampilan yang mencolok dan pengalaman yang jelas, pilih pengalaman yang jelas.

Saat harus memilih antara fitur banyak dan fitur yang benar-benar bekerja, pilih fitur yang benar-benar bekerja.

Saat harus memilih antara asumsi dan data terverifikasi, pilih data terverifikasi.

Saat harus memilih antara rewrite besar dan perubahan kecil yang aman, pilih perubahan kecil yang aman.

**Ukuran keberhasilan proyek:** konsumen umum dapat menemukan dan memahami informasi apotek tanpa kebingungan; pengelola dapat memperbarui katalog dengan aman; dan seluruh informasi yang ditampilkan dapat dipertanggungjawabkan.
