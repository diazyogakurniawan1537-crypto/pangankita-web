<div class="row g-3">
    <div class="col-md-6">
        <label for="nik_nib" class="form-label fw-medium">
            NIK / NIB <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            id="nik_nib"
            name="nik_nib"
            value="{{ old('nik_nib', $penerima->nik_nib ?? '') }}"
            class="form-control @error('nik_nib') is-invalid @enderror"
            maxlength="20"
            inputmode="numeric"
            placeholder="Contoh: 3201011203900001"
            required
        >
        <div class="form-text">Isi 13–20 digit angka (NIK untuk Rumah Tangga atau NIB untuk UMKM Mikro).</div>
        @error('nik_nib')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="nama_penerima" class="form-label fw-medium">
            Nama Penerima <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            id="nama_penerima"
            name="nama_penerima"
            value="{{ old('nama_penerima', $penerima->nama_penerima ?? '') }}"
            class="form-control @error('nama_penerima') is-invalid @enderror"
            maxlength="100"
            placeholder="Masukkan nama lengkap penerima"
            required
        >
        @error('nama_penerima')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="kategori" class="form-label fw-medium">
            Kategori <span class="text-danger">*</span>
        </label>
        <select
            id="kategori"
            name="kategori"
            class="form-select @error('kategori') is-invalid @enderror"
            required
        >
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoriOptions as $value => $label)
                <option
                    value="{{ $value }}"
                    {{ old('kategori', $penerima->kategori ?? '') === $value ? 'selected' : '' }}
                >
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="sisa_kuota" class="form-label fw-medium">
            Sisa Kuota <span class="text-danger">*</span>
        </label>
        <input
            type="number"
            id="sisa_kuota"
            name="sisa_kuota"
            value="{{ old('sisa_kuota', $penerima->sisa_kuota ?? 0) }}"
            class="form-control @error('sisa_kuota') is-invalid @enderror"
            min="0"
            max="{{ \App\Models\Penerima::KUOTA_AWAL[old('kategori', $penerima->kategori ?? '')] ?? 10 }}"
            step="1"
            required
        >
        <div class="form-text">Maksimal 10 untuk Rumah Tangga, 20 untuk UMKM Mikro.</div>
        @error('sisa_kuota')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="no_hp" class="form-label fw-medium">
            No HP <span class="text-muted fw-normal">(opsional)</span>
        </label>
        <input
            type="text"
            id="no_hp"
            name="no_hp"
            value="{{ old('no_hp', $penerima->no_hp ?? '') }}"
            class="form-control @error('no_hp') is-invalid @enderror"
            maxlength="15"
            placeholder="Contoh: 081234567890"
        >
        @error('no_hp')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('penerima.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Batal
    </a>
    <button type="submit" class="btn btn-emerald">
        <i class="bi bi-check-lg me-1"></i> {{ $submitLabel ?? 'Simpan' }}
    </button>
</div>

@push('scripts')
<script>
    (function () {
        const kuotaAwal = @json(\App\Models\Penerima::KUOTA_AWAL);
        const kategoriSelect = document.getElementById('kategori');
        const sisaKuotaInput = document.getElementById('sisa_kuota');
        if (!kategoriSelect || !sisaKuotaInput) return;

        const syncMaxKuota = () => {
            sisaKuotaInput.max = kuotaAwal[kategoriSelect.value] ?? 10;
        };

        kategoriSelect.addEventListener('change', syncMaxKuota);
        syncMaxKuota();
    })();
</script>
@endpush
