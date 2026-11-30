<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@toko.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Pemilik Toko',
            'email' => 'owner@toko.com',
            'password' => 'password',
            'role' => 'owner',
        ]);

        $minuman = Kategori::create([
            'nama_kategori' => 'Minuman',
            'deskripsi' => 'Minuman kemasan dan segar',
        ]);

        $makanan = Kategori::create([
            'nama_kategori' => 'Makanan',
            'deskripsi' => 'Snack dan makanan ringan',
        ]);

        $sembako = Kategori::create([
            'nama_kategori' => 'Sembako',
            'deskripsi' => 'Kebutuhan pokok sehari-hari',
        ]);

        Produk::create([
            'kategori_id' => $minuman->id,
            'kode_barang' => 'MNM-001',
            'nama_produk' => 'Air Mineral 600ml',
            'harga_beli' => 2000,
            'harga_jual' => 3500,
            'stok' => 0,
            'satuan' => 'pcs',
        ]);

        Produk::create([
            'kategori_id' => $minuman->id,
            'kode_barang' => 'MNM-002',
            'nama_produk' => 'Teh Botol 350ml',
            'harga_beli' => 3500,
            'harga_jual' => 5000,
            'stok' => 0,
            'satuan' => 'pcs',
        ]);

        Produk::create([
            'kategori_id' => $makanan->id,
            'kode_barang' => 'MKN-001',
            'nama_produk' => 'Keripik Kentang',
            'harga_beli' => 7000,
            'harga_jual' => 10000,
            'stok' => 0,
            'satuan' => 'pcs',
        ]);

        Produk::create([
            'kategori_id' => $makanan->id,
            'kode_barang' => 'MKN-002',
            'nama_produk' => 'Biskuit Coklat',
            'harga_beli' => 5000,
            'harga_jual' => 7500,
            'stok' => 0,
            'satuan' => 'pcs',
        ]);

        Produk::create([
            'kategori_id' => $sembako->id,
            'kode_barang' => 'SMB-001',
            'nama_produk' => 'Beras 1kg',
            'harga_beli' => 12000,
            'harga_jual' => 14000,
            'stok' => 0,
            'satuan' => 'kg',
        ]);

        Produk::create([
            'kategori_id' => $sembako->id,
            'kode_barang' => 'SMB-002',
            'nama_produk' => 'Minyak Goreng 1L',
            'harga_beli' => 15000,
            'harga_jual' => 18000,
            'stok' => 0,
            'satuan' => 'botol',
        ]);
    }
}
