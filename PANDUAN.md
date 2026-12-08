# Panduan INA BUKET

Website profil dan katalog untuk **Ina Buket**, flower atelier di Sesetan, Denpasar Selatan, Bali.
Dibangun dengan Laravel 12, Vite, dan CSS kustom (tanpa framework UI tambahan).

## Menjalankan secara lokal

Prasyarat: PHP 8.2+, Composer, Node.js 20+.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

Jalankan dua terminal:

```bash
# Terminal 1: server Laravel
php artisan serve

# Terminal 2: Vite (wajib agar CSS/JS dan auto-reload aktif)
npm run dev
```

Buka `http://127.0.0.1:8000`.

### Mode produksi

```bash
npm run build
php artisan optimize
```

Pastikan `APP_URL` di `.env` sudah sesuai domain produksi.

## Mengubah konten

Hampir semua konten terpusat di **`config/inabuket.php`**:

| Bagian | Keterangan |
| --- | --- |
| `brand` | Nama, lokasi, Instagram, tautan Google Maps area |
| `whatsapp` | Nomor WhatsApp dari `INA_BUKET_WHATSAPP` |
| `categories` | Kategori filter produk |
| `products` | Nama, deskripsi, kategori, foto, harga |
| `advantages` | Isi bagian "Why Ina Buket" |
| `steps` | Langkah cara pesan |
| `gallery` | Foto dan caption galeri |
| `testimonials` | Slot ulasan pelanggan |

Setelah mengubah file config saat config ter-cache, jalankan:

```bash
php artisan optimize:clear
```

## WhatsApp

Nomor ada di `.env`:

```env
INA_BUKET_WHATSAPP=6281234567890
```

Format internasional tanpa tanda `+` dan tanpa spasi. Nomor di atas adalah
**placeholder** agar tombol bisa diuji. Ganti dengan nomor resmi sebelum publikasi.

## Form pemesanan

Form berada di `http://127.0.0.1:8000/pesan` dan dapat diakses dari tombol
**Pesan Sekarang** di navbar, hero, kartu produk, serta CTA bagian bawah website.

Alurnya:

1. Pelanggan mengisi data dan detail desain.
2. Pesanan divalidasi lalu disimpan ke tabel `orders`.
3. Pelanggan diarahkan ke halaman sukses berisi kode pesanan dan tombol WhatsApp
   yang sudah terisi ringkasan pesanan.
4. Admin mengonfirmasi harga final dan jadwal melalui WhatsApp.

Form memakai proteksi CSRF, honeypot anti-bot, validasi server, dan pembatasan
10 kiriman per menit. Tidak ada pembayaran di website.

## Panel admin pesanan

Buka `http://127.0.0.1:8000/admin/pesanan`. Panel dilindungi HTTP Basic Auth.

Kredensial ada di `.env`:

```env
INA_BUKET_ADMIN_USER=admin
INA_BUKET_ADMIN_PASSWORD=password-yang-kuat
```

Ganti password bawaan sebelum publikasi. Jika `INA_BUKET_ADMIN_PASSWORD` kosong,
panel admin menolak akses (HTTP 503). Admin dapat mencari pesanan, memfilter status,
mengubah status, menghapus pesanan, dan membuka chat WhatsApp pelanggan.

Status pesanan: `baru`, `dikonfirmasi`, `diproses`, `selesai`, `dibatalkan`.

Setelah mengubah `.env`, jalankan `php artisan config:clear` (atau `optimize:clear`).

## Database

Project memakai SQLite (`database/database.sqlite`). Jalankan migrasi saat pertama
kali menyiapkan project atau setelah menambah migrasi baru:

```bash
php artisan migrate
```

Untuk produksi, backup file database secara berkala.

## Foto produk & galeri

Semua foto berada di `public/images/` dan saat ini merupakan **foto stok berlisensi
CC0/Public Domain**, bukan foto asli produk Ina Buket. Ganti dengan foto asli
menggunakan nama file yang sama agar tidak perlu mengubah kode:

