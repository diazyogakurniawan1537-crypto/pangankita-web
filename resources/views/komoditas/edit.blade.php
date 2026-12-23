@extends('layouts.app')

@section('title', 'Edit Komoditas')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('komoditas.update', $komoditas->id_komoditas) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            @include('komoditas._form', ['submitLabel' => 'Simpan perubahan'])
        </form>
    </div>
</div>
@endsection
