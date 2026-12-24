<?php

namespace App\Http\Controllers;

use App\Models\Komoditas;
use App\Models\Penerima;
use App\Models\TransaksiPenebusan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $sekarang = now();

        $totalStok = (int) Komoditas::sum('stok');
        $totalJenisKomoditas = Komoditas::count();
        $totalPenerima = Penerima::count();

        $bulanIni = TransaksiPenebusan::query()
            ->whereYear('tgl_transaksi', $sekarang->year)
            ->whereMonth('tgl_transaksi', $sekarang->month);

        $jumlahTransaksiBulanIni = (clone $bulanIni)->count();
        $totalUnitBulanIni = (int) (clone $bulanIni)->sum('jumlah_beli');
        $totalSubsidiBulanIni = (int) (clone $bulanIni)->sum('potongan_subsidi');

        $transaksiTerbaru = TransaksiPenebusan::query()
            ->with(['penerima', 'komoditas'])
            ->orderByDesc('tgl_transaksi')
            ->orderByDesc('id_transaksi')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'totalStok' => $totalStok,
            'totalJenisKomoditas' => $totalJenisKomoditas,
            'totalPenerima' => $totalPenerima,
            'jumlahTransaksiBulanIni' => $jumlahTransaksiBulanIni,
            'totalUnitBulanIni' => $totalUnitBulanIni,
            'totalSubsidiBulanIni' => $totalSubsidiBulanIni,
            'namaBulanIni' => $sekarang->locale('id')->translatedFormat('F Y'),
            'transaksiTerbaru' => $transaksiTerbaru,
        ]);
    }
}
