# Mahreen Ecommerce

Mahreen adalah fondasi ecommerce full-stack Laravel untuk brand footwear wanita dengan customer storefront, authentication, role `CUSTOMER` dan `ADMIN`, Tailwind CSS, MariaDB, dan Filament Admin.

## Tech Stack

- Laravel 13
- MariaDB dengan driver Laravel `mysql`
- Blade template untuk customer frontend
- Tailwind CSS untuk styling
- Laravel Breeze untuk authentication customer
- Filament Admin untuk dashboard admin

## Requirement

- PHP 8.3+
- Composer
- Node.js dan npm
- MariaDB atau MySQL
- PHP extensions umum Laravel, termasuk `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, dan `zip`

Untuk Laragon, project ini sudah memakai PHP CLI `C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe`. Extension `zip` dibutuhkan oleh dependency Filament.

## Install

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Di Laragon Windows, jika `php` atau `composer` belum ada di PATH:

```powershell
& 'C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' 'C:\laragon\bin\composer\composer.phar' install
```

## Setup .env

Contoh konfigurasi MariaDB:

```env
APP_NAME=Mahreen
APP_URL=http://mahreen-ecommerce.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mahreen_ecommerce
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan akun MariaDB lokal.

## Setup Database MariaDB

Buat database kosong:

```sql
CREATE DATABASE mahreen_ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Lalu jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Seeder membuat akun awal:

- Admin: `admin@mahreen.test` / `password`
- Customer: `customer@mahreen.test` / `password`

## Menjalankan Project

Terminal 1:

```bash
php artisan serve
```

Terminal 2:

```bash
npm run dev
```

Atau build asset production:

```bash
npm run build
```

URL utama:

- Storefront: `http://127.0.0.1:8000`
- Customer login: `http://127.0.0.1:8000/login`
- Customer dashboard: `http://127.0.0.1:8000/dashboard`
- Filament admin: `http://127.0.0.1:8000/admin`

Hanya user dengan role `ADMIN` yang dapat mengakses Filament.

## Payment Gateway

Checkout mendukung metode `payment_gateway` lewat `App\Services\PaymentService`. Saat ini service masih menggunakan placeholder Midtrans atau Xendit dan akan membuat `payment_reference` serta redirect customer ke halaman dummy payment.

Konfigurasi dasar:

```env
PAYMENT_GATEWAY=midtrans
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
```

Nilai `PAYMENT_GATEWAY` dapat diganti ke `xendit` jika ingin memakai placeholder Xendit. Konfigurasi lengkap ada di `config/payment.php`.

Untuk mengaktifkan payment gateway asli:

1. Install SDK resmi provider, misalnya Midtrans Snap atau Xendit PHP SDK.
2. Isi credential production atau sandbox di `.env`.
3. Update `PaymentService::createPayment()` agar memanggil API provider dan mengembalikan `reference` serta `payment_url` asli.
4. Tambahkan webhook/callback route untuk menerima status pembayaran dari provider.
5. Saat callback valid, update `orders.payment_status` menjadi `paid`, `failed`, atau `expired` sesuai status provider.
6. Jalankan `php artisan config:clear` setelah mengubah `.env`.

## Struktur Folder Penting

```text
app/
  Http/Controllers/Auth/     Authentication customer dari Breeze
  Models/User.php            Role CUSTOMER/ADMIN dan akses Filament
  Providers/Filament/        Konfigurasi panel admin Filament

database/
  migrations/                Schema database awal
  seeders/DatabaseSeeder.php Admin dan customer awal

resources/
  css/app.css                Tailwind layer dan komponen Mahreen
  js/app.js                  Bootstrap Alpine
  js/bootstrap.js            Setup Axios
  views/
    layouts/storefront.blade.php Layout utama customer storefront
    layouts/app.blade.php        Layout area customer login
    auth/                        Login, register, reset password
    dashboard.blade.php          Dashboard customer
    welcome.blade.php            Homepage Mahreen

routes/
  web.php                   Storefront, dashboard, profile
  auth.php                  Route authentication Breeze
```

## Warna Brand

- Background: `#FAF7F2`
- Primary: `#C98F8F`
- Secondary: `#E8D8CC`
- Text: `#2B2623`
- Accent Gold: `#C7A76C`
- White: `#FFFFFF`

## Langkah Pengembangan Berikutnya

- Tambahkan model `Category`, `Product`, `ProductImage`, `Cart`, `Order`, dan `OrderItem`.
- Buat Filament Resource untuk produk, kategori, order, dan customer.
- Tambahkan katalog produk, detail produk, cart, checkout, dan payment flow.
- Tambahkan policy dan authorization untuk setiap resource admin.
