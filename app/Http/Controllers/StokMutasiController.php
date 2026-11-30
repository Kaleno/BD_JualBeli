<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\StokMutasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StokMutasiController extends Controller
{
    public function index(Request $request): View
    {
        $mutasis = StokMutasi::with('produk')
            ->when($request->filled('tanggal_awal'), fn ($q) => $q->whereDate('tanggal', '>=', $request->tanggal_awal))
            ->when($request->filled('tanggal_akhir'), fn ($q) => $q->whereDate('tanggal', '<=', $request->tanggal_akhir))
            ->latest('tanggal')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $produks = Produk::orderBy('nama_produk')->get();

        return view('stok.index', compact('mutasis', 'produks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'produk_id' => ['required', 'exists:produks,id'],
            'jenis' => ['required', 'in:masuk,keluar'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'produk_id.required' => 'Produk wajib dipilih.',
            'jenis.required' => 'Jenis mutasi wajib dipilih.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'tanggal.required' => 'Tanggal wajib diisi.',
        ]);

        $produk = Produk::findOrFail($data['produk_id']);

        if ($data['jenis'] === 'keluar' && $data['jumlah'] > $produk->stok) {
            return back()
                ->withInput()
                ->with('error', "Stok tidak cukup. Sisa stok {$produk->nama_produk}: {$produk->stok}.");
        }

        // Stok diubah otomatis oleh trigger MySQL — jangan update manual.
        StokMutasi::create($data);

        return redirect()->route('stok.index')->with('success', 'Mutasi stok berhasil dicatat.');
    }
}
