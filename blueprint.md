# Blueprint Proyek: Sistem Informasi POS & Inventaris Toko (KasToko Web)

## 1. Ringkasan Proyek
* **Nama Proyek:** KasToko Web (Tugas Mata Kuliah Basis Data)
* **Tema:** Jual Beli (Point of Sale & Manajemen Stok)
* **Tech Stack:** Laravel 11+, MySQL (Laragon), Blade Template, Bootstrap 5 / Tailwind CSS (via CDN agar cepat tanpa ribet build Node.js berlebih), Alpine.js / Vanilla JS (untuk interaksi keranjang kasir).
* **Aktor / Pengguna:** Single User (`Owner` / Pemilik Toko) menggunakan sistem autentikasi standar Laravel (Login & Logout, tanpa fitur registrasi publik).
* **Fokus Penilaian Basis Data:**
  1. Normalisasi & Relasi Tabel (1-to-Many dan Many-to-Many melalui tabel pivot `detail_transaksi`).
  2. Referential Integrity (`FOREIGN KEY` dengan `ON DELETE RESTRICT` / `CASCADE`).
  3. Database Transaction (`DB::transaction`) pada proses checkout kasir dan mutasi stok.
  4. SQL **Trigger** & **View** di MySQL untuk otomatisasi stok dan rekap laporan.

---

## 2. Desain Skema Basis Data (MySQL)

### A. Daftar Tabel & Struktur Kolom

1. **`users`**
   * `id` (BIGINT, PK, Auto Increment)
   * `name` (VARCHAR 100)
   * `email` (VARCHAR 100, UNIQUE)
   * `password` (VARCHAR 255)
   * `created_at`, `updated_at` (TIMESTAMP)

2. **`kategoris`**
   * `id` (BIGINT, PK, Auto Increment)
   * `nama_kategori` (VARCHAR 100, UNIQUE)
   * `deskripsi` (TEXT, NULLABLE)
   * `created_at`, `updated_at` (TIMESTAMP)

3. **`produks`**
   * `id` (BIGINT, PK, Auto Increment)
   * `kategori_id` (BIGINT, FK -> `kategoris.id`, ON DELETE RESTRICT)
   * `kode_barang` (VARCHAR 50, UNIQUE) — *untuk kode SKU/barcode*
   * `nama_produk` (VARCHAR 150)
   * `harga_beli` (DECIMAL 15,2)
   * `harga_jual` (DECIMAL 15,2)
   * `stok` (INT, DEFAULT 0)
   * `satuan` (VARCHAR 20, DEFAULT 'pcs')
   * `created_at`, `updated_at` (TIMESTAMP)

4. **`stok_mutasis`** *(Mencatat riwayat Stok Masuk & Stok Keluar non-kasir seperti rusak/hilang)*
   * `id` (BIGINT, PK, Auto Increment)
   * `produk_id` (BIGINT, FK -> `produks.id`, ON DELETE CASCADE)
   * `jenis` (ENUM: `'masuk'`, `'keluar'`)
   * `jumlah` (INT)
   * `keterangan` (VARCHAR 255, NULLABLE) — *contoh: "Kulakan supplier", "Barang rusak"*
   * `tanggal` (DATE)
   * `created_at`, `updated_at` (TIMESTAMP)

5. **`transaksis`** *(Header struk penjualan)*
   * `id` (BIGINT, PK, Auto Increment)
   * `no_invoice` (VARCHAR 50, UNIQUE) — *contoh: `INV-20261130-0001`*
   * `user_id` (BIGINT, FK -> `users.id`, ON DELETE RESTRICT)
   * `tanggal_transaksi` (DATETIME)
   * `total_harga` (DECIMAL 15,2)
   * `bayar` (DECIMAL 15,2)
   * `kembalian` (DECIMAL 15,2)
   * `created_at`, `updated_at` (TIMESTAMP)

6. **`detail_transaksis`** *(Pivot Many-to-Many antara `transaksis` dan `produks`)*
   * `id` (BIGINT, PK, Auto Increment)
   * `transaksi_id` (BIGINT, FK -> `transaksis.id`, ON DELETE CASCADE)
   * `produk_id` (BIGINT, FK -> `produks.id`, ON DELETE RESTRICT)
   * `qty` (INT)
   * `harga_satuan` (DECIMAL 15,2) — *menyimpan harga jual saat transaksi terjadi*
   * `subtotal` (DECIMAL 15,2)
   * `created_at`, `updated_at` (TIMESTAMP)

---

### B. Fitur Lanjut Basis Data (Wajib Dibuat via Migration `DB::unprepared`)

