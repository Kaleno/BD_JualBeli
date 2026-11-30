<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_kurangi_stok_penjualan');
        DB::unprepared('
            CREATE TRIGGER trg_kurangi_stok_penjualan
            AFTER INSERT ON detail_transaksis
            FOR EACH ROW
            BEGIN
                UPDATE produks
                SET stok = stok - NEW.qty
                WHERE id = NEW.produk_id;
            END
        ');

        DB::unprepared('DROP TRIGGER IF EXISTS trg_update_stok_mutasi');
        DB::unprepared('
            CREATE TRIGGER trg_update_stok_mutasi
            AFTER INSERT ON stok_mutasis
            FOR EACH ROW
            BEGIN
                IF NEW.jenis = \'masuk\' THEN
                    UPDATE produks
                    SET stok = stok + NEW.jumlah
                    WHERE id = NEW.produk_id;
                ELSEIF NEW.jenis = \'keluar\' THEN
                    UPDATE produks
                    SET stok = stok - NEW.jumlah
                    WHERE id = NEW.produk_id;
                END IF;
            END
        ');

        DB::unprepared('DROP VIEW IF EXISTS view_laporan_penjualan');
        DB::unprepared('
            CREATE VIEW view_laporan_penjualan AS
            SELECT
                t.id AS transaksi_id,
                t.no_invoice,
                t.tanggal_transaksi,
                t.total_harga,
                t.bayar,
                t.kembalian,
                t.user_id,
                dt.id AS detail_id,
                dt.produk_id,
                p.kode_barang,
                p.nama_produk,
                k.nama_kategori,
                dt.qty,
                dt.harga_satuan,
                dt.subtotal,
                p.harga_beli,
                ((dt.harga_satuan - p.harga_beli) * dt.qty) AS margin_profit
            FROM transaksis t
            INNER JOIN detail_transaksis dt ON dt.transaksi_id = t.id
            INNER JOIN produks p ON p.id = dt.produk_id
            INNER JOIN kategoris k ON k.id = p.kategori_id
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_kurangi_stok_penjualan');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_update_stok_mutasi');
        DB::unprepared('DROP VIEW IF EXISTS view_laporan_penjualan');
    }
};
