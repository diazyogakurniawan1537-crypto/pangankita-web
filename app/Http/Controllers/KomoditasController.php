<?php

namespace App\Http\Controllers;

use App\Http\Requests\KomoditasRequest;
use App\Models\Komoditas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KomoditasController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $komoditas = Komoditas::query()
            ->when($q !== '', fn ($query) => $query->where(fn ($sub) => $sub
                ->where('nama_komoditas', 'like', "%{$q}%")
                ->orWhere('kode_komoditas', 'like', "%{$q}%")))
            ->orderByDesc('id_komoditas')
            ->paginate(10)
            ->withQueryString();

        return view('komoditas.index', compact('komoditas', 'q'));
    }

    public function create(): View
    {
        return view('komoditas.create');
    }

    public function store(KomoditasRequest $request): RedirectResponse
    {
        Komoditas::create($request->validated());

        return redirect()->route('komoditas.index')
            ->with('success', 'Data komoditas berhasil ditambahkan.');
    }

    public function edit(string $id_komoditas): View
    {
        return view('komoditas.edit', ['komoditas' => Komoditas::findOrFail($id_komoditas)]);
    }

    public function update(KomoditasRequest $request, string $id_komoditas): RedirectResponse
    {
        Komoditas::findOrFail($id_komoditas)->update($request->validated());

        return redirect()->route('komoditas.index')
            ->with('success', 'Data komoditas berhasil diperbarui.');
    }

    public function destroy(string $id_komoditas): RedirectResponse
    {
        $komoditas = Komoditas::findOrFail($id_komoditas);

        // Transaksi memakai cascadeOnDelete, jadi harus dicegah di sini
        if (DB::table('trx_penebusan')->where('id_komoditas', $komoditas->id_komoditas)->exists()) {
            return redirect()->route('komoditas.index')
                ->with('error', 'Komoditas tidak bisa dihapus karena sudah memiliki transaksi.');
        }

        $komoditas->delete();

        return redirect()->route('komoditas.index')
            ->with('success', 'Data komoditas berhasil dihapus.');
    }
}
