# Deploy Dapur Selaras Rasa ke Vercel

> **Status: sudah live → https://dapur-selaras-rasa.vercel.app**
> (project Vercel `dapur-selaras-rasa`, scope tim `dimas-54d1`)
>
> Deploy saat ini memakai **SQLite yang ikut di dalam image**
> (`database/prod.sqlite`, sudah terisi migrasi + seeder). Artinya:
> - Semua halaman publik, login, admin panel, dan checkout **berjalan**.
> - Data yang ditulis (pesanan, user baru, upload bukti bayar) **hilang saat
>   container di-restart / deploy ulang**, karena filesystem Vercel sementara.
> - Untuk data permanen, ganti ke MySQL eksternal: isi `DB_CONNECTION=mysql`
>   dkk. di Environment Variables lalu redeploy (lihat langkah 1 & 5 di bawah).
>
> Perintah deploy ulang: `npx vercel deploy --prod --scope dimas-54d1`
> (build container ±2-3 menit).
>
> **Auto-deploy aktif:** setiap `git push` ke `main` dideploy otomatis oleh
> GitHub Actions (`.github/workflows/deploy-vercel.yml`, secret `VERCEL_TOKEN`).
> Pantau di tab **Actions** repo, build ±40 detik–3 menit.


Panduan ini memakai **Docker + FrankenPHP** (cara resmi Vercel untuk Laravel).
Konfigurasi yang sudah disiapkan: `Dockerfile`, `Caddyfile`, `vercel.json`,
`.dockerignore`.

> **Penting sebelum mulai**
> - Vercel **tidak menyediakan MySQL**. Aplikasi ini butuh database MySQL
>   eksternal yang bisa diakses dari internet.
> - File upload (gambar produk, bukti bayar, lampiran custom order) **tidak
>   permanen** di Vercel karena filesystem container bersifat sementara.
>   Untuk produksi, pindahkan upload ke object storage (S3/Cloudflare R2/
>   Vercel Blob) dan ubah `config/filesystems.php`.
> - Plan Hobby Vercel ditujukan untuk penggunaan **non-komersial**. Untuk
>   website bisnis catering, gunakan Vercel Pro.
> - Jangan pernah commit `.env`, `.env.testing`, atau file berisi password.

---

## 1. Siapkan database MySQL eksternal

Pilih salah satu:

| Pilihan | Cocok untuk | Catatan |
|---|---|---|
| **Railway MySQL** | Demo/produksi kecil | Berbayar mulai ±$5, ada public TCP proxy |
| **Aiven for MySQL (free)** | Demo | Wajib SSL/TLS, sediakan CA certificate |
| **TiDB Cloud Serverless (free)** | Demo | MySQL-compatible, wajib TLS |
| **db4free.net** | Demo cepat | Gratis, tanpa TLS, kurang andal untuk produksi |

Catat: `host`, `port`, `database`, `username`, `password`.
Jika penyedia mewajibkan CA certificate, simpan file CA ke
`docker/certs/ca.pem` (sertifikat publik, aman di-commit) lalu set
`MYSQL_ATTR_SSL_CA=/app/docker/certs/ca.pem` di Vercel.

---

## 2. Siapkan APP_KEY

Jalankan di komputer (dari folder proyek):

```powershell
& C:\xampp\php\php.exe artisan key:generate --show
```

Simpan hasilnya (contoh bentuk: `base64:xxxxxxxx...`). Ini dipakai sebagai
`APP_KEY` di Vercel. Jangan pakai ulang key dari `.env` lokal untuk produksi.

---

## 3. Upload proyek ke GitHub

Repositori belum ada. Buat repositori kosong di
<https://github.com/new>:

- Repository name: `dapur-selaras-rasa`
- Visibility: **Public** (atau Private, keduanya bisa diimpor Vercel)
- **Jangan** centang "Add a README file"

Lalu dari folder proyek:

```powershell
git init
git add .
git commit -m "Dapur Selaras Rasa - Laravel app"
git branch -M main
git remote add origin https://github.com/dihhmasahh-collab/dapur-selaras-rasa.git
git push -u origin main
```

