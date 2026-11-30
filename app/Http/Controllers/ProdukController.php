<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $produks = Produk::with('kategori')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q');
                $query->where(function ($inner) use ($q) {
                    $inner->where('nama_produk', 'like', "%{$q}%")
                        ->orWhere('kode_barang', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('kategori_id'), fn ($query) => $query->where('kategori_id', $request->kategori_id))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('produk.index', compact('produks', 'kategoris'));
    }

    public function create(): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('produk.create', compact('kategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'kode_barang' => ['required', 'string', 'max:50', 'unique:produks,kode_barang'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:20'],
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang sudah digunakan.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
        ]);

        $data['stok'] = 0;

        Produk::create($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan. Stok diisi lewat mutasi stok.');
    }

    public function edit(Produk $produk): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('produk.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $data = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'kode_barang' => ['required', 'string', 'max:50', 'unique:produks,kode_barang,'.$produk->id],
            'nama_produk' => ['required', 'string', 'max:150'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:20'],
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang sudah digunakan.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
        ]);

        $produk->update($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        if ($produk->detailTransaksis()->exists()) {
            return back()->with('error', 'Produk tidak bisa dihapus karena sudah ada di transaksi.');
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
