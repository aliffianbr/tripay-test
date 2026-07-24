# TriPay e-Commerce Technical Test

Aplikasi e-commerce sederhana untuk kebutuhan Technical Test TriPay dengan integrasi payment gateway sandbox.

## Pengembang

**Nama:** Aliffian Akbar Hariyanto

## Tech Stack

- **Backend:** Laravel 13 (PHP 8.3+)
- **Frontend:** Vue 3 + Inertia.js
- **Styling:** Tailwind CSS 4
- **Database:** MySQL
- **Payment Gateway:** TriPay Sandbox API

## Fitur

- Katalog produk untuk pembeli
- Checkout dengan pemilihan metode pembayaran TriPay
- CRUD produk (admin)
- Daftar invoice / log transaksi
- Cek status transaksi real-time dari TriPay (tombol **Cek Status** di halaman invoice)
- Dashboard layout dengan switcher mode Pembeli / Admin

## Persyaratan

- PHP >= 8.3
- Composer
- Node.js >= 18
- MySQL >= 8
- Akun TriPay Sandbox ([tripay.co.id](https://tripay.co.id))

## Instalasi Lokal

### 1. Clone & install dependencies

```bash
composer install
npm install
```

### 2. Konfigurasi environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan sesuaikan konfigurasi database MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tripay_test
DB_USERNAME=root
DB_PASSWORD=
```

Tambahkan kredensial TriPay Sandbox:

```env
TRIPAY_API_KEY=your_api_key
TRIPAY_PRIVATE_KEY=your_private_key
TRIPAY_MERCHANT_CODE=your_merchant_code
```

### 3. Buat database & jalankan migration

Buat database MySQL bernama `tripay_test`, lalu jalankan:

```bash
php artisan migrate --seed
```

Perintah di atas akan membuat tabel dan mengisi 5 data produk dummy.

### 4. Jalankan aplikasi

Terminal 1 — Laravel server:

```bash
php artisan serve
```

Terminal 2 — Vite dev server:

```bash
npm run dev
```

Buka browser: [http://localhost:8000](http://localhost:8000)

## Struktur Route

| Route | Keterangan |
|-------|------------|
| `/` | Katalog toko (pembeli) |
| `/invoices` | Invoice saya (pembeli) |
| `POST /invoices/{reference}/check-status` | Cek & sinkronkan status transaksi dari TriPay |
| `/admin/products` | CRUD produk (admin) |
| `/admin/invoices` | Log invoice (admin) |

## Struktur Penting

```
app/
├── Http/Controllers/
│   ├── ProductController.php
│   ├── ShopController.php
│   └── InvoiceController.php
├── Models/
│   ├── Product.php
│   └── Invoice.php
└── Services/
    └── TripayService.php

resources/js/
├── Layouts/DashboardLayout.vue
├── Components/Modal.vue
└── pages/
    ├── Shop/Index.vue
    ├── Products/Index.vue
    └── Invoices/Index.vue
```

## TriPay Integration

Service `TripayService` menangani:

- `GET /merchant/payment-channel` — daftar metode pembayaran
- `POST /transaction/create` — buat transaksi baru
- `GET /transaction/detail?reference=` — ambil detail & status transaksi terbaru

Signature HMAC-SHA256:

```php
hash_hmac('sha256', $merchant_code . $merchant_ref . $amount, $private_key);
```

### Cek Status Transaksi

Di halaman **Invoice Saya** (`/invoices`) dan **Log Invoice** (`/admin/invoices`), setiap baris invoice memiliki tombol **Cek Status**. Tombol ini memanggil route `POST /invoices/{reference}/check-status`, mengambil status terbaru dari TriPay (mis. `PAID`, `UNPAID`, `EXPIRED`), lalu memperbarui kolom `raw_response` di database lokal.

## License

MIT