Saat `git push`, Git Credential Manager akan membuka browser untuk login
GitHub. Setelah login, push berjalan otomatis.

> `.env`, `.env.testing`, `migrations-audit.zip`, dan folder `vendor`
> sudah dikecualikan oleh `.gitignore`.

---

## 4. Impor repositori di Vercel

1. Buka <https://vercel.com/new>.
2. Pilih **Import Git Repository** → izinkan akses ke GitHub bila diminta.
3. Pilih repo `dapur-selaras-rasa`.
4. Root Directory: `.` (default).
5. Framework Preset: biarkan **Other/Container**; Vercel mendeteksi
   `Dockerfile` di root dan memakai preset Container.
6. Tambahkan Environment Variables (bagian berikut) sebelum klik **Deploy**.

---

## 5. Environment Variables di Vercel

Tambahkan di **Project → Settings → Environment Variables** (Production dan
Preview):

```dotenv
APP_NAME="Dapur Selaras Rasa"
APP_ENV=production
APP_KEY=base64:ISI_HASIL_KEY_GENERATE
APP_DEBUG=false
APP_URL=https://nama-project.vercel.app
APP_LOCALE=id
APP_FAKER_LOCALE=id_ID
APP_FALLBACK_LOCALE=id

LOG_CHANNEL=stderr
LOG_LEVEL=info

DB_CONNECTION=mysql
DB_HOST=HOST_DATABASE
DB_PORT=3306
DB_DATABASE=NAMA_DATABASE
DB_USERNAME=USER_DATABASE
DB_PASSWORD=PASSWORD_DATABASE
# MYSQL_ATTR_SSL_CA=/app/docker/certs/ca.pem

SESSION_DRIVER=cookie
SESSION_SECURE_COOKIE=true
CACHE_STORE=array
QUEUE_CONNECTION=sync
FILESYSTEM_DISK=local
MAIL_MAILER=log
```

Catatan:
- `APP_URL` boleh diisi setelah deploy pertama; setelah diubah, **Redeploy**.
- `SESSION_DRIVER=cookie` membuat login tetap jalan tanpa tabel session.
- `CACHE_STORE=array` dan `QUEUE_CONNECTION=sync` menghindari kebutuhan Redis.
- Jangan set `APP_DEBUG=true` di produksi.

Klik **Deploy**. Build pertama akan meng-install Composer dependency dan
membuat image FrankenPHP.

---

## 6. Migrasi dan data awal

Vercel **tidak menjalankan migrasi otomatis**. Karena itu migrasi dijalankan
dari komputer Anda **terhadap database eksternal** (bukan database XAMPP lokal).

Cara aman: buat file `.env.production` di folder proyek (file ini sudah
di-*ignore* Git, jadi password tidak akan ter-upload). Isinya hanya kredensial
database produksi:

```dotenv
APP_ENV=production
APP_KEY=base64:ISI_HASIL_KEY_GENERATE_DI_LANGKAH_2
APP_DEBUG=false
APP_URL=https://nama-project.vercel.app

DB_CONNECTION=mysql
DB_HOST=HOST_DATABASE
DB_PORT=3306
DB_DATABASE=NAMA_DATABASE
DB_USERNAME=USER_DATABASE
DB_PASSWORD=PASSWORD_DATABASE

INITIAL_ADMIN_NAME="Admin Dapur"
INITIAL_ADMIN_EMAIL="admin@example.com"
INITIAL_ADMIN_PASSWORD="GANTI_DENGAN_PASSWORD_KUAT_MIN_12"
```

Lalu jalankan (perhatikan `--env=production`, sehingga Laravel membaca
`.env.production` dan **tidak menyentuh database lokal**):

