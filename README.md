# Sava Cell

Website counter HP berbasis PHP murni dan SQLite. Menyediakan halaman publik untuk melihat produk (pulsa, paket data, aksesoris, voucher) dan memesan lewat WhatsApp, serta panel admin/kasir untuk mengelola penjualan.

<!-- Tambahkan screenshot di sini, misalnya: ![Landing page](docs/landing.png) -->

## Fitur

**Halaman publik**
- Katalog produk yang diambil langsung dari database, dikelompokkan per kategori.
- Keranjang belanja dan checkout yang mengirim pesanan ke WhatsApp toko.
- Informasi lokasi dan kontak.

**Panel admin dan kasir**
- Dashboard dengan ringkasan dan grafik penjualan.
- Kasir (POS): transaksi, pengurangan stok, dan poin pelanggan.
- Laporan penjualan, manajemen produk (termasuk foto), pelanggan, bahan baku, dan pegawai.

## Teknologi
- PHP murni (tanpa framework) dan SQLite lewat PDO.
- Tailwind CSS (CDN).
- GSAP + ScrollTrigger, Motion, dan Lenis untuk animasi dan smooth scroll.

## Persyaratan
- PHP 8.1 atau lebih baru dengan ekstensi `pdo_sqlite` dan `fileinfo` (cek dengan `php -m`).
- Koneksi internet, karena Tailwind, font, library animasi, dan peta dimuat dari CDN.
- Tidak perlu MySQL, phpMyAdmin, Composer, maupun npm.

## Menjalankan

### PHP development server
```powershell
php -S localhost:8000 -t public
```
Jalankan perintah dari folder utama proyek dan biarkan terminal tetap terbuka. Buka `http://localhost:8000/` untuk antarmuka pengguna, atau `http://localhost:8000/admin/login.php` untuk login admin. Keduanya menggunakan server yang sama.

Di VS Code, server yang sama bisa dijalankan lewat **Terminal > Run Task > Run Sava Cell**.

### XAMPP
Letakkan folder ini di `C:\xampp\htdocs\sava-cell`, lalu buka `http://localhost/sava-cell/public/`. Halaman login admin ada di `http://localhost/sava-cell/public/admin/login.php`.

Jangan hapus file `app/.htaccess` dan `database/.htaccess`. Keduanya menutup akses langsung dari browser ke kode internal dan file database.

Database dibuat otomatis saat pertama kali aplikasi dijalankan.

## Akun bawaan
- Admin: `admin` / `12345`
- Kasir: `kasir1` / `12345`

Akun ini hanya untuk demo di komputer lokal. Segera ubah password bawaan setelah login, dan jangan menayangkan aplikasi ke internet dengan password bawaan.

## Tema tampilan
Gunakan tombol **Tema terang / Tema gelap** di navbar atau header untuk mengganti tema. Pilihan tersimpan di browser dan digunakan pada halaman publik, login, admin, serta kasir.

Antarmuka dirancang responsif untuk ponsel dan desktop. Halaman publik memakai GSAP + ScrollTrigger untuk judul per kata dan gerak scroll, Motion untuk animasi kartu, serta Lenis untuk smooth scroll. Panel admin memakai animasi yang sama; POS tidak mengaktifkan Lenis karena katalog dan keranjang memiliki area scroll sendiri. Animasi dinonaktifkan saat pengaturan reduced motion aktif di perangkat.
Pada hero publik, satu efek GSAP ScrollTrigger mengatur kedalaman latar, teks, dan gambar depan saat scroll. Efek hanya aktif pada layar di atas 820px; layar HP dan pengaturan reduced motion tetap statis.

Sidebar admin/kasir dapat disembunyikan atau ditampilkan dengan tombol panah di sisi kiri header, dekat sidebar. Pilihan sidebar disimpan di browser.

## Database
Database SQLite berada di `database/sava_cell.sqlite`. File ini **tidak disertakan di repository Git**. Saat aplikasi pertama kali dijalankan, file dibuat otomatis dari `database/schema.sql` (struktur tabel) dan `database/seed.sql` (data contoh), sehingga setelah clone cukup menjalankan server seperti di atas.

Untuk melihat atau mengedit data di VS Code, pasang ekstensi **SQLite Viewer**, buka file database, lalu pilih tabel yang ingin dilihat.

Reset database ke kondisi awal (**semua data yang sudah diinput akan hilang**):
```powershell
php database\init.php --reset
```

Backup: salin file `database\sava_cell.sqlite` ke tempat aman. Karena file ini tidak ikut Git, backup harus dilakukan manual. Untuk memulihkan, ganti file database dengan salinan backup tersebut.

## Struktur
```text
sava-cell/
├─ .vscode/tasks.json     task "Run Sava Cell" (menjalankan php -S localhost:8000 -t public)
├─ app/                   konfigurasi, database, autentikasi, helper, dan partial
├─ database/              schema.sql, seed.sql, init.php, dan file SQLite (dibuat otomatis)
└─ public/                document root
   ├─ index.php           landing page
   ├─ admin/              login, dashboard, dan halaman admin/kasir
   ├─ assets/             CSS, JavaScript, dan gambar
   └─ uploads/products/   foto produk
```

## Pemecahan masalah
- **`could not find driver`**: aktifkan `extension=pdo_sqlite` dan `extension=fileinfo` di `php.ini`, lalu jalankan ulang PHP atau Apache.
- **Port 8000 sudah dipakai**: jalankan dengan port lain, misalnya `php -S localhost:8001 -t public`.
- **Database gagal dibuat atau foto produk gagal tersimpan**: pastikan folder `database/` dan `public/uploads/products/` bisa ditulis oleh PHP.
- **Tampilan polos atau tanpa animasi**: periksa koneksi internet, karena library tampilan dimuat dari CDN.
