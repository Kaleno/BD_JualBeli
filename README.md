# BD_JualBeli (KasToko Web)

Tugas Basis Data — aplikasi POS & inventaris toko (Laravel + MySQL).

## Fitur
- Auth dengan 2 role: `admin` dan `owner`
- CRUD kategori & produk
- Mutasi stok (trigger MySQL)
- Kasir / transaksi penjualan (`DB::transaction` + trigger stok)
- Laporan penjualan (MySQL VIEW)
- Dashboard ringkas

## Setup (Laragon)
```bash
composer install
copy .env.example .env
php artisan key:generate
```

Atur `.env` ke database MySQL, contoh:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kastoko
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
php artisan serve
```

## Akun default
| Role  | Email           | Password |
|-------|-----------------|----------|
| Admin | admin@toko.com  | password |
| Owner | owner@toko.com  | password |
