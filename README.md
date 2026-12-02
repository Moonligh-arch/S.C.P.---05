# S.C.P.---05

E-commerce berbasis web untuk penjualan smartphone berbagai brand. Pengguna dapat mencari, melihat detail, dan membeli produk. Admin dapat mengelola produk, stok, harga, pesanan, serta memantau status transaksi dan pengiriman melalui dashboard.

## Fitur Utama

- **Katalog & Detail Produk**: Pencarian, filter merek/kategori, urutan harga, varian (RAM, penyimpanan, warna), spesifikasi teknis, dan ulasan pembeli.
- **Autentikasi & Profil**: Registrasi pembeli, login multi-role (`admin`, `pembeli`, `kurir`), kelola biodata, alamat pengiriman, ganti password, serta kelola stok cepat pada profil admin.
- **Checkout & Pembayaran**: Pembelian langsung per varian, pemotongan & pengembalian stok otomatis (batas bayar 24 jam), unggah bukti transfer, dan verifikasi pembayaran oleh admin.
- **Pengiriman**: Admin mengelola pilihan ekspedisi, ongkos kirim, dan estimasi hari melalui menu **Kelola Pengiriman**. Setelah pembayaran diverifikasi, admin menandai pesanan sedang dipacking lalu menugaskan akun kurir saat menyerahkan paket (nomor resi otomatis). Kurir memperbarui tahapan dan lokasi paket; pelanggan dapat melihat riwayatnya di **Status Pengiriman**.

## Menjalankan Proyek

Prasyarat: PHP >= 8.3 (ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `fileinfo`) dan Composer.

```sh
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Lalu buka `http://localhost:8000` di browser.

## Akun Uji

Gunakan hanya untuk pengembangan dan pengujian (dibuat otomatis oleh `php artisan migrate --seed`):

- **Admin**: `admin@scp05.com` / `password`
- **Kurir**: `kurir@scp05.com` / `password`
- **Pembeli**: daftar akun baru melalui halaman `/register`
