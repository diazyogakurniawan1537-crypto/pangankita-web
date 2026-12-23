@extends('layouts.app')

@section('title', 'Edit Penerima')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-semibold">Edit Data Penerima</h5>
        <small class="text-muted">Perbarui informasi untuk {{ $penerima->nama_penerima }}</small>
    </div>

    <div class="card-body">
        <form action="{{ route('penerima.update', $penerima->id_penerima) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            @include('penerima._form', [
                'penerima' => $penerima,
                'submitLabel' => 'Simpan Perubahan',
            ])
        </form>
    </div>
</div>
@endsection
