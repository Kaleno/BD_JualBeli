@extends('layouts.app')

@section('title', 'Struk Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <a href="{{ route('kasir.index') }}" class="btn btn-outline-secondary">Kembali ke Kasir</a>
    <button class="btn btn-teal" onclick="window.print()">Cetak Struk</button>
</div>

<div class="card card-soft mx-auto" style="max-width: 480px;">
    <div class="card-body">
        <div class="text-center mb-3">
            <div class="fw-bold fs-4" style="color:#0f766e">RBP Kasir</div>
            <div class="text-muted small">Struk Penjualan</div>
        </div>

        <div class="d-flex justify-content-between small mb-1">
            <span>No. Invoice</span>
            <strong>{{ $transaksi->no_invoice }}</strong>
        </div>
        <div class="d-flex justify-content-between small mb-1">
            <span>Tanggal</span>
            <span>{{ $transaksi->tanggal_transaksi->format('d/m/Y H:i') }}</span>
        </div>
        <div class="d-flex justify-content-between small mb-3">
            <span>Kasir</span>
            <span>{{ $transaksi->user->name }}</span>
        </div>

        <hr>
        <table class="table table-sm mb-3">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-end">Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->details as $detail)
                    <tr>
                        <td>
                            <div>{{ $detail->produk->nama_produk }}</div>
                            <div class="small text-muted">@ Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</div>
                        </td>
                        <td class="text-end">{{ $detail->qty }}</td>
                        <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between mb-1">
            <span>Total</span>
            <strong>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</strong>
        </div>
        <div class="d-flex justify-content-between mb-1">
            <span>Bayar</span>
            <span>Rp {{ number_format($transaksi->bayar, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Kembalian</span>
            <span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
        </div>

        <p class="text-center text-muted small mt-4 mb-0">Terima kasih telah berbelanja.</p>
    </div>
</div>
@endsection
