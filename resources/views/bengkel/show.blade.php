@extends('layouts.admin')

@section('title', 'Detail Bengkel')

@section('content')
<div class="mb-6">
  <h1 class="text-2xl font-bold">Detail Bengkel</h1>
  <p class="text-sm text-slate-500">Informasi lengkap bengkel mitra.</p>
</div>

<div class="max-w-3xl rounded-2xl bg-white p-6 shadow-sm">
  <div class="mb-5 flex items-start justify-between gap-3">
    <h2 class="text-lg font-semibold">{{ $bengkel->nama_bengkel }}</h2>
    <span @class([
      'shrink-0 rounded-full px-3 py-1 text-xs font-medium',
      'bg-emerald-50 text-emerald-700' => $bengkel->status === 'Aktif',
      'bg-slate-100 text-slate-600' => $bengkel->status !== 'Aktif',
    ])>{{ $bengkel->status }}</span>
  </div>

  <dl class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
      <dt class="text-xs text-slate-500">Alamat</dt>
      <dd class="mt-1 text-sm font-medium">{{ $bengkel->alamat }}</dd>
    </div>
    <div>
      <dt class="text-xs text-slate-500">Kota</dt>
      <dd class="mt-1 text-sm font-medium">{{ $bengkel->kota }}</dd>
    </div>
    <div>
      <dt class="text-xs text-slate-500">Nomor Telepon</dt>
      <dd class="mt-1 text-sm font-medium">{{ $bengkel->nomor_telepon }}</dd>
    </div>
    <div>
      <dt class="text-xs text-slate-500">Email</dt>
      <dd class="mt-1 text-sm font-medium">{{ $bengkel->email ?? '-' }}</dd>
    </div>
    <div>
      <dt class="text-xs text-slate-500">Jenis Layanan</dt>
      <dd class="mt-1 text-sm font-medium">{{ $bengkel->jenis_layanan }}</dd>
    </div>
    <div>
      <dt class="text-xs text-slate-500">Dibuat pada</dt>
      <dd class="mt-1 text-sm font-medium">{{ $bengkel->created_at?->format('d M Y, H:i') }}</dd>
    </div>
  </dl>

  <div class="mt-6 flex justify-end gap-3">
    <a href="{{ route('bengkel.index') }}"
       class="rounded-xl border border-slate-200 px-5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
      Kembali
    </a>
    <a href="{{ route('bengkel.edit', $bengkel) }}"
       class="rounded-xl bg-amber-400 px-6 py-2 font-medium text-white hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300">
      Ubah
    </a>
  </div>
</div>
@endsection
