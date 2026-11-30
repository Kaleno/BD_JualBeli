<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KasirController extends Controller
{
    public function index(): View
    {
        $produks = Produk::with('kategori')
            ->where('stok', '>', 0)
            ->orderBy('nama_produk')
            ->get()
            ->map(fn (Produk $produk) => [
                'id' => $produk->id,
                'kode_barang' => $produk->kode_barang,
                'nama_produk' => $produk->nama_produk,
                'harga_jual' => (float) $produk->harga_jual,
                'stok' => $produk->stok,
                'satuan' => $produk->satuan,
            ]);

        return view('kasir.index', [
            'produks' => $produks,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.produk_id' => ['required', 'exists:produks,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'bayar' => ['required', 'numeric', 'min:0'],
        ], [
            'items.required' => 'Keranjang masih kosong.',
            'bayar.required' => 'Jumlah bayar wajib diisi.',
        ]);

        try {
            $transaksi = DB::transaction(function () use ($data) {
                $total = 0;
                $lines = [];

                foreach ($data['items'] as $item) {
                    $produk = Produk::lockForUpdate()->findOrFail($item['produk_id']);

                    if ($item['qty'] > $produk->stok) {
                        throw new \RuntimeException("Stok {$produk->nama_produk} tidak cukup (sisa {$produk->stok}).");
                    }

                    $subtotal = $produk->harga_jual * $item['qty'];
                    $total += $subtotal;

                    $lines[] = [
                        'produk_id' => $produk->id,
                        'qty' => $item['qty'],
                        'harga_satuan' => $produk->harga_jual,
                        'subtotal' => $subtotal,
                    ];
                }

                if ($data['bayar'] < $total) {
                    throw new \RuntimeException('Uang bayar kurang dari total belanja.');
                }

                $today = Carbon::now()->format('Ymd');
                $prefix = 'INV-'.$today.'-';
                $last = Transaksi::where('no_invoice', 'like', $prefix.'%')
                    ->orderByDesc('no_invoice')
                    ->value('no_invoice');

                $seq = $last ? ((int) substr($last, -4)) + 1 : 1;
                $noInvoice = $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);

                $transaksi = Transaksi::create([
                    'no_invoice' => $noInvoice,
                    'user_id' => Auth::id(),
                    'tanggal_transaksi' => now(),
                    'total_harga' => $total,
                    'bayar' => $data['bayar'],
                    'kembalian' => $data['bayar'] - $total,
                ]);

                foreach ($lines as $line) {
                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'produk_id' => $line['produk_id'],
                        'qty' => $line['qty'],
                        'harga_satuan' => $line['harga_satuan'],
                        'subtotal' => $line['subtotal'],
                    ]);
                }

                return $transaksi;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('transaksi.struk', $transaksi)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function struk(Transaksi $transaksi): View
    {
        $transaksi->load(['details.produk', 'user']);

        return view('kasir.struk', compact('transaksi'));
    }
}
