@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="mb-1 fw-semibold text-body">Riwayat Transaksi Penebusan</h5>
        <p class="mb-0 text-secondary small">Daftar lengkap transaksi penyaluran pangan murah bersubsidi</p>
    </div>
    <a href="{{ route('transaksi.create') }}" class="btn btn-emerald">
        <i class="bi bi-plus-lg me-1"></i> Transaksi Baru
    </a>
</div>

<div class="card border bg-white">
    <div class="p-3 border-bottom">
        <form action="{{ route('transaksi.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-4 col-lg-3">
                <label for="q" class="form-label small text-secondary mb-1">Cari Transaksi</label>
                <div class="input-group">
                    <span class="input-group-text bg-white text-secondary">
                        <i class="bi bi-search"></i>
                    </span>
                    <input
                        type="text"
                        id="q"
                        name="q"
                        value="{{ $q }}"
                        class="form-control"
                        placeholder="Kode atau nama penerima"
                        aria-label="Cari kode transaksi atau nama penerima"
                    >
                </div>
            </div>

            <div class="col-md-4 col-lg-3">
                <label for="kategori" class="form-label small text-secondary mb-1">Kategori</label>
                <select id="kategori" name="kategori" class="form-select" aria-label="Filter kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($kategoriOptions as $value => $label)
                        <option value="{{ $value }}" {{ $kategori === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label for="tgl_mulai" class="form-label small text-secondary mb-1">Dari Tanggal</label>
                <input
                    type="date"
                    id="tgl_mulai"
                    name="tgl_mulai"
                    value="{{ $tglMulai }}"
                    class="form-control"
                >
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label for="tgl_selesai" class="form-label small text-secondary mb-1">Sampai Tanggal</label>
                <input
                    type="date"
                    id="tgl_selesai"
                    name="tgl_selesai"
                    value="{{ $tglSelesai }}"
                    class="form-control"
                >
            </div>

            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-outline-secondary">Filter</button>
                @if ($q !== '' || $kategori !== '' || $tglMulai !== '' || $tglSelesai !== '')
                    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-secondary">
                    <th class="fw-medium">Kode Transaksi</th>
                    <th class="fw-medium">Tanggal</th>
                    <th class="fw-medium">Penerima</th>
                    <th class="fw-medium">Kategori</th>
                    <th class="fw-medium">Komoditas</th>
                    <th class="fw-medium">Jumlah</th>
                    <th class="fw-medium text-end">Potongan Subsidi</th>
                    <th class="fw-medium text-end">Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksi as $item)
                    <tr>
                        <td class="font-monospace small fw-medium text-emerald text-nowrap">
                            {{ $item->kode_transaksi }}
                        </td>
                        <td class="small text-secondary text-nowrap">
                            {{ $item->tgl_transaksi->format('d/m/Y H:i') }}
                        </td>
                        <td class="fw-medium text-body">
                            {{ $item->penerima?->nama_penerima ?? '-' }}
                        </td>
                        <td>
                            <span class="badge bg-emerald-subtle fw-normal">
                                {{ $item->penerima?->kategori_label ?? '-' }}
                            </span>
                        </td>
                        <td>{{ $item->komoditas?->nama_komoditas ?? '-' }}</td>
                        <td class="text-nowrap">
                            {{ number_format($item->jumlah_beli, 0, ',', '.') }}
                            <span class="small text-secondary">{{ $item->komoditas?->satuan ?? '' }}</span>
                        </td>
                        <td class="text-end text-success text-nowrap">
                            - Rp {{ number_format($item->potongan_subsidi, 0, ',', '.') }}
                        </td>
                        <td class="text-end fw-semibold text-nowrap">
                            Rp {{ number_format($item->total_bayar, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <p class="mb-1 fw-medium text-body">Belum ada data transaksi</p>
                            <p class="mb-3 text-secondary small">Silakan buat transaksi penebusan baru atau ubah filter pencarian.</p>
                            <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-emerald">
                                <i class="bi bi-plus-lg me-1"></i> Transaksi Baru
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($transaksi->total() > 0)
        <div class="card-footer bg-white border-top py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-secondary">
                Menampilkan {{ $transaksi->firstItem() }}-{{ $transaksi->lastItem() }} dari {{ $transaksi->total() }} transaksi
            </small>
            @if ($transaksi->hasPages())
                <div class="emerald-pagination">
                    {{ $transaksi->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
