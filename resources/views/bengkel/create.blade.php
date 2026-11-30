@extends('layouts.admin')

@section('title', 'Tambah Bengkel')

@section('content')
<div class="mb-6">
  <h1 class="text-2xl font-bold">Tambah Bengkel</h1>
  <p class="text-sm text-slate-500">Isi data bengkel mitra baru, lalu simpan.</p>
</div>

@if ($errors->any())
  <div class="mb-5 max-w-3xl rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
    Periksa kembali isian yang ditandai.
  </div>
@endif

<form action="{{ route('bengkel.store') }}" method="POST" novalidate
      class="max-w-3xl space-y-5 rounded-2xl bg-white p-6 shadow-sm">
  @csrf
  @include('bengkel._form', ['teksTombol' => 'Simpan bengkel'])
</form>
@endsection
