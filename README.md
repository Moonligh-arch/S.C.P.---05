# S.C.P.---05
E-commerce berbasis web untuk penjualan smartphone berbagai brand. Pengguna dapat mencari, melihat detail, dan membeli produk. Admin dapat mengelola produk, stok, harga, pesanan, serta memantau laporan penjualan melalui dashboard.

## Pengiriman

Admin mengelola pilihan ekspedisi, ongkos kirim, dan estimasi hari melalui menu **Kelola Pengiriman**. Setelah pembayaran diverifikasi, admin menandai pesanan sedang dipacking lalu menugaskan akun kurir saat menyerahkan paket. Kurir memperbarui tahapan dan lokasi paket; pelanggan dapat melihat riwayatnya di **Status Pengiriman**.

Untuk membuat akun uji kurir dan pilihan ekspedisi awal, jalankan:

```sh
php artisan migrate --seed
```

Akun kurir uji: `kurir@scp05.com` / `password`. Gunakan hanya untuk pengembangan dan pengujian.

