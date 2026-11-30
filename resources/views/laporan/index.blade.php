@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="card card-soft mb-3 no-print">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Tanggal awal</label>
                <input type="date" name="tanggal_awal" value="{{ $tanggalAwal }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal akhir</label>
                <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="form-control" required>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-teal" type="submit">Tampilkan</button>
                <button class="btn btn-outline-secondary" type="button" onclick="window.print()">Cetak Laporan</button>
            </div>
        </form>
    </div>
</div>

<div class="print-only-header d-none">
    <h2 class="h4">Laporan Penjualan RBP Kasir</h2>
    <p>Periode: {{ \Illuminate\Support\Carbon::parse($tanggalAwal)->format('d/m/Y') }}
        — {{ \Illuminate\Support\Carbon::parse($tanggalAkhir)->format('d/m/Y') }}</p>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="stat-card p-3">
            <div class="stat-label">Total Omzet</div>
            <div class="stat-value">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card p-3">
            <div class="stat-label">Total Modal</div>
            <div class="stat-value">Rp {{ number_format($totalModal, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card p-3">
            <div class="stat-label">Estimasi Laba</div>
            <div class="stat-value">Rp {{ number_format($totalLaba, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="card card-soft">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Invoice</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">Margin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $row)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($row->tanggal_transaksi)->format('d/m/Y H:i') }}</td>
                            <td>{{ $row->no_invoice }}</td>
                            <td>{{ $row->nama_produk }}</td>
                            <td>{{ $row->nama_kategori }}</td>
                            <td class="text-end">{{ $row->qty }}</td>
                            <td class="text-end">Rp {{ number_format($row->harga_satuan, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($row->subtotal, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($row->margin_profit, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Tidak ada data pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @media print {
        .print-only-header { display: block !important; margin-bottom: 1rem; }
    }
</style>
@endpush
