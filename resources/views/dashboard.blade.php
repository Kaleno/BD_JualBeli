@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card p-3">
            <div class="stat-label">Total Produk</div>
            <div class="stat-value">{{ $totalProduk }}</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card p-3">
            <div class="stat-label">Stok Menipis (&lt; 5)</div>
            <div class="stat-value text-danger">{{ $stokMenipis }}</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card p-3">
            <div class="stat-label">Omzet Hari Ini</div>
            <div class="stat-value">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card p-3">
            <div class="stat-label">Transaksi Hari Ini</div>
            <div class="stat-value">{{ $transaksiHariIni }}</div>
        </div>
    </div>
</div>

<div class="card card-soft">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">5 Transaksi Terakhir</h2>
            <a href="{{ route('kasir.index') }}" class="btn btn-teal btn-sm">Buka Kasir</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th class="text-end">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerakhir as $trx)
                        <tr>
                            <td>{{ $trx->no_invoice }}</td>
                            <td>{{ $trx->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                            <td>{{ $trx->user->name }}</td>
                            <td class="text-end">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                            <td class="text-end">
                                <a href="{{ route('transaksi.struk', $trx) }}" class="btn btn-sm btn-outline-secondary">Struk</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
