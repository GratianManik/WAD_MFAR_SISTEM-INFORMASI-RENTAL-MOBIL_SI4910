@extends('layouts.admin')

@section('title', 'Tambah Paket Rental')

@section('content')

<h1>hallooo</h1>
<div class="header-title">
    <div>
        <h1>Tambah Paket Rental</h1>
        <p>Isi data paket rental baru</p>
    </div>
    <a href="{{ route('paket.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <form action="{{ route('paket.store') }}" method="POST">
        @csrf
        @include('paket._form')

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan Paket
        </button>
    </form>
</div>

@endsection