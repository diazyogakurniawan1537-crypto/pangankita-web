@extends('layouts.app')

@section('title', 'Transaksi Penebusan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="mb-1 fw-semibold text-body">Form Transaksi Penebusan</h5>
        <p class="mb-0 text-secondary small">Catat penebusan pangan bersubsidi sesuai kuota dan kategori penerima</p>
    </div>
    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-clock-history me-1"></i> Riwayat Transaksi
    </a>
</div>

<form action="{{ route('transaksi.store') }}" method="POST" id="formTransaksi" novalidate>
    @csrf
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border bg-white">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-semibold">Data Transaksi</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="kode_transaksi" class="form-label fw-medium">Kode Transaksi</label>
                        <input
                            type="text"
                            id="kode_transaksi"
                            class="form-control font-monospace bg-light"
                            value="{{ $kodeTransaksi }}"
                            readonly
                        >
                        <div class="form-text">Dibuat otomatis oleh sistem saat transaksi disimpan.</div>
                    </div>

                    <div class="mb-3">
                        <label for="id_penerima" class="form-label fw-medium">
                            Pilih Penerima <span class="text-danger">*</span>
                        </label>
                        <select
                            id="id_penerima"
                            name="id_penerima"
                            class="form-select @error('id_penerima') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih Penerima --</option>
                            @foreach ($penerimaList as $p)
                                @php
                                    $persen = $subsidiMap[$p->kategori] ?? 0;
                                @endphp
                                <option
                                    value="{{ $p->id_penerima }}"
                                    data-kategori="{{ $p->kategori }}"
                                    data-kategori-label="{{ $kategoriLabels[$p->kategori] ?? $p->kategori }}"
                                    data-kuota="{{ $p->sisa_kuota }}"
                                    data-persen="{{ $persen }}"
                                    {{ (string) old('id_penerima') === (string) $p->id_penerima ? 'selected' : '' }}
                                >
                                    {{ $p->nama_penerima }} — {{ $kategoriLabels[$p->kategori] ?? $p->kategori }} (Sisa kuota: {{ $p->sisa_kuota }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_penerima')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if ($penerimaList->isEmpty())
                            <div class="form-text text-warning">
                                Belum ada data penerima. <a href="{{ route('penerima.create') }}">Tambah penerima dulu</a>.
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="id_komoditas" class="form-label fw-medium">
                            Pilih Komoditas <span class="text-danger">*</span>
                        </label>
                        <select
                            id="id_komoditas"
                            name="id_komoditas"
                            class="form-select @error('id_komoditas') is-invalid @enderror"
                            required
                        >
                            <option value="">-- Pilih Komoditas --</option>
                            @foreach ($komoditasList as $k)
                                <option
                                    value="{{ $k->id_komoditas }}"
                                    data-harga="{{ $k->harga_normal }}"
                                    data-stok="{{ $k->stok }}"
                                    data-satuan="{{ $k->satuan }}"
                                    {{ (string) old('id_komoditas') === (string) $k->id_komoditas ? 'selected' : '' }}
                                >
                                    {{ $k->nama_komoditas }} — Rp {{ number_format($k->harga_normal, 0, ',', '.') }}/{{ $k->satuan }} (Stok: {{ number_format($k->stok, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_komoditas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if ($komoditasList->isEmpty())
                            <div class="form-text text-warning">
                                Belum ada data komoditas. <a href="{{ route('komoditas.create') }}">Tambah komoditas dulu</a>.
                            </div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="jumlah_beli" class="form-label fw-medium">
                            Jumlah Beli <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input
                                type="number"
                                id="jumlah_beli"
                                name="jumlah_beli"
                                value="{{ old('jumlah_beli', 1) }}"
                                min="1"
                                step="1"
                                class="form-control @error('jumlah_beli') is-invalid @enderror"
                                required
                            >
                            <span class="input-group-text bg-light text-secondary" id="satuanLabel">unit</span>
                            @error('jumlah_beli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text" id="jumlahHelper">Masukkan jumlah barang yang akan ditebus.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-emerald px-4" id="btnSimpan">
                            <i class="bi bi-check-lg me-1"></i> Simpan Transaksi
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border bg-white" style="position: sticky; top: 1.5rem;">
                <div class="card-header bg-emerald-subtle border-bottom py-3">
                    <h6 class="mb-0 fw-semibold">
                        <i class="bi bi-receipt me-1"></i> Rincian Perhitungan
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div id="alertStok" class="alert alert-danger py-2 small d-none" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>
                        <span id="alertStokText">Stok tidak mencukupi.</span>
                    </div>

                    <div id="alertKuota" class="alert alert-warning py-2 small d-none" role="alert">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        <span id="alertKuotaText"></span>
                    </div>

                    <dl class="row mb-0 small g-2">
                        <dt class="col-6 text-secondary fw-normal">Harga Normal Satuan</dt>
                        <dd class="col-6 text-end fw-medium text-body" id="rincianHargaSatuan">Rp 0</dd>

                        <dt class="col-6 text-secondary fw-normal">Jumlah Beli</dt>
                        <dd class="col-6 text-end fw-medium text-body" id="rincianJumlah">0 unit</dd>

                        <dt class="col-6 text-secondary fw-normal">Total Harga Normal</dt>
                        <dd class="col-6 text-end fw-medium text-body" id="rincianTotalNormal">Rp 0</dd>

                        <dt class="col-6 text-secondary fw-normal">Kategori &amp; Subsidi</dt>
                        <dd class="col-6 text-end fw-medium text-body" id="rincianKategori">-</dd>

                        <dt class="col-6 text-secondary fw-normal">Unit Bersubsidi</dt>
                        <dd class="col-6 text-end text-success fw-medium" id="rincianUnitSubsidi">0 unit</dd>

                        <dt class="col-6 text-secondary fw-normal">Unit Harga Normal</dt>
                        <dd class="col-6 text-end text-secondary fw-medium" id="rincianUnitNormal">0 unit</dd>

                        <dt class="col-6 text-secondary fw-normal">Potongan Subsidi</dt>
                        <dd class="col-6 text-end fw-semibold text-success" id="rincianPotongan">- Rp 0</dd>
                    </dl>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between align-items-baseline mb-2">
                        <span class="fw-semibold text-body">Total Bayar</span>
                        <span class="fs-4 fw-bold text-emerald" id="rincianTotalBayar">Rp 0</span>
                    </div>

                    <div class="d-flex justify-content-between small text-secondary">
                        <span>Estimasi sisa kuota setelah transaksi</span>
                        <span class="fw-medium text-body" id="rincianSisaKuota">-</span>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <div class="small fw-semibold text-secondary mb-2">Ketentuan Subsidi</div>
                        <ul class="list-unstyled small text-secondary mb-0">
                            <li class="d-flex justify-content-between mb-1">
                                <span>RT_Desil_1_2</span>
                                <span class="badge bg-success-subtle text-success-emphasis">50%</span>
                            </li>
                            <li class="d-flex justify-content-between mb-1">
                                <span>RT_Desil_3_4</span>
                                <span class="badge bg-success-subtle text-success-emphasis">30%</span>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span>UMKM_Mikro</span>
                                <span class="badge bg-success-subtle text-success-emphasis">25%</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectPenerima = document.getElementById('id_penerima');
    const selectKomoditas = document.getElementById('id_komoditas');
    const inputJumlah = document.getElementById('jumlah_beli');

    const satuanLabel = document.getElementById('satuanLabel');
    const jumlahHelper = document.getElementById('jumlahHelper');

    const alertStok = document.getElementById('alertStok');
    const alertStokText = document.getElementById('alertStokText');
    const alertKuota = document.getElementById('alertKuota');
    const alertKuotaText = document.getElementById('alertKuotaText');

    const rincianHargaSatuan = document.getElementById('rincianHargaSatuan');
    const rincianJumlah = document.getElementById('rincianJumlah');
    const rincianTotalNormal = document.getElementById('rincianTotalNormal');
    const rincianKategori = document.getElementById('rincianKategori');
    const rincianUnitSubsidi = document.getElementById('rincianUnitSubsidi');
    const rincianUnitNormal = document.getElementById('rincianUnitNormal');
    const rincianPotongan = document.getElementById('rincianPotongan');
    const rincianTotalBayar = document.getElementById('rincianTotalBayar');
    const rincianSisaKuota = document.getElementById('rincianSisaKuota');

    const formatter = new Intl.NumberFormat('id-ID');
    const formatRp = (nilai) => 'Rp ' + formatter.format(Math.max(0, Math.round(nilai)));

    function hitungUlang() {
        const optPenerima = selectPenerima.options[selectPenerima.selectedIndex];
        const optKomoditas = selectKomoditas.options[selectKomoditas.selectedIndex];

        const hasPenerima = optPenerima && optPenerima.value !== '';
        const hasKomoditas = optKomoditas && optKomoditas.value !== '';

        const kategoriLabel = hasPenerima ? (optPenerima.dataset.kategoriLabel || '-') : '-';
        const persenSubsidi = hasPenerima ? parseInt(optPenerima.dataset.persen || '0', 10) : 0;
        const sisaKuota = hasPenerima ? Math.max(0, parseInt(optPenerima.dataset.kuota || '0', 10)) : 0;

        const hargaNormal = hasKomoditas ? Math.max(0, parseInt(optKomoditas.dataset.harga || '0', 10)) : 0;
        const stok = hasKomoditas ? Math.max(0, parseInt(optKomoditas.dataset.stok || '0', 10)) : 0;
        const satuan = hasKomoditas ? (optKomoditas.dataset.satuan || 'unit') : 'unit';

        const rawJumlah = parseInt(inputJumlah.value || '0', 10);
        const jumlahBeli = Number.isNaN(rawJumlah) || rawJumlah < 0 ? 0 : rawJumlah;

        satuanLabel.textContent = satuan;
        rincianHargaSatuan.textContent = formatRp(hargaNormal);
        rincianJumlah.textContent = formatter.format(jumlahBeli) + ' ' + satuan;
        rincianKategori.textContent = hasPenerima ? `${kategoriLabel} (${persenSubsidi}%)` : '-';

        const unitBersubsidi = hasPenerima ? Math.min(jumlahBeli, sisaKuota) : 0;
        const unitNormal = hasPenerima ? Math.max(0, jumlahBeli - unitBersubsidi) : jumlahBeli;
        const totalHargaNormal = hargaNormal * jumlahBeli;
        const potonganSubsidi = hasPenerima && hasKomoditas
            ? Math.round((unitBersubsidi * hargaNormal * persenSubsidi) / 100)
            : 0;
        const totalBayar = Math.max(0, totalHargaNormal - potonganSubsidi);
        const sisaKuotaBaru = hasPenerima ? Math.max(0, sisaKuota - jumlahBeli) : null;

        rincianTotalNormal.textContent = formatRp(totalHargaNormal);
        rincianUnitSubsidi.textContent = formatter.format(unitBersubsidi) + ' ' + satuan;
        rincianUnitNormal.textContent = formatter.format(unitNormal) + ' ' + satuan;
        rincianPotongan.textContent = '- ' + formatRp(potonganSubsidi);
        rincianTotalBayar.textContent = formatRp(totalBayar);
        rincianSisaKuota.textContent = sisaKuotaBaru === null
            ? '-'
            : (sisaKuotaBaru === 0 ? '0 (kuota habis)' : formatter.format(sisaKuotaBaru));

        if (hasKomoditas && jumlahBeli > stok) {
            alertStokText.textContent = `Stok tidak mencukupi (tersedia ${formatter.format(stok)} ${satuan}).`;
            alertStok.classList.remove('d-none');
            inputJumlah.classList.add('is-invalid');
        } else {
            alertStok.classList.add('d-none');
            if (!inputJumlah.dataset.serverError) {
                inputJumlah.classList.remove('is-invalid');
            }
        }

        if (hasPenerima && jumlahBeli > 0 && jumlahBeli > sisaKuota) {
            alertKuotaText.textContent =
                `Jumlah melebihi sisa kuota (${formatter.format(sisaKuota)}). ` +
                `${formatter.format(unitBersubsidi)} ${satuan} mendapat subsidi ${persenSubsidi}%, ` +
                `${formatter.format(unitNormal)} ${satuan} dihitung harga normal.`;
            alertKuota.classList.remove('d-none');
        } else {
            alertKuota.classList.add('d-none');
        }

        if (hasKomoditas) {
            jumlahHelper.textContent = `Stok tersedia: ${formatter.format(stok)} ${satuan}.` +
                (hasPenerima ? ` Sisa kuota penerima: ${formatter.format(sisaKuota)}.` : '');
        } else {
            jumlahHelper.textContent = 'Masukkan jumlah barang yang akan ditebus.';
        }
    }

    inputJumlah.addEventListener('input', function () {
        delete inputJumlah.dataset.serverError;
        hitungUlang();
    });
    selectPenerima.addEventListener('change', hitungUlang);
    selectKomoditas.addEventListener('change', hitungUlang);

    @if ($errors->has('jumlah_beli'))
        inputJumlah.dataset.serverError = '1';
    @endif

    hitungUlang();
});
</script>
@endpush
