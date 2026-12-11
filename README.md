# Dapur Selaras Rasa

Aplikasi web catering rumahan khas Bangka: katalog produk, pemesanan online,
pembayaran transfer bank, custom order, dan panel admin untuk mengelola seluruh
konten toko.

## Teknologi

- Laravel 12 / PHP 8.2
- MySQL (MariaDB)
- Blade + CSS/JS lokal (tanpa Node/Vite)
- Penyimpanan file: disk `public` untuk gambar, disk `local` untuk bukti bayar
  dan lampiran custom order

## Menjalankan di lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env`, lalu:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Pengujian

```bash
php artisan test
```

## Panel admin

Panel tersedia di `/admin` (perlu akun dengan role `admin`). Dari sana Anda bisa
mengatur produk, kategori, gambar, rekening bank, area pengiriman, voucher,
banner, galeri, FAQ, testimoni, pengaturan toko, pesanan, dan pembayaran.

## Tugas terjadwal

Dua tugas otomatis perlu cron/scheduler di server produksi:

- `orders:auto-cancel` — setiap 10 menit, membatalkan pesanan yang melewati
  batas pembayaran.
- `capacity:recalculate` — setiap hari pukul 01.00.

Jalankan `php artisan schedule:work` saat pengembangan, atau tambahkan cron
`* * * * * php /path/artisan schedule:run` di server.

## Deployment

Panduan deploy ke Vercel + MySQL eksternal ada di [DEPLOY-VERCEL.md](DEPLOY-VERCEL.md).

## Kredit foto

Foto contoh produk berasal dari Wikimedia Commons dengan lisensi Creative
Commons. Daftar lengkap ada di [IMAGE-CREDITS.md](IMAGE-CREDITS.md) dan halaman
`/kredit-foto`. Ganti dengan foto asli produk sebelum produksi.
