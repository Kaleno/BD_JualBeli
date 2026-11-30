@extends('layouts.app')

@section('title', 'Mutasi Stok')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card card-soft">
            <div class="card-body">
                <h2 class="h5 mb-3">Catat Mutasi</h2>
                <form method="POST" action="{{ route('stok.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="produk_id">Produk</label>
                        <select name="produk_id" id="produk_id" class="form-select @error('produk_id') is-invalid @enderror" required>
                            <option value="">Pilih produk</option>
                            @foreach($produks as $produk)
                                <option value="{{ $produk->id }}" @selected(old('produk_id') == $produk->id)>
                                    {{ $produk->nama_produk }} (stok: {{ $produk->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('produk_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="jenis">Jenis</label>
                        <select name="jenis" id="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
                            <option value="masuk" @selected(old('jenis') === 'masuk')>Masuk</option>
                            <option value="keluar" @selected(old('jenis') === 'keluar')>Keluar</option>
                        </select>
                        @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="jumlah">Jumlah</label>
                        <input type="number" min="1" name="jumlah" id="jumlah" value="{{ old('jumlah') }}"
                               class="form-control @error('jumlah') is-invalid @enderror" required>
                        @error('jumlah') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="tanggal">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', now()->toDateString()) }}"
                               class="form-control @error('tanggal') is-invalid @enderror" required>
                        @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="keterangan">Keterangan</label>
                        <input type="text" name="keterangan" id="keterangan" value="{{ old('keterangan') }}"
                               class="form-control" placeholder="Contoh: Kulakan supplier">
                    </div>
                    <button type="submit" class="btn btn-teal w-100">Simpan Mutasi</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card card-soft mb-3">
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal awal</label>
                        <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal akhir</label>
                        <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="form-control">
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button class="btn btn-teal" type="submit">Filter</button>
                        <a href="{{ route('stok.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card card-soft">
            <div class="card-body">
                <h2 class="h5 mb-3">Riwayat Mutasi</h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Produk</th>
                                <th>Jenis</th>
                                <th class="text-end">Jumlah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mutasis as $mutasi)
                                <tr>
                                    <td>{{ $mutasi->tanggal->format('d/m/Y') }}</td>
                                    <td>{{ $mutasi->produk->nama_produk }}</td>
                                    <td>
                                        @if($mutasi->jenis === 'masuk')
                                            <span class="badge text-bg-success">Masuk</span>
                                        @else
                                            <span class="badge text-bg-warning">Keluar</span>
                                        @endif
                                    </td>
                                    <td class="text-end">{{ $mutasi->jumlah }}</td>
                                    <td>{{ $mutasi->keterangan ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada mutasi stok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $mutasis->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
