# PROJECT PROGRESS — DAPUR SELARAS RASA

**Terakhir diperbarui:** 9 Desember 2026
**Laravel:** 12.75.0 · **PHP:** 8.2.12 · **Database:** MySQL `dapur_selaras_rasa`
**Status keseluruhan:** SELESAI — READY FOR DEPLOYMENT

---

## 1. HASIL AUDIT AWAL (STAGE 0 — DONE)

### 1.1 Kondisi aktual yang diverifikasi

| Area | Temuan |
|---|---|
| Framework | Laravel 12.75.0, PHP 8.2.12, timezone `Asia/Jakarta`, locale `id` |
| Database | 41 tabel fisik; **33 tabel bisnis**; 8 infrastruktur/tooling; **36 migration Ran**, 0 Pending |
| Migration final | `2026_12_07_201835_align_phase_one_final_database_rules.php` sudah menambahkan `orders.payment_method`, `orders.payment_due_at`, `voucher_usages.released_at`, `daily_capacities.capacity_max` nullable, `vouchers.per_customer_limit` default 1 |
| Data | 2 users, 1 customer, 1 admin, 6 kategori, 12 produk, 12 varian, 3 area, 2 voucher, 1 rekening, 4 settings; tabel transaksi kosong |
| Model | 33 model tersedia; relasi & cast dasar sudah ada; beberapa scope/helper belum ada |
| Routes | Hanya `/` → `welcome`; belum ada route bisnis |
| Controller | Hanya `Controller.php` dasar |
| Middleware/Policy/FormRequest | Belum ada |
| Service | Belum ada |
| Seeder | 8 seeder berjalan; data master terisi |
| Views | Hanya `welcome.blade.php` |
| Frontend build | Node/npm **tidak tersedia** di environment → memakai CSS/JS lokal tanpa build step |
| Storage link | Belum dibuat |
| Tests | Hanya contoh bawaan |

### 1.2 Kesimpulan posisi terakhir

Pekerjaan berhenti di **akhir Phase 1 (desain database + model + seeder)**. Belum ada implementasi aplikasi (auth, katalog, checkout, dashboard, service bisnis, UI, tests). Pekerjaan dilanjutkan dari titik ini tanpa mengulang database.

### 1.3 Aturan yang dipatuhi

- Tidak menjalankan `migrate:fresh`, `migrate:refresh`, `migrate:reset`, `migrate:rollback`, truncate, atau drop database/tabel.
- Tidak mengubah migration lama yang sudah Ran.
- Tidak mengubah SRS/SDD/PRD.
- Tidak menghapus/mengganti data seeder yang sudah ada.
- Perubahan database (jika ada) hanya additive.

---

## 2. ROADMAP & STATUS

| Stage | Cakupan | Status |
|---|---|---|
| 0 | Audit project, roadmap, progress file | DONE |
| 1 | Fondasi: config, helper, services inti, middleware, policy, routes, model enhancement | DONE |
| 2 | Autentikasi & otorisasi (register/login/logout/aktif/role) | DONE |
| 3 | Design system + layout publik/pelanggan/admin | DONE |
| 4 | Halaman publik (home, katalog, detail, promo, galeri, FAQ, testimoni, kontak) | DONE |
| 5 | Pelanggan: dashboard, profil, alamat, wishlist, notifikasi | DONE |
| 6 | Keranjang, checkout, kapasitas, voucher, pembuatan order | DONE |
| 7 | Pembayaran, verifikasi admin, invoice, pembatalan, auto-cancel | DONE |
| 8 | Custom order + upload referensi + penawaran + konversi | DONE |
| 9 | Dashboard admin + CRUD master data + pesanan + laporan + audit | DONE |
| 10 | Testing (auth, produk, order, kapasitas, voucher, pembayaran, keamanan) | DONE |
| 11 | Optimasi, keamanan, deployment docs | DONE |

---

## 3. KEPUTUSAN TEKNIS (di luar aturan bisnis final)

| No | Keputusan | Alasan |
|---|---|---|
| T1 | Frontend Blade + CSS lokal (`public/css/app.css`) + JS lokal; tidak memakai Vite build | Node/npm tidak tersedia; aplikasi harus langsung berjalan. `package.json` tetap dipertahankan untuk masa depan |
| T2 | Upload gambar publik ke disk `public`; bukti bayar & file custom ke disk `local` (privat) dan disajikan lewat route ber-otorisasi | Keamanan file (SDD NFR-SEC-04) |
| T3 | Satu ulasan per order (5A), ditampilkan sebagai "Ulasan Pesanan" pada halaman produk yang bersangkutan | Q6 belum diputuskan; opsi ini tidak mengubah skema dan tidak mengarang rating per produk |
| T4 | Custom order yang disetujui dikonversi menjadi order dengan total = `offer_price`; konversi meminta metode pengiriman & pembayaran | FR-CUS-05; detail pengiriman tidak diatur dokumen. Kapasitas kategori tidak dipotong karena custom order tidak memiliki `category_id` (lihat risiko R1) |
| T5 | Pembayaran COD tidak memakai upload bukti; admin mencatat pelunasan COD | FR-PAY-02; Q8 mengecualikan COD dari auto-cancel |
| T6 | Status custom order: `menunggu_penawaran`, `penawaran_dikirim`, `disetujui`, `ditolak`, `dibatalkan` | Tidak ada enum di DB; nilai string, tidak mengubah skema |

---

## 4. RISIKO YANG DICATAT

