<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        return view('dashboard', [
            'totalProduk' => Produk::count(),
            'stokMenipis' => Produk::where('stok', '<', 5)->count(),
            'omzetHariIni' => Transaksi::whereDate('tanggal_transaksi', $today)->sum('total_harga'),
            'transaksiHariIni' => Transaksi::whereDate('tanggal_transaksi', $today)->count(),
            'transaksiTerakhir' => Transaksi::with('user')
                ->latest('tanggal_transaksi')
                ->limit(5)
                ->get(),
        ]);
    }
}
