@extends('layouts.app')

@section('title', 'Master Penerima')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="mb-0 fw-semibold">Daftar Penerima</h5>
            <small class="text-muted">Kelola data penerima manfaat pangan bersubsidi</small>
        </div>
        <a href="{{ route('penerima.create') }}" class="btn btn-emerald">
            <i class="bi bi-plus-lg me-1"></i> Tambah Penerima
        </a>
    </div>

    <div class="card-body">
        <form action="{{ route('penerima.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-md-5 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input
                        type="text"
                        name="q"
                        value="{{ $q }}"
                        class="form-control"
                        placeholder="Cari nama penerima atau NIK/NIB..."
                    >
                </div>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-emerald">Cari</button>
                @if ($q !== '')
                    <a href="{{ route('penerima.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>NIK / NIB</th>
                        <th>Nama Penerima</th>
                        <th>Kategori</th>
                        <th class="text-center" style="width: 120px;">Sisa Kuota</th>
                        <th>No HP</th>
                        <th class="text-end" style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penerima as $index => $item)
                        @php
                            $badgeClass = match ($item->kategori) {
                                'RT_Desil_1_2' => 'bg-success-subtle text-success-emphasis',
                                'RT_Desil_3_4' => 'bg-primary-subtle text-primary-emphasis',
                                'UMKM_Mikro' => 'bg-warning-subtle text-warning-emphasis',
                                default => 'bg-secondary-subtle text-secondary-emphasis',
                            };
                        @endphp
                        <tr>
                            <td>{{ $penerima->firstItem() + $index }}</td>
                            <td class="font-monospace">{{ $item->nik_nib }}</td>
                            <td class="fw-medium">{{ $item->nama_penerima }}</td>
                            <td>
                                <span class="badge {{ $badgeClass }} px-2 py-1">
                                    {{ $item->kategori_label }}
                                </span>
                            </td>
                            <td class="text-center fw-semibold">{{ $item->sisa_kuota }}</td>
                            <td>{{ $item->no_hp ?: '-' }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a
                                        href="{{ route('penerima.edit', $item->id_penerima) }}"
                                        class="btn btn-sm btn-outline-warning"
                                        title="Edit"
                                    >
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form
                                        action="{{ route('penerima.destroy', $item->id_penerima) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data penerima ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                Belum ada data penerima
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($penerima->hasPages())
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <small class="text-muted">
                    Menampilkan {{ $penerima->firstItem() }}–{{ $penerima->lastItem() }} dari {{ $penerima->total() }} data
                </small>
                <div>
                    {{ $penerima->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