| No | Risiko | Penanganan |
|---|---|---|
| R1 | Custom order tidak punya `category_id`, sehingga kapasitas per kategori tidak dapat dipotong saat konversi | Dicatat sebagai keterbatasan MVP; perlu keputusan bisnis bila custom order harus memotong kapasitas kategori tertentu |
| R2 | Q6 (tampilan ulasan) masih terbuka | Implementasi memakai label "Ulasan Pesanan"; mudah diubah |
| R3 | Q7 (angka kapasitas aktual) belum final | Seeder lama berisi angka demo; admin dapat mengubah lewat menu kapasitas |
| R4 | Refund manual tidak terstruktur | Sesuai Q4: alasan batal dicatat, refund di luar sistem |
| R5 | Node/npm tidak ada | CSS/JS lokal; tidak ada build step |

---

## 5. CATATAN PERUBAHAN FILE

Bagian ini diperbarui setiap stage selesai.

### 5.1 Stage 1–9 — Implementasi aplikasi (DONE)

- **Fondasi:** `config/shop.php`, `app/Support/helpers.php` (autoload via Composer `files`),
  semua service bisnis (`SettingService`, `AuditLogService`, `NotificationService`,
  `FileService`, `CapacityService`, `VoucherService`, `PricingService`,
  `OrderStatusService`, `CheckoutService`, `PaymentVerificationService`,
  `CustomOrderService`, `CartService`), middleware role/aktif, policy, dan 31 Form Request.
- **Routing:** 140 route (publik, auth, pelanggan, admin, berkas privat) —
  `route:list --except-vendor` bersih.
- **UI:** design system `public/css/app.css` + `public/js/app.js`; layout publik,
  auth, pelanggan, admin, print, dan error; seluruh view yang direferensikan
  controller tersedia dan lolos `view:cache` tanpa error compile.
- **Error pages:** `layouts/error.blade.php` + `errors/403,404,419,500,503`
  (DB-safe, tanpa query database).
- **Storage:** `storage:link` dibuat. Gambar publik di `storage/app/public`;
  bukti bayar & file custom order di `storage/app/private` dan hanya disajikan
  lewat route ber-otorisasi.

### 5.2 Stage 10 — Testing (DONE)

- Database tes terpisah: MySQL `dapur_selaras_rasa_test` (bukan database utama).
- `phpunit.xml` diarahkan ke database tes; `.env.testing` lokal (array
  cache/session, sync queue, array mail).
- Basis tes: `tests/Feature/FeatureTestCase.php` (`DatabaseTransactions`) dan
  `tests/Feature/Concerns/BuildsShopData.php`.
- Suite fitur: autentikasi/otorisasi, halaman publik, keranjang + checkout
  (kapasitas, voucher, DP/COD, ongkir), pembayaran + verifikasi/reject + COD,
  custom order (upload, penawaran, respons, konversi, pembatalan), resolusi
  kapasitas, transisi status, dan CRUD admin (kategori, voucher, tanggal libur,
  pengaturan).
- **Hasil akhir: 69 tes lulus, 205 assertion, 0 gagal** (`php artisan test`).
- Smoke test HTTP lokal: seluruh halaman publik, pelanggan, dan admin
  mengembalikan **200** menggunakan akun seeder (kredensial tidak dicetak).

### 5.3 Stage 11 — Optimasi, keamanan, deployment docs (DONE)

- **Review keamanan:** route pelanggan/admin dilindungi middleware
  `auth`, `active`, `customer`/`admin`; resource milik pelanggan (order, alamat,
  pembayaran, custom order, notifikasi, keranjang, wishlist) memakai policy
  kepemilikan atau query ber-scope; berkas privat memakai policy; tidak ada
  pemakaian `$request->all()` untuk create/update; upload divalidasi
  tipe/ukuran dan disimpan di disk privat; rate limiter aktif untuk
  login/registrasi/upload.
- **Review performa:** relasi list/dashboard di-eager-load; index database
  tersedia untuk kolom filter utama (`orders.customer_id+status`,
  `orders.event_date+status`, `payments.order_id+stage`, `custom_orders.customer_id+status`,
  `notifications.user_id+read_at`, `daily_capacities.date+category_id`, dsb.).
- **Dokumentasi deployment:** `DEPLOYMENT.md` (prasyarat, instalasi, `.env`
  produksi, migration additive, storage & permission, scheduler, Nginx,
  backup, testing, checklist keamanan).
- **Tidak ada** `migrate:fresh/refresh/reset/rollback`, truncate, atau drop
  selama pengerjaan; migration lama tidak diubah.

### 5.4 Langkah berikutnya (butuh approval)

Deployment nyata, pembuatan kredensial/domain produksi, dan upload data sensitif
**belum dilakukan** dan menunggu persetujuan. Gunakan `DEPLOYMENT.md` sebagai
panduan; jangan menjalankan seeder demo (`CustomerDemoSeeder`) di produksi.

### 5.5 Stage 12 - Restyle UI (DONE, gambar produk tertunda)

- Tema baru terinspirasi referensi food & beverage: palet espresso/terakota/
  saffron/krem, tipografi Fraunces (display) + Manrope (body) via Google Fonts.
- Diterapkan pada layout publik, pelanggan, admin, autentikasi, dan halaman
  error: header/hero/footer gelap editorial, kartu produk hangat, sidebar
  espresso, tabel, tombol, badge, dan kartu statistik.
- Hero beranda otomatis memakai gambar banner; bila kosong, memakai gambar
  produk pertama; bila keduanya kosong, tampil placeholder bertema.
- Verifikasi ulang: `php artisan view:cache` sukses, `php artisan test`
  **69 lulus / 205 assertion**, smoke HTTP `/`, `/produk`, `/masuk`,
  `/up` mengembalikan 200, tanpa error konsol.
- **Gambar 12 produk belum dibuat** (dipilih ditunda). Saat dilanjutkan:
  simpan ke disk `public` lalu tambahkan baris `product_images`
  (`is_primary = 1`) untuk produk 1-12.
