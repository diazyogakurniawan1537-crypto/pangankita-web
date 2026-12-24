@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h5 class="mb-1 fw-semibold text-body">Ringkasan Penyaluran Pangan</h5>
        <p class="mb-0 text-secondary small">Pantau stok komoditas, penerima manfaat, dan transaksi penebusan bulan {{ $namaBulanIni }}</p>
    </div>
    <a href="{{ route('transaksi.create') }}" class="btn btn-emerald">
        <i class="bi bi-plus-lg me-1"></i> Transaksi Baru
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border bg-white h-100">
            <div class="card-body d-flex align-items-start justify-content-between">
                <div>
                    <div class="text-secondary small mb-1">Total Stok Komoditas</div>
                    <h3 class="fw-bold mb-1 text-body">{{ number_format($totalStok, 0, ',', '.') }}</h3>
                    <div class="small text-secondary">
                        Dari {{ number_format($totalJenisKomoditas, 0, ',', '.') }} jenis komoditas tersedia
                    </div>
                </div>
                <div class="rounded-3 bg-emerald-subtle p-3 fs-4 lh-1">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border bg-white h-100">
            <div class="card-body d-flex align-items-start justify-content-between">
                <div>
                    <div class="text-secondary small mb-1">Total Penerima Terdaftar</div>
                    <h3 class="fw-bold mb-1 text-body">{{ number_format($totalPenerima, 0, ',', '.') }}</h3>
                    <div class="small text-secondary">
                        Rumah Tangga &amp; UMKM Mikro
                    </div>
                </div>
                <div class="rounded-3 bg-emerald-subtle p-3 fs-4 lh-1">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border bg-white h-100">
            <div class="card-body d-flex align-items-start justify-content-between">
                <div>
                    <div class="text-secondary small mb-1">Total Penyaluran Bulan Ini</div>
                    <h3 class="fw-bold mb-1 text-body">{{ number_format($jumlahTransaksiBulanIni, 0, ',', '.') }} <span class="fs-6 fw-normal text-secondary">transaksi</span></h3>
                    <div class="small text-secondary">
                        {{ number_format($totalUnitBulanIni, 0, ',', '.') }} unit disalurkan &middot; Subsidi Rp {{ number_format($totalSubsidiBulanIni, 0, ',', '.') }}
                    </div>
                </div>
                <div class="rounded-3 bg-emerald-subtle p-3 fs-4 lh-1">
                    <i class="bi bi-cart-check"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border bg-white">
    <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="mb-0 fw-semibold">5 Transaksi Terbaru</h6>
            <small class="text-secondary">Aktivitas penebusan pangan bersubsidi terkini</small>
        </div>
        <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-success">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-secondary">
                    <th class="fw-medium">Kode Transaksi</th>
                    <th class="fw-medium">Tanggal</th>
                    <th class="fw-medium">Penerima</th>
                    <th class="fw-medium">Komoditas</th>
                    <th class="fw-medium">Jumlah</th>
                    <th class="fw-medium text-end">Potongan Subsidi</th>
                    <th class="fw-medium text-end">Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksiTerbaru as $trx)
                    <tr>
                        <td class="font-monospace small fw-medium text-emerald">{{ $trx->kode_transaksi }}</td>
                        <td class="text-secondary small text-nowrap">{{ $trx->tgl_transaksi->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="fw-medium text-body">{{ $trx->penerima?->nama_penerima ?? '-' }}</div>
                            <div class="small text-secondary">{{ $trx->penerima?->kategori_label ?? '-' }}</div>
                        </td>
                        <td>{{ $trx->komoditas?->nama_komoditas ?? '-' }}</td>
                        <td>
                            {{ number_format($trx->jumlah_beli, 0, ',', '.') }}
                            <span class="text-secondary small">{{ $trx->komoditas?->satuan ?? '' }}</span>
                        </td>
                        <td class="text-end text-success text-nowrap">
                            - Rp {{ number_format($trx->potongan_subsidi, 0, ',', '.') }}
                        </td>
                        <td class="text-end fw-semibold text-nowrap">
                            Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <p class="mb-1 fw-medium text-body">Belum ada transaksi penebusan</p>
                            <p class="mb-3 text-secondary small">Mulai catat penyaluran bahan pangan bersubsidi pertama Anda.</p>
                            <a href="{{ route('transaksi.create') }}" class="btn btn-sm btn-emerald">
                                <i class="bi bi-plus-lg me-1"></i> Buat Transaksi Baru
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
