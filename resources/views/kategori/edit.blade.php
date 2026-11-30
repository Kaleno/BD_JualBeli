@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="card card-soft" style="max-width: 640px;">
    <div class="card-body">
        <form method="POST" action="{{ route('kategori.update', $kategori) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label" for="nama_kategori">Nama Kategori</label>
                <input type="text" name="nama_kategori" id="nama_kategori"
                       value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                       class="form-control @error('nama_kategori') is-invalid @enderror" required>
                @error('nama_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-4">
                <label class="form-label" for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-teal">Perbarui</button>
                <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
