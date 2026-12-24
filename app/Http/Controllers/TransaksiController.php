<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransaksiRequest;
use App\Models\Komoditas;
use App\Models\Penerima;
use App\Models\TransaksiPenebusan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $rawKategori = trim((string) $request->query('kategori', ''));
        $kategori = array_key_exists($rawKategori, Penerima::KATEGORI_LABELS) ? $rawKategori : '';
        $tglMulai = $this->sanitizeDate((string) $request->query('tgl_mulai', ''));
        $tglSelesai = $this->sanitizeDate((string) $request->query('tgl_selesai', ''));

        $transaksi = TransaksiPenebusan::query()
            ->with(['penerima', 'komoditas'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery->where('kode_transaksi', 'like', "%{$q}%")
                        ->orWhereHas('penerima', function ($penerimaQuery) use ($q) {
                            $penerimaQuery->where('nama_penerima', 'like', "%{$q}%");
                        });
                });
            })
            ->when($kategori !== '', function ($query) use ($kategori) {
                $query->whereHas('penerima', function ($penerimaQuery) use ($kategori) {
                    $penerimaQuery->where('kategori', $kategori);
                });
            })
            ->when($tglMulai !== '', function ($query) use ($tglMulai) {
                $query->whereDate('tgl_transaksi', '>=', $tglMulai);
            })
            ->when($tglSelesai !== '', function ($query) use ($tglSelesai) {
                $query->whereDate('tgl_transaksi', '<=', $tglSelesai);
            })
            ->orderByDesc('tgl_transaksi')
            ->orderByDesc('id_transaksi')
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.index', [
            'transaksi' => $transaksi,
            'q' => $q,
            'kategori' => $kategori,
            'tglMulai' => $tglMulai,
            'tglSelesai' => $tglSelesai,
            'kategoriOptions' => Penerima::KATEGORI_LABELS,
        ]);
    }

    public function create(): View
    {
        return view('transaksi.create', [
            'kodeTransaksi' => TransaksiPenebusan::generateKodeTransaksi(),
            'penerimaList' => Penerima::orderBy('nama_penerima')->get(),
            'komoditasList' => Komoditas::orderBy('nama_komoditas')->get(),
            'subsidiMap' => TransaksiPenebusan::PERSEN_SUBSIDI,
            'kategoriLabels' => Penerima::KATEGORI_LABELS,
        ]);
    }

    public function store(StoreTransaksiRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $jumlahBeli = (int) $validated['jumlah_beli'];

        $transaksi = DB::transaction(function () use ($validated, $jumlahBeli) {
            $penerima = Penerima::query()
                ->where('id_penerima', $validated['id_penerima'])
                ->lockForUpdate()
                ->firstOrFail();

            $komoditas = Komoditas::query()
                ->where('id_komoditas', $validated['id_komoditas'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($jumlahBeli > $komoditas->stok) {
                throw ValidationException::withMessages([
                    'jumlah_beli' => 'Stok tidak mencukupi',
                ]);
            }

            $hitung = TransaksiPenebusan::hitungSubsidi(
                hargaNormal: (int) $komoditas->harga_normal,
                jumlahBeli: $jumlahBeli,
                kategori: (string) $penerima->kategori,
                sisaKuota: (int) $penerima->sisa_kuota,
            );

            $sekarang = now();
            $kodeTransaksi = TransaksiPenebusan::generateKodeTransaksi($sekarang);

            $transaksi = TransaksiPenebusan::create([
                'kode_transaksi' => $kodeTransaksi,
                'id_penerima' => $penerima->id_penerima,
                'id_komoditas' => $komoditas->id_komoditas,
                'jumlah_beli' => $jumlahBeli,
                'total_harga_normal' => $hitung['total_harga_normal'],
                'potongan_subsidi' => $hitung['potongan_subsidi'],
                'total_bayar' => $hitung['total_bayar'],
                'tgl_transaksi' => $sekarang,
            ]);

            $komoditas->update([
                'stok' => $komoditas->stok - $jumlahBeli,
            ]);

            $penerima->update([
                'sisa_kuota' => $hitung['sisa_kuota_baru'],
            ]);

            return $transaksi;
        });

        return redirect()
            ->route('transaksi.index')
            ->with(
                'success',
                "Transaksi {$transaksi->kode_transaksi} berhasil disimpan. Total bayar: Rp ".number_format($transaksi->total_bayar, 0, ',', '.').'.'
            );
    }

    private function sanitizeDate(string $rawDate): string
    {
        $rawDate = trim($rawDate);
        if ($rawDate === '') {
            return '';
        }

        try {
            $parsed = Carbon::createFromFormat('Y-m-d', $rawDate);

            return ($parsed && $parsed->format('Y-m-d') === $rawDate) ? $rawDate : '';
        } catch (\Throwable) {
            return '';
        }
    }
}
