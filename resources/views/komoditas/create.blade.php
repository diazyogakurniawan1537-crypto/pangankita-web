@extends('layouts.app')

@section('title', 'Tambah Komoditas')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('komoditas.store') }}" method="POST" novalidate>
            @csrf
            @include('komoditas._form', ['submitLabel' => 'Simpan'])
        </form>
    </div>
</div>
@endsection
