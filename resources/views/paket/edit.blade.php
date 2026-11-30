@extends('layouts.admin')

@section('title', 'Edit Paket Rental')

@section('content')

<div class="header-title">
    <div>
        <h1>Edit Paket Rental</h1>
        <p>Perbarui data paket: {{ $paket->nama_paket }}</p>
    </div>
    <a href="{{ route('paket.index') }}" class="btn btn-secondary">
        <i class="bi bi-x-lg"></i> Batal
    </a>
</div>

<div class="card">
    <form action="{{ route('paket.update', $paket) }}" method="POST">
        @csrf
        @method('PUT')
        @include('paket._form')

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-arrow-repeat"></i> Update Paket
        </button>
    </form>
</div>

@endsection