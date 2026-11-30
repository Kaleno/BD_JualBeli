@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <p class="text-muted mb-0">Master data barang toko.</p>
    <a href="{{ route('produk.create') }}" class="btn btn-teal">Tambah Produk</a>
</div>

<div class="card card-soft mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Cari nama / kode</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Contoh: MNM-001">
            </div>
            <div class="col-md-4">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-teal" type="submit">Filter</button>
                <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card card-soft">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-end">Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produks as $produk)
                        <tr>
                            <td>{{ $produk->kode_barang }}</td>
                            <td class="fw-semibold">{{ $produk->nama_produk }}</td>
                            <td>{{ $produk->kategori->nama_kategori }}</td>
                            <td class="text-end">Rp {{ number_format($produk->harga_beli, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <span class="{{ $produk->stok < 5 ? 'text-danger fw-bold' : '' }}">
                                    {{ $produk->stok }} {{ $produk->satuan }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('produk.edit', $produk) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('produk.destroy', $produk) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Produk tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $produks->links() }}</div>
    </div>
</div>
@endsection
