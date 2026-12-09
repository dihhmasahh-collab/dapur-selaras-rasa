# DEPLOYMENT — DAPUR SELARAS RASA

Panduan ini menjelaskan cara memasang, mengonfigurasi, dan merawat aplikasi
Dapur Selaras Rasa di server produksi. Ikuti urutannya; jangan melewati bagian
backup dan checklist keamanan.

- **Stack:** Laravel 12.75, PHP 8.2+, MySQL 8/MariaDB 10.6+
- **Frontend:** Blade + `public/css/app.css` + `public/js/app.js` (tanpa build Node/npm)
- **Dokumen aturan bisnis:** `PHASE-1-FINAL-BUSINESS-RULES.md`
- **Desain database:** `PHASE-1-FINAL-DATABASE-DESIGN.md`

---

## 1. Prasyarat Server

| Komponen | Keterangan |
|---|---|
| PHP | Minimal 8.2 (disarankan 8.2/8.3) |
| Ekstensi PHP | `openssl`, `pdo_mysql`, `mbstring`, `ctype`, `json`, `tokenizer`, `xml`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `session`, `pcre` |
| Database | MySQL 8 atau MariaDB 10.6+ |
| Web server | Nginx (disarankan) atau Apache |
| Composer | Composer 2 |

Tidak diperlukan Node.js/npm. Aset CSS/JS sudah tersedia di folder `public/`.

---

## 2. Struktur Penyimpanan File

| Jenis file | Disk | Lokasi fisik | Akses |
|---|---|---|---|
| Gambar produk, kategori, banner, galeri | `public` | `storage/app/public/...` | Publik melalui `public/storage` |
| Bukti pembayaran | `local` | `storage/app/private/payment-proofs/...` | Hanya route ber-otorisasi `/berkas/pembayaran/{payment}` |
| File referensi custom order | `local` | `storage/app/private/custom-order-files/{customer_id}/...` | Hanya route ber-otorisasi `/berkas/custom-order/{file}` |

> **Penting:** document root web server **wajib** diarahkan ke folder `public/`,
> bukan ke root project. Folder `storage/` tidak boleh dapat diakses langsung.

---

## 3. Langkah Deployment

### 3.1 Ambil kode & dependency

```bash
cd /var/www
# salin/clone project ke /var/www/dapur-selaras-rasa
cd dapur-selaras-rasa

composer install --no-dev --optimize-autoloader
```

### 3.2 Konfigurasi environment

```bash
cp .env.example .env
php artisan key:generate --force
```

Edit `.env` untuk produksi. Nilai minimum yang harus diisi:

```dotenv
APP_NAME="Dapur Selaras Rasa"
APP_ENV=production
APP_KEY=base64:...            # hasil key:generate
APP_DEBUG=false
APP_URL=https://domain-anda.com

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dapur_selaras_rasa
DB_USERNAME=dapur_user
DB_PASSWORD=password_kuat

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true     # aktifkan jika HTTPS
SESSION_LIFETIME=120

CACHE_STORE=database
QUEUE_CONNECTION=sync          # aplikasi tidak memakai job queue

MAIL_MAILER=smtp               # atau log bila email belum dikonfigurasi
MAIL_FROM_ADDRESS=noreply@domain-anda.com

LOG_CHANNEL=stack
LOG_LEVEL=warning
```

Catatan:

- `AppServiceProvider` memaksa skema URL `https` saat `APP_ENV=production`,
  jadi pastikan `APP_URL` memakai `https://`.
- Jika memakai `QUEUE_CONNECTION=database`, jalankan queue worker. Untuk versi
  ini tidak ada job yang di-dispatch, sehingga `sync` sudah cukup.

### 3.3 Siapkan database