1. **MySQL Trigger 1 (`trg_kurangi_stok_penjualan`):**
   * **Event:** `AFTER INSERT ON detail_transaksis`
   * **Aksi:** Otomatis mengurangi kolom `stok` pada tabel `produks` sebesar `NEW.qty`.
2. **MySQL Trigger 2 (`trg_update_stok_mutasi`):**
   * **Event:** `AFTER INSERT ON stok_mutasis`
   * **Aksi:** Jika `NEW.jenis = 'masuk'`, tambah `produks.stok` sebesar `NEW.jumlah`. Jika `NEW.jenis = 'keluar'`, kurangi `produks.stok` sebesar `NEW.jumlah`.
3. **MySQL View (`view_laporan_penjualan`):**
   * Menggabungkan `transaksis`, `detail_transaksis`, `produks`, dan `kategoris` untuk mempermudah query laporan penjualan dan perhitungan margin profit (`(harga_satuan - harga_beli) * qty`).

---

## 3. Fitur & Spesifikasi Modul Aplikasi

### Modul 1: Autentikasi & Dashboard Ringkas
* **Login Owner:** Menggunakan Seeder default (`owner@toko.com` / `password`). Tidak ada route `/register`.
* **Dashboard (`/`):** Menampilkan 4 kartu ringkasan (Total Produk, Stok Menipis `< 5`, Omzet Hari Ini, Jumlah Transaksi Hari Ini) dan tabel 5 transaksi terakhir.

### Modul 2: Kelola Barang & Kategori (Master Data CRUD)
* **CRUD Kategori:** Tambah, Edit, Hapus kategori barang (validasi: gagal hapus jika masih dipakai di tabel `produks`).
* **CRUD Produk:** Tambah, Edit, Hapus produk, pencarian berdasarkan nama/kode barang, dan filter berdasarkan kategori.

### Modul 3: Manajemen Stok Masuk & Keluar
* **Form Mutasi Stok:** Pilih produk, pilih jenis (`Masuk` / `Keluar`), input jumlah (validasi: jika `Keluar`, jumlah tidak boleh melebihi `stok` saat ini), tanggal, dan keterangan.
* **Riwayat Mutasi:** Tabel histori keluar-masuk barang beserta filter tanggal. *(Catatan: Perubahan stok di tabel `produks` ditangani otomatis oleh Trigger MySQL, jangan update manual di Controller agar tidak double!).*

### Modul 4: Transaksi Kasir (Point of Sale)
* **Antarmuka Kasir:**
  * Kolom pencarian / pilih produk (menampilkan nama, harga, dan sisa stok).
  * Keranjang belanja dinamis (tambah qty, kurangi qty, hapus item, hitung total otomatis di sisi klien).
  * Input uang bayar & kalkulasi kembalian otomatis.
* **Proses Simpan (`TransaksiController@store`):**
  * Dibungkus dalam `DB::transaction()`.
  * Generate nomor invoice otomatis (`INV-YYYYMMDD-XXXX`).
  * Validasi ulang stok di backend sebelum insert.
  * Simpan ke `transaksis` dan loop simpan ke `detail_transaksis` (stok berkurang otomatis via Trigger).
  * Redirect ke halaman **Struk / Detail Transaksi** yang siap cetak (`window.print()`).

### Modul 5: Laporan Penjualan
* **Filter Laporan:** Berdasarkan rentang tanggal (`tanggal_awal` sampai `tanggal_akhir`).
* **Data yang Ditampilkan (mengambil dari `view_laporan_penjualan`):**
  * Ringkasan Total Omzet, Total Modal, dan Estimasi Laba Bersih.
  * Tabel daftar transaksi / item terjual.
  * Tombol **Cetak Laporan** (CSS `@media print` rapi tanpa sidebar/navbar).

---

## 4. Struktur Direktori & Routing

```text
routes/web.php
├── GET  /login                     -> AuthController@showLogin
├── POST /login                     -> AuthController@login
├── POST /logout                    -> AuthController@logout
└── [Middleware: auth]
    ├── GET  /                      -> DashboardController@index
    ├── Resource /kategori          -> KategoriController
    ├── Resource /produk            -> ProdukController
    ├── GET  /stok                  -> StokMutasiController@index
    ├── POST /stok                  -> StokMutasiController@store
    ├── DELETE /stok/{id}           -> StokMutasiController@destroy
    ├── GET  /kasir                 -> KasirController@index
    ├── POST /kasir                 -> KasirController@store
    ├── GET  /transaksi/{id}/struk  -> KasirController@struk
    └── GET  /laporan               -> LaporanController@index