- `hero-bouquet.jpg`: hero
- `about-atelier.jpg`: tentang kami
- `product-flower.jpg`
- `product-money.jpg`
- `product-snack.jpg`
- `product-graduation.jpg`
- `product-custom.jpg`
- `product-gift.jpg`

Rekomendasi: foto potret/landscape minimal 1200 px, rasio mengikuti wadah
(hero 4:5, produk 4:3.4, galeri bebas). Sumber foto tercatat di
`public/images/CREDITS.md`.

## Logo dan warna

File logo asli belum tersedia. Saat ini digunakan **wordmark sementara** berbentuk
SVG di `resources/views/partials/logo.blade.php` dan palet sementara
(dusty rose, hijau hutan, krem, emas) di `resources/css/app.css`.

Semua warna memakai CSS variable di bagian `:root` pada `resources/css/app.css`.
Setelah logo resmi diterima:

1. Simpan logo ke `public/images/`.
2. Ganti isi `partials/logo.blade.php` dengan tag `<img>` logo asli.
3. Sesuaikan nilai variable warna agar cocok dengan logo.

## Testimoni

Testimoni di website adalah **placeholder** dan sengaja diberi label.
Jangan menggantinya dengan ulasan fiktif. Isi `config/inabuket.php` hanya
setelah pelanggan memberi ulasan dan izin publikasi.

## Google Maps

Alamat yang tersedia hanya tingkat area (Sesetan, Denpasar Selatan). Karena itu
website tidak menampilkan embed titik lokasi, melainkan tautan pencarian area.
Tambahkan embed hanya jika alamat lengkap dan titik lokasi sudah terverifikasi.

## Auto-reload saat development

Konfigurasi VS Code sudah disiapkan di `.vscode/settings.json`
(`files.autoSave: afterDelay`, 500 ms). Selama `npm run dev` berjalan:

- Perubahan Blade/CSS/JS memicu refresh otomatis di browser (Laravel Vite plugin).
- Tidak perlu me-refresh manual atau restart `php artisan serve`.

## Struktur utama

```
app/Http/Controllers/HomeController.php     # menyiapkan data halaman utama
app/Http/Controllers/OrderController.php    # form, simpan pesanan, halaman sukses
app/Http/Controllers/Admin/OrderController.php # panel admin pesanan
app/Http/Requests/StoreOrderRequest.php     # validasi form pemesanan
app/Http/Middleware/EnsureAdmin.php         # HTTP Basic Auth admin
app/Models/Order.php                        # model pesanan
config/inabuket.php                         # seluruh konten website
resources/views/layouts/app.blade.php       # layout utama
resources/views/layouts/admin.blade.php     # layout panel admin
resources/views/order.blade.php             # halaman form pemesanan
resources/views/order-success.blade.php     # halaman setelah pesanan terkirim
resources/views/admin/orders/               # daftar & detail pesanan
resources/views/partials/                   # navbar, footer, modal, lightbox, section
resources/views/components/                 # section heading & kartu produk
resources/css/app.css                       # seluruh styling
resources/js/app.js                         # seluruh interaksi
database/migrations/                        # skema tabel pesanan
public/images/                              # foto (placeholder)
public/favicon.svg                          # ikon sementara
```

## Hasil pengujian

Pengujian browser otomatis (desktop 1440 px dan mobile 390 px) lulus
**41/41 pemeriksaan** untuk halaman utama: filter produk, modal detail, lightbox
(termasuk keyboard), menu mobile, smooth scroll, scroll reveal, back-to-top,
tautan WhatsApp/Instagram, gambar termuat, serta tidak ada error console atau
overflow horizontal.

Alur pemesanan dan panel admin diuji terpisah dan lulus **23/23 pemeriksaan**:
validasi form, ringkasan langsung, alamat pengiriman, penyimpanan pesanan,
halaman sukses (termasuk refresh), tautan WhatsApp, daftar admin, ubah status,
dan hapus pesanan dengan konfirmasi.

Screenshot dan laporan QA tersedia di folder `screenshots/`.