```bash
# buat database & user (contoh, sesuaikan kredensial)
mysql -u root -p -e "CREATE DATABASE dapur_selaras_rasa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Jalankan migration:

```bash
php artisan migrate --force
```

- **Instalasi baru:** perintah di atas membuat seluruh tabel.
- **Database yang sudah berisi data:** perintah yang sama hanya menjalankan
  migration yang belum pernah dijalankan (additive). Aman.
- **DILARANG** menjalankan `migrate:fresh`, `migrate:refresh`,
  `migrate:reset`, `migrate:rollback`, truncate, atau drop tabel/database di
  server yang sudah berisi data.

### 3.4 Seed data awal (opsional, hanya instalasi baru)

Untuk instalasi baru, jalankan seeder master data tanpa data demo pelanggan:

```bash
php artisan db:seed --class=AdminUserSeeder --force
php artisan db:seed --class=SettingSeeder --force
php artisan db:seed --class=CategorySeeder --force
php artisan db:seed --class=ProductSeeder --force
php artisan db:seed --class=DeliveryAreaSeeder --force
php artisan db:seed --class=VoucherSeeder --force
php artisan db:seed --class=BankAccountSeeder --force
```

Seeder akun admin membaca kredensial dari `.env`:

```dotenv
INITIAL_ADMIN_NAME="Admin Dapur Selaras Rasa"
INITIAL_ADMIN_EMAIL=admin@domain-anda.com
INITIAL_ADMIN_PASSWORD="ganti-dengan-password-kuat-minimal-12-karakter"
```

`CustomerDemoSeeder` hanya untuk demo/development. **Jangan** dijalankan di
produksi.

> Jika database produksi sudah berisi data, **jangan** menjalankan seeder lagi
> karena dapat menduplikasi data master. Cukup jalankan migration.

### 3.5 Storage link & permission

```bash
php artisan storage:link
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache
```

Pastikan `storage/app/private` tetap privat dan tidak diekspos web server.

### 3.6 Optimasi produksi

```bash
php artisan optimize
```

Perintah ini menjalankan cache config, route, view, dan event. Setelah mengubah
`.env`, route, config, atau view di server:

```bash
php artisan optimize:clear
php artisan optimize
```

### 3.7 Scheduler (WAJIB)

Aplikasi memakai dua perintah terjadwal:

| Perintah | Jadwal | Fungsi |
|---|---|---|
| `orders:auto-cancel` | setiap 10 menit | Batalkan order `menunggu_pembayaran` yang melewati `payment_due_at` (bukan COD, belum ada bukti pending) |
| `capacity:recalculate` | setiap hari 01:00 | Rekonsiliasi `reserved_units` kapasitas harian dari order aktif |

Tambahkan cron untuk user web server:

```cron
* * * * * cd /var/www/dapur-selaras-rasa && php artisan schedule:run >> /dev/null 2>&1
```

Uji manual:

```bash
php artisan orders:auto-cancel
php artisan capacity:recalculate
```

### 3.8 Konfigurasi web server

**Nginx (contoh):**

```nginx
server {
    listen 80;
    server_name domain-anda.com;
    root /var/www/dapur-selaras-rasa/public;

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    client_max_body_size 6M; # bukti bayar maksimal 5 MB
}
```

**Apache:** aktifkan `mod_rewrite`, arahkan `DocumentRoot` ke `public/`, dan
izinkan `.htaccess` (`AllowOverride All`).

Aktifkan HTTPS (misalnya Certbot). Setelah HTTPS aktif, pastikan
`SESSION_SECURE_COOKIE=true`.

---

## 4. Verifikasi Setelah Deployment

```bash
php artisan about
php artisan migrate:status
php artisan route:list --except-vendor
```

Cek kesehatan aplikasi:

```
GET https://domain-anda.com/up
```

Uji manual minimal:

1. Halaman publik: beranda, katalog, detail produk, promo, galeri, FAQ,
   testimoni, kontak.
2. Registrasi pelanggan baru, login, logout.
3. Tambah ke keranjang → checkout → order dibuat.
4. Upload bukti bayar → login admin → verifikasi pembayaran.
5. Admin membuat kategori, voucher, tanggal libur; ubah pengaturan.
6. Custom order: pelanggan kirim → admin kirim penawaran → pelanggan setujui →
   konversi menjadi order.
7. Pastikan file bukti bayar hanya bisa dibuka pemilik order atau admin.

---

## 5. Pengaturan Operasional (Menu Admin)

Setelah login sebagai admin, lengkapi:

- **Pengaturan:** nama toko, tagline, deskripsi, WhatsApp, email, alamat,
  Instagram, jam operasional.
- **Pembayaran:** persentase DP (`payment.dp_percentage`, default 50% bila
  kosong) dan `cod_enabled`. COD **default nonaktif**; aktifkan hanya bila
  operasional siap.
- **Kapasitas:** angka default harian atau per kategori/tanggal.
- **Rekening bank:** isi dan aktifkan rekening tujuan transfer.
- **Tanggal libur:** blokir tanggal yang tidak bisa dipesan.
- **Voucher/promo/banner/galeri/FAQ/testimoni:** sesuaikan konten publik.

---

## 6. Backup & Restore

Backup rutin (database + file upload):

```bash
# database
mysqldump -u dapur_user -p --single-transaction --routines --triggers \
  dapur_selaras_rasa > backup-db-$(date +%F).sql