```powershell
& C:\xampp\php\php.exe artisan config:clear
& C:\xampp\php\php.exe artisan migrate --force --env=production
& C:\xampp\php\php.exe artisan db:seed --class=AdminUserSeeder --force --env=production
& C:\xampp\php\php.exe artisan db:seed --class=SettingSeeder --force --env=production
& C:\xampp\php\php.exe artisan db:seed --class=CategorySeeder --force --env=production
& C:\xampp\php\php.exe artisan db:seed --class=ProductSeeder --force --env=production
& C:\xampp\php\php.exe artisan db:seed --class=DeliveryAreaSeeder --force --env=production
& C:\xampp\php\php.exe artisan db:seed --class=VoucherSeeder --force --env=production
& C:\xampp\php\php.exe artisan db:seed --class=BankAccountSeeder --force --env=production
```

**Jangan** menjalankan `DatabaseSeeder` di produksi karena termasuk
`CustomerDemoSeeder` (akun demo). Ganti email/password admin dengan milik Anda.
Setelah selesai, file `.env.production` boleh dihapus dari komputer.

Setelah itu buka:

- `https://nama-project.vercel.app/`
- `https://nama-project.vercel.app/up` (health check)
- `https://nama-project.vercel.app/masuk`

---

## 7. Setelah deploy

### Auto-deploy dari GitHub (pilih salah satu)

**A. GitHub Actions (sudah terpasang, tinggal 1 secret)**

Workflow `.github/workflows/deploy-vercel.yml` jalan tiap push ke `main`.
Yang perlu dilakukan sekali saja:

1. Buka <https://vercel.com/account/tokens> → **Create Token**
   (scope: team `Dimas`/`dimas-54d1`, expiration bebas).
2. Salin token, tambahkan sebagai secret repo:
   ```powershell
   gh secret set VERCEL_TOKEN --repo dihhmasahh-collab/dapur-selaras-rasa
   ```
   (atau lewat GitHub → Settings → Secrets and variables → Actions →
   New repository secret, nama `VERCEL_TOKEN`).
3. Push apa saja ke `main`. Cek progres di tab **Actions** → *Deploy ke Vercel*.

Selama secret belum ada, workflow hanya dilewati tanpa error.

**B. Integrasi Git bawaan Vercel (butuh klik dashboard sekali)**

Vercel CLI menolak `vercel git connect` sampai akun Vercel punya GitHub login
connection:
<https://vercel.com/account/settings/connections> → **Connect GitHub**.
Setelah itu jalankan:

```powershell
npx vercel git connect --scope dimas-54d1
```

Hasilnya: push → deploy otomatis, plus preview deployment untuk Pull Request.

- Setiap `git push` ke `main` akan otomatis deploy ulang.
- Cek log runtime di **Vercel → Project → Logs**.
- Untuk mengubah env, edit di dashboard lalu **Redeploy**.

---

## 8. Batasan yang perlu diketahui

| Fitur | Di Vercel |
|---|---|
| Baca katalog, halaman publik | Berjalan |
| Login/registrasi | Berjalan dengan `SESSION_DRIVER=cookie` |
| Checkout, pesanan, pembayaran | Berjalan selama database eksternal aktif |
| Upload gambar/bukti bayar | **Hilang saat container restart** |
| Scheduler/queue | Perlu Vercel Cron/Queues, tidak otomatis |
| File `.env` | Tidak dipakai; gunakan Environment Variables |

Untuk produksi jangka panjang, dua pekerjaan lanjutan yang disarankan:

1. **Object storage** (Cloudflare R2 / S3 / Vercel Blob) untuk semua upload,
   lalu ubah `asset('storage/...')` menjadi URL dari disk tersebut.
2. **Antrian & scheduler** ke driver eksternal (database/Redis) + Vercel Cron.

Kalau ingin lebih sederhana dan upload tetap permanen, shared hosting PHP
dengan MySQL (mis. Niagahoster/Rumahweb/Domainesia) adalah pilihan yang lebih
sedikit perubahan.

---

## 9. Troubleshooting

