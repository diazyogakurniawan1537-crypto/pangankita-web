@extends('layouts.app')

@section('title', 'Tambah Penerima')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-semibold">Tambah Penerima Baru</h5>
        <small class="text-muted">Lengkapi data penerima manfaat pangan bersubsidi</small>
    </div>

    <div class="card-body">
        <form action="{{ route('penerima.store') }}" method="POST" novalidate>
            @csrf
            @include('penerima._form', [
                'submitLabel' => 'Simpan',
            ])
        </form>
    </div>
</div>
@endsection
