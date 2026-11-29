@extends('layouts.admin')

@section('content')
@php
    $editing = isset($kendaraan);
    $v = fn ($field) => old($field, $editing ? $kendaraan->$field : '');
@endphp

<div class="mb-6">
  <h1 class="text-2xl font-bold">{{ $editing ? 'Edit Kendaraan' : 'Tambah Kendaraan' }}</h1>
  <p class="text-sm text-slate-500">
    {{ $editing ? 'Ubah data kendaraan, lalu simpan perubahan.' : 'Isi data kendaraan baru, lalu simpan.' }}
  </p>
</div>

@if(session('success'))
  <div class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
    {{ session('success') }}
  </div>
@endif

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
  <form action="{{ $editing ? route('admin.kendaraan.update', $kendaraan) : route('admin.kendaraan.store') }}"
        method="POST" enctype="multipart/form-data"
        class="space-y-5 rounded-2xl bg-white p-6 shadow-sm lg:col-span-2">
    @csrf
    @if($editing) @method('PUT') @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
      <div>
        <label for="merk" class="text-sm font-medium">Merk Kendaraan</label>
        <input id="merk" type="text" name="merk" value="{{ $v('merk') }}"
               class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200">
        @error('merk')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="nomor_plat" class="text-sm font-medium">Plat Kendaraan</label>
        <input id="nomor_plat" type="text" name="nomor_plat" value="{{ $v('nomor_plat') }}"
               class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200">
        @error('nomor_plat')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="tahun_pembuatan" class="text-sm font-medium">Tahun Keluar</label>
        <input id="tahun_pembuatan" type="number" name="tahun_pembuatan" value="{{ $v('tahun_pembuatan') }}"
               min="1990" max="{{ date('Y') + 1 }}"
               class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200">
        @error('tahun_pembuatan')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
      </div>

      <div>
        <label for="tipe_transmisi" class="text-sm font-medium">Transmisi</label>
        <select id="tipe_transmisi" name="tipe_transmisi"
                class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200">
          <option value="Manual" @selected($v('tipe_transmisi') === 'Manual')>Manual</option>
          <option value="Automatic" @selected($v('tipe_transmisi') === 'Automatic')>Automatic</option>
        </select>
        @error('tipe_transmisi')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
      </div>
    </div>

    <div>
      <label for="foto" class="text-sm font-medium">Foto Kendaraan</label>
      <label for="foto"
             class="mt-1 flex h-44 cursor-pointer items-center justify-center overflow-hidden rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm text-slate-500 hover:border-amber-400">
        <img id="foto-preview"
             src="{{ $editing && $kendaraan->foto ? asset('storage/'.$kendaraan->foto) : '' }}"
             class="{{ $editing && $kendaraan->foto ? '' : 'hidden' }} h-full w-full object-cover"
             alt="Pratinjau foto kendaraan">
        <span id="foto-hint" class="{{ $editing && $kendaraan->foto ? 'hidden' : '' }}">
          Klik untuk memilih foto (maks. 2 MB)
        </span>
      </label>
      <input id="foto" type="file" name="foto" accept="image/*" class="sr-only">
      @if($editing && $kendaraan->foto)
        <p class="mt-1 text-xs text-slate-400">Kosongkan jika tidak ingin mengganti foto.</p>
      @endif
      @error('foto')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
    </div>

    <div class="flex justify-end gap-3">
      @if($editing)
        <a href="{{ route('admin.kendaraan.create') }}"
           class="rounded-xl border border-slate-200 px-5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
          Batal
        </a>
      @endif
      <button type="submit"
              class="rounded-xl bg-amber-400 px-6 py-2 font-medium text-white hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300">
        {{ $editing ? 'Simpan perubahan' : 'Simpan kendaraan' }}
      </button>
    </div>
  </form>


  <div class="rounded-2xl bg-white p-6 shadow-sm">
    <h2 class="mb-4 font-semibold">List Kendaraan</h2>

    <div class="space-y-3">
      @forelse($kendaraans as $k)
        <div @class([
          'flex items-center justify-between gap-3 rounded-xl px-4 py-3',
          'bg-slate-100' => ! ($editing && $kendaraan->id === $k->id),
          'bg-amber-50 ring-1 ring-amber-300' => $editing && $kendaraan->id === $k->id,
        ])>
          
          <div class="min-w-0">
            <p class="truncate text-sm font-semibold">{{ $k->merk }}</p>
            <p class="text-xs text-slate-500">{{ $k->nomor_plat }}</p>
          </div>

        
          <div class="flex shrink-0 items-center gap-2">
            <a href="{{ route('admin.kendaraan.edit', $k) }}"
               title="Edit" aria-label="Edit {{ $k->merk }}"
               class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-amber-400 hover:text-white hover:ring-amber-400">
              <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
              </svg>
            </a>

            <form action="{{ route('admin.kendaraan.destroy', $k) }}" method="POST"
                  onsubmit="return confirm(@js('Hapus kendaraan '.$k->merk.' ('.$k->nomor_plat.')? Data tidak bisa dikembalikan.'))">
              @csrf
              @method('DELETE')
              <button type="submit" title="Delete" aria-label="Hapus {{ $k->merk }}"
                      class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-red-500 hover:text-white hover:ring-red-500">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                </svg>
              </button>
            </form>
          </div>
        </div>
      @empty
        <p class="text-sm text-slate-400">Belum ada kendaraan. Tambahkan lewat form di samping.</p>
      @endforelse
    </div>
  </div>
</div>

<script>
  document.getElementById('foto').addEventListener('change', function (e) {
    const file = e.target.files[0];
    const img = document.getElementById('foto-preview');
    const hint = document.getElementById('foto-hint');
    if (!file) return;
    img.src = URL.createObjectURL(file);
    img.classList.remove('hidden');
    hint.classList.add('hidden');
  });
</script>
@endsection