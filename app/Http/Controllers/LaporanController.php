<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $tanggalAwal = $request->input('tanggal_awal', now()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->input('tanggal_akhir', now()->toDateString());

        $rows = DB::table('view_laporan_penjualan')
            ->whereDate('tanggal_transaksi', '>=', $tanggalAwal)
            ->whereDate('tanggal_transaksi', '<=', $tanggalAkhir)
            ->orderBy('tanggal_transaksi')
            ->orderBy('no_invoice')
            ->get();

        $totalOmzet = $rows->sum('subtotal');
        $totalModal = $rows->sum(fn ($row) => $row->harga_beli * $row->qty);
        $totalLaba = $rows->sum('margin_profit');

        return view('laporan.index', compact(
            'rows',
            'tanggalAwal',
            'tanggalAkhir',
            'totalOmzet',
            'totalModal',
            'totalLaba'
        ));
    }
}
