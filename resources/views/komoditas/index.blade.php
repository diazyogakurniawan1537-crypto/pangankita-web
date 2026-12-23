@extends('layouts.app')

@section('title', 'Master Komoditas')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="mb-1 fw-semibold">Daftar komoditas</h5>
        <p class="mb-0 text-secondary small">Kelola harga dan stok pangan</p>
    </div>
    <a href="{{ route('komoditas.create') }}" class="btn btn-emerald">
        <i class="bi bi-plus-lg me-1"></i> Tambah komoditas
    </a>
</div>

<div class="card border bg-white">
    <form action="{{ route('komoditas.index') }}" method="GET" class="p-3 border-bottom d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $q }}" class="form-control w-auto" placeholder="Cari nama atau kode" aria-label="Cari nama atau kode">
        <button type="submit" class="btn btn-outline-secondary">Cari</button>
        @if ($q !== '')
            <a href="{{ route('komoditas.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th><th>Kode</th><th>Nama</th><th>Satuan</th>
                    <th>Harga normal</th><th>Stok</th><th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($komoditas as $item)
                    <tr>
                        <td>{{ $komoditas->firstItem() + $loop->index }}</td>
                        <td>{{ $item->kode_komoditas }}</td>
                        <td class="fw-medium">{{ $item->nama_komoditas }}</td>
                        <td>{{ $item->satuan }}</td>
                        <td>Rp {{ number_format($item->harga_normal, 0, ',', '.') }}</td>
                        <td>{{ number_format($item->stok, 0, ',', '.') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('komoditas.edit', $item->id_komoditas) }}" class="btn btn-sm btn-outline-secondary" aria-label="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('komoditas.destroy', $item->id_komoditas) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus komoditas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada data komoditas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($komoditas->hasPages())
        <div class="p-3">{{ $komoditas->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
