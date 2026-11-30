@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="card card-soft" style="max-width: 720px;">
    <div class="card-body">
        <form method="POST" action="{{ route('produk.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="kode_barang">Kode Barang</label>
                    <input type="text" name="kode_barang" id="kode_barang" value="{{ old('kode_barang') }}"
                           class="form-control @error('kode_barang') is-invalid @enderror" required>
                    @error('kode_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="kategori_id">Kategori</label>
                    <select name="kategori_id" id="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                        <option value="">Pilih kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="nama_produk">Nama Produk</label>
                    <input type="text" name="nama_produk" id="nama_produk" value="{{ old('nama_produk') }}"
                           class="form-control @error('nama_produk') is-invalid @enderror" required>
                    @error('nama_produk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="harga_beli">Harga Beli</label>
                    <input type="number" step="0.01" min="0" name="harga_beli" id="harga_beli" value="{{ old('harga_beli') }}"
                           class="form-control @error('harga_beli') is-invalid @enderror" required>
                    @error('harga_beli') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="harga_jual">Harga Jual</label>
                    <input type="number" step="0.01" min="0" name="harga_jual" id="harga_jual" value="{{ old('harga_jual') }}"
                           class="form-control @error('harga_jual') is-invalid @enderror" required>
                    @error('harga_jual') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="satuan">Satuan</label>
                    <input type="text" name="satuan" id="satuan" value="{{ old('satuan', 'pcs') }}"
                           class="form-control @error('satuan') is-invalid @enderror" required>
                    @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <p class="small text-muted mt-3 mb-4">Stok awal = 0. Isi stok lewat menu Mutasi Stok (agar trigger MySQL yang mengatur).</p>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-teal">Simpan</button>
                <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
