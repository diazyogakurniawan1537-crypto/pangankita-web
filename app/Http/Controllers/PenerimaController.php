<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePenerimaRequest;
use App\Http\Requests\UpdatePenerimaRequest;
use App\Models\Penerima;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenerimaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $rawKategori = trim((string) $request->query('kategori', ''));
        $kategori = array_key_exists($rawKategori, Penerima::KATEGORI_LABELS) ? $rawKategori : '';

        $penerima = Penerima::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($subQuery) use ($q) {
                    $subQuery->where('nama_penerima', 'like', "%{$q}%")
                        ->orWhere('nik_nib', 'like', "%{$q}%");
                });
            })
            ->when($kategori !== '', function ($query) use ($kategori) {
                $query->where('kategori', $kategori);
            })
            ->orderByDesc('id_penerima')
            ->paginate(10)
            ->withQueryString();

        return view('penerima.index', [
            'penerima' => $penerima,
            'q' => $q,
            'kategori' => $kategori,
            'kategoriOptions' => Penerima::KATEGORI_LABELS,
        ]);
    }

    public function create(): View
    {
        return view('penerima.create', [
            'kategoriOptions' => Penerima::KATEGORI_LABELS,
        ]);
    }

    public function store(StorePenerimaRequest $request): RedirectResponse
    {
        Penerima::create($request->validated());

        return redirect()
            ->route('penerima.index')
            ->with('success', 'Data penerima berhasil ditambahkan.');
    }

    public function edit(string $id_penerima): View
    {
        $penerima = Penerima::findOrFail($id_penerima);

        return view('penerima.edit', [
            'penerima' => $penerima,
            'kategoriOptions' => Penerima::KATEGORI_LABELS,
        ]);
    }

    public function update(UpdatePenerimaRequest $request, string $id_penerima): RedirectResponse
    {
        $penerima = Penerima::findOrFail($id_penerima);
        $penerima->update($request->validated());

        return redirect()
            ->route('penerima.index')
            ->with('success', 'Data penerima berhasil diperbarui.');
    }

    public function destroy(string $id_penerima): RedirectResponse
    {
        $penerima = Penerima::findOrFail($id_penerima);

        if (DB::table('trx_penebusan')->where('id_penerima', $penerima->id_penerima)->exists()) {
            return redirect()
                ->route('penerima.index')
                ->with('error', 'Penerima tidak bisa dihapus karena sudah memiliki transaksi');
        }

        try {
            $penerima->delete();
        } catch (QueryException) {
            return redirect()
                ->route('penerima.index')
                ->with('error', 'Penerima tidak bisa dihapus karena masih digunakan pada data lain.');
        }

        return redirect()
            ->route('penerima.index')
            ->with('success', 'Data penerima berhasil dihapus.');
    }
}