# file upload (gambar publik + bukti bayar/custom order privat)
tar -czf backup-storage-$(date +%F).tar.gz storage/app
```

Simpan backup di lokasi terpisah dari server. Uji restore secara berkala di
lingkungan non-produksi.

---

## 7. Maintenance

```bash
# mode maintenance
php artisan down --retry=60
php artisan up

# setelah update kode
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
php artisan storage:link
```

Jangan menghapus isi `storage/app/private` secara manual; file tersebut
direferensikan oleh data pembayaran dan custom order.

---

## 8. Testing (Lokal / CI)

Tes memakai database MySQL terpisah dan `DatabaseTransactions` (setiap tes
di-rollback), sehingga tidak menyentuh database produksi.

1. Buat database tes:

   ```sql
   CREATE DATABASE dapur_selaras_rasa_test
     CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Siapkan `.env.testing` **hanya di mesin lokal/CI** (jangan berisi kredensial
   produksi), lalu jalankan migration sekali:

   ```bash
   php artisan migrate --env=testing --force
   ```

3. Jalankan tes:

   ```bash
   php artisan test
   ```

Konfigurasi tes ada di `phpunit.xml` dan `.env.testing`. **Jangan** mengarahkan
`DB_DATABASE` tes ke database produksi. File `.env.testing` bersifat lokal dan
tidak boleh diunggah ke repository publik.

---

## 9. Checklist Keamanan Produksi

- [ ] `APP_ENV=production`, `APP_DEBUG=false`
- [ ] `APP_KEY` sudah dibuat dan dirahasiakan
- [ ] HTTPS aktif; `SESSION_SECURE_COOKIE=true`
- [ ] Document root web server = folder `public/`
- [ ] `storage/` dan `.env` tidak dapat diakses langsung dari browser
- [ ] Password admin awal sudah diganti; akun demo tidak dibuat
- [ ] Kredensial database memakai user khusus (bukan `root`)
- [ ] `storage/` dan `bootstrap/cache/` writable hanya oleh user web server
- [ ] Cron `schedule:run` berjalan
- [ ] Backup database + `storage/app` terjadwal
- [ ] `php artisan optimize` dijalankan setelah konfigurasi final
- [ ] Rate limit login/registrasi/upload aktif (bawaan aplikasi)
- [ ] Menu **Pengaturan** sudah diisi (kontak, rekening, COD, kapasitas)

---

## 10. Catatan Batasan Versi Ini

- Tidak ada integrasi payment gateway; pembayaran transfer diverifikasi manual
  oleh admin, COD dicatat pelunasannya oleh admin.
- Refund dilakukan di luar sistem; alasan pembatalan dicatat pada order.
- Custom order yang dikonversi tidak memotong kapasitas kategori karena tidak
  memiliki `category_id` (lihat risiko R1 di `PROJECT-PROGRESS.md`).
- Ulasan ditampilkan sebagai "Ulasan Pesanan" pada produk terkait (Q6 terbuka).
- Tidak memakai Vite/Node; aset disajikan langsung dari `public/`.