| Gejala | Penyebab | Solusi |
|---|---|---|
| Build gagal di tahap `composer install` | `composer.lock` tidak cocok dengan `composer.json` | Jalankan `composer update --lock` lokal, commit, push |
| Halaman 502 | Container tidak mendengar `PORT` | Pastikan `Caddyfile` masih memakai `:{$PORT:80}` |
| "No application encryption key has been specified" | `APP_KEY` belum diisi | Tambahkan di Environment Variables, lalu **Redeploy** |
| "could not find driver" / koneksi DB gagal | Ekstensi atau kredensial salah | `pdo_mysql` sudah di-install di `Dockerfile`; cek ulang host/port/user/password (banyak penyedia butuh SSL) |
| Tabel tidak ditemukan (`1146`) | Migrasi belum dijalankan | Ulangi langkah 6 terhadap database eksternal |
| Login berhasil lalu logout sendiri | Cookie tidak terkirim | Set `APP_URL` sesuai domain asli dan `SESSION_SECURE_COOKIE=true`, lalu Redeploy |
| Gambar tidak tampil | File upload hilang setelah restart | Ini keterbatasan Vercel; lihat bagian 8 |

### Kalau build Docker gagal terus

Alternatif tanpa Docker: hapus `Dockerfile`, `Caddyfile`, `vercel.json`, lalu
deploy ke shared hosting / Railway / Render. Panduan umum ada di
`DEPLOYMENT.md`.

---

## 10. Status produksi saat ini (diperbarui)

Ringkasan konfigurasi yang sedang aktif di Vercel:

| Komponen | Nilai |
|---|---|
| URL publik | `https://dapur-selaras-rasa.vercel.app` |
| Login admin | `/admin/masuk` (halaman khusus admin) |
| Login pelanggan | `/masuk` |
| Lupa password | `/lupa-password` → tautan email → `/reset-password/{token}` |
| Database | MySQL online di **freedb.tech** (`sql.freedb.tech:3306`) |
| TLS database | CA cert di `docker/certs/ca.pem`, env `MYSQL_ATTR_SSL_CA=/app/docker/certs/ca.pem` |
| Migrasi + seed | dijalankan dari komputer lewat `scripts/prod-db.sh` |

### Environment Variables Vercel yang terpasang

```
DB_CONNECTION=mysql
DB_HOST=sql.freedb.tech
DB_PORT=3306
DB_DATABASE=freedb_eAwaLHEB
DB_USERNAME=u_b6xNvJ
DB_PASSWORD=<rahasia>
MYSQL_ATTR_SSL_CA=/app/docker/certs/ca.pem
```

Nilai rahasia tidak ditulis di dokumen ini. Simpan di
`.local-notes/DEPLOY-NOTES-PRIVATE.md` (di-ignore Git).

### Script bantu

```bash
bash scripts/prod-db.sh test        # cek koneksi MySQL online
bash scripts/prod-db.sh migrate     # jalankan migrasi
bash scripts/prod-db.sh seed        # isi data katalog + admin
bash scripts/prod-db.sh seed-admin  # hanya akun admin
bash scripts/vercel-env-push.sh     # kirim env DB_* / MAIL_* ke Vercel
```

### Belum selesai (besok dilanjutkan)

Pengiriman email lupa password butuh SMTP. Sampai `MAIL_*` diisi, tautan reset
hanya ditulis ke log Vercel (mailer `log`). Yang perlu ditambahkan:

```
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com        # atau smtp-relay.brevo.com
MAIL_PORT=587
MAIL_USERNAME=<akun pengirim>
MAIL_PASSWORD=<app password / smtp key>
MAIL_FROM_ADDRESS=<alamat pengirim terverifikasi>
MAIL_FROM_NAME="Dapur Selaras Rasa"
```

Setelah ditempel: `bash scripts/vercel-env-push.sh --deploy`, lalu uji
`POST /lupa-password` dengan email admin.

### Catatan penting

- Paket gratis freedb.tech menghapus database **30 hari** setelah dibuat.
  Untuk permanen perlu paket Pro ($5/bln, host `pro.freedb.tech`) — cukup
  ganti env `DB_HOST` lalu deploy ulang.
- Upload gambar/bukti bayar masih hilang saat redeploy (filesystem container
  sementara). Perlu object storage (S3 / Cloudflare R2 / Vercel Blob).
