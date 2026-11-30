@extends('layouts.admin')

@section('title', 'Daftar Bengkel')

@section('content')
@php $flash = session('sukses') ?? session('success'); @endphp

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
  <div>
    <h1 class="text-2xl font-bold">Daftar Bengkel Mitra</h1>
    <p class="text-sm text-slate-500">Kelola bengkel langganan untuk perawatan armada.</p>
  </div>
  <a href="{{ route('bengkel.create') }}"
     class="rounded-xl bg-amber-400 px-5 py-2 text-sm font-medium text-white hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300">
    Tambah bengkel
  </a>
</div>

@if ($flash)
  <div class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
    {{ $flash }}
  </div>
@endif

<form method="GET" action="{{ route('bengkel.index') }}" class="mb-5 flex flex-wrap gap-2">
  <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, kota, atau jenis layanan..."
         class="w-full max-w-md rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200">
  <button type="submit"
          class="rounded-xl border border-slate-200 bg-white px-5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
    Cari
  </button>
  @if ($q)
    <a href="{{ route('bengkel.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:text-amber-600">Reset</a>
  @endif
</form>

<div class="overflow-x-auto rounded-2xl bg-white p-6 shadow-sm">
  <table class="w-full text-left text-sm">
    <thead>
      <tr class="border-b border-slate-100 text-slate-500">
        <th class="pb-3 pr-4 font-medium">#</th>
        <th class="pb-3 pr-4 font-medium">Nama Bengkel</th>
        <th class="pb-3 pr-4 font-medium">Kota</th>
        <th class="pb-3 pr-4 font-medium">Telepon</th>
        <th class="pb-3 pr-4 font-medium">Layanan</th>
        <th class="pb-3 pr-4 font-medium">Status</th>
        <th class="pb-3 text-right font-medium">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($bengkels as $i => $b)
        <tr class="border-b border-slate-100 last:border-0">
          <td class="py-3 pr-4 text-slate-500">{{ $bengkels->firstItem() + $i }}</td>
          <td class="py-3 pr-4 font-semibold">{{ $b->nama_bengkel }}</td>
          <td class="py-3 pr-4">{{ $b->kota }}</td>
          <td class="py-3 pr-4">{{ $b->nomor_telepon }}</td>
          <td class="py-3 pr-4">{{ $b->jenis_layanan }}</td>
          <td class="py-3 pr-4">
            <span @class([
              'rounded-full px-3 py-1 text-xs font-medium',
              'bg-emerald-50 text-emerald-700' => $b->status === 'Aktif',
              'bg-slate-100 text-slate-600' => $b->status !== 'Aktif',
            ])>{{ $b->status }}</span>
          </td>
          <td class="py-3">
            <div class="flex items-center justify-end gap-2">
              <a href="{{ route('bengkel.show', $b) }}" title="Detail" aria-label="Detail {{ $b->nama_bengkel }}"
                 class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-slate-700 hover:text-white hover:ring-slate-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
              </a>

              <a href="{{ route('bengkel.edit', $b) }}" title="Edit" aria-label="Edit {{ $b->nama_bengkel }}"
                 class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-amber-400 hover:text-white hover:ring-amber-400">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                </svg>
              </a>

              <form action="{{ route('bengkel.destroy', $b) }}" method="POST"
                    onsubmit="return confirm(@js('Hapus bengkel '.$b->nama_bengkel.'? Data tidak bisa dikembalikan.'))">
                @csrf
                @method('DELETE')
                <button type="submit" title="Delete" aria-label="Hapus {{ $b->nama_bengkel }}"
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-red-500 hover:text-white hover:ring-red-500">
                  <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                  </svg>
                </button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="py-8 text-center text-slate-400">
            Belum ada bengkel. Tambahkan lewat tombol di atas.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">{{ $bengkels->links() }}</div>
@endsection
