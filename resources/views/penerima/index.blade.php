@extends('layouts.app')

@section('title', 'Master penerima')

@section('content')
<style>
    .penerima-pagination .pagination {
        margin-bottom: 0;
    }
    .penerima-pagination .page-item.active .page-link {
        background-color: #059669;
        border-color: #059669;
        color: #ffffff;
    }
    .penerima-pagination .page-link {
        color: #065f46;
    }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="mb-1 fw-semibold text-body">Daftar penerima</h5>
        <p class="mb-0 text-secondary small">Kelola data penerima manfaat pangan bersubsidi</p>
    </div>
    <a href="{{ route('penerima.create') }}" class="btn btn-emerald">
        <i class="bi bi-plus-lg me-1"></i> Tambah penerima
    </a>
</div>

<div class="card border bg-white">
    <div class="p-3 border-bottom">
        <form action="{{ route('penerima.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-white text-secondary">
                        <i class="bi bi-search"></i>
                    </span>
                    <input
                        type="text"
                        name="q"
                        value="{{ $q }}"
                        class="form-control"
                        placeholder="Cari nama atau NIK/NIB"
                        aria-label="Cari nama atau NIK/NIB"
                    >
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <select
                    name="kategori"
                    class="form-select"
                    aria-label="Filter kategori"
                    onchange="this.form.submit()"
                >
                    <option value="">Semua kategori</option>
                    @foreach ($kategoriOptions as $value => $label)
                        <option value="{{ $value }}" {{ $kategori === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-outline-secondary">Cari</button>
                @if ($q !== '' || $kategori !== '')
                    <a href="{{ route('penerima.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div style="overflow-x: auto;">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-secondary">
                    <th class="fw-medium" style="width: 56px;">No</th>
                    <th class="fw-medium">NIK / NIB</th>
                    <th class="fw-medium">Nama penerima</th>
                    <th class="fw-medium">Kategori</th>
                    <th class="fw-medium" style="min-width: 170px;">Sisa kuota</th>
                    <th class="fw-medium">No HP</th>
                    <th class="fw-medium text-end" style="width: 108px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penerima as $index => $item)
                    @php
                        $persenKuota = $item->persen_kuota;
                        $barColor = $persenKuota < 20 ? '#E24B4A' : '#1D9E75';
                    @endphp
                    <tr>
                        <td class="text-secondary">{{ $penerima->firstItem() + $index }}</td>
                        <td class="font-monospace small text-body">{{ $item->nik_nib }}</td>
                        <td class="fw-medium text-body">{{ $item->nama_penerima }}</td>
                        <td class="text-secondary">{{ $item->kategori_label }}</td>
                        <td>
                            <div class="small mb-1">
                                <span class="text-body">{{ $item->sisa_kuota }}</span>
                                <span class="text-secondary">/ {{ $item->kuota_awal }}</span>
                            </div>
                            <div
                                role="progressbar"
                                aria-label="Sisa kuota {{ $item->nama_penerima }}"
                                aria-valuenow="{{ $persenKuota }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                                style="height: 6px; max-width: 150px; background-color: #edf2f7; border-radius: 3px; overflow: hidden;"
                            >
                                <div style="width: {{ $persenKuota }}%; height: 100%; background-color: {{ $barColor }}; border-radius: 3px;"></div>
                            </div>
                        </td>
                        <td>
                            @if ($item->no_hp)
                                <span class="text-body">{{ $item->no_hp }}</span>
                            @else
                                <span class="text-secondary">-</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <a
                                    href="{{ route('penerima.edit', $item->id_penerima) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    title="Edit penerima"
                                    aria-label="Edit {{ $item->nama_penerima }}"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form
                                    action="{{ route('penerima.destroy', $item->id_penerima) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus data penerima ini?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Hapus penerima"
                                        aria-label="Hapus {{ $item->nama_penerima }}"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <p class="mb-1 fw-medium text-body">Belum ada data penerima</p>
                            <p class="mb-3 text-secondary small">Tambahkan penerima baru atau ubah kata kunci dan filter pencarian.</p>
                            <a href="{{ route('penerima.create') }}" class="btn btn-sm btn-emerald">
                                <i class="bi bi-plus-lg me-1"></i> Tambah penerima
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($penerima->total() > 0)
        <div class="card-footer bg-white border-top py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-secondary">
                Menampilkan {{ $penerima->firstItem() }}-{{ $penerima->lastItem() }} dari {{ $penerima->total() }} penerima
            </small>
            @if ($penerima->hasPages())
                <div class="penerima-pagination">
                    {{ $penerima->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
