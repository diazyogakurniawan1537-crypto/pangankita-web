@php
    $fields = [
        'kode_komoditas' => ['Kode komoditas', 'text', 20],
        'nama_komoditas' => ['Nama komoditas', 'text', 100],
        'satuan' => ['Satuan (kg, liter, butir)', 'text', 20],
        'harga_normal' => ['Harga normal (Rp)', 'number', null],
        'stok' => ['Stok', 'number', null],
    ];
@endphp

@foreach ($fields as $name => [$label, $type, $max])
    <div class="mb-3">
        <label for="{{ $name }}" class="form-label">{{ $label }}</label>
        <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
            value="{{ old($name, $komoditas->$name ?? '') }}"
            class="form-control @error($name) is-invalid @enderror"
            @if ($max) maxlength="{{ $max }}" @else min="0" @endif required>
        @error($name)
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endforeach

<button type="submit" class="btn btn-emerald">{{ $submitLabel }}</button>
<a href="{{ route('komoditas.index') }}" class="btn btn-outline-secondary">Batal</a>
