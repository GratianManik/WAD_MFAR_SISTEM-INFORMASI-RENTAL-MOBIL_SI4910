@extends('layouts.admin')

@section('content')
@php
    $editing = isset($kendaraan);
    // nilai input: old() dulu, kalau tidak ada pakai data kendaraan saat edit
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

  {{-- Form --}}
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

  {{-- List kendaraan --}}
  <div class="rounded-2xl bg-white p-6 shadow-sm">
    <h2 class="mb-4 font-semibold">List Kendaraan</h2>

    <div class="space-y-3">
      @forelse($kendaraans as $k)
        <div @class([
          'rounded-xl p-3',
          'bg-slate-50' => ! ($editing && $kendaraan->id === $k->id),
          'bg-amber-50 ring-1 ring-amber-300' => $editing && $kendaraan->id === $k->id,
        ])>
          <div class="flex items-center gap-3">
            @if($k->foto)
              <img src="{{ asset('storage/'.$k->foto) }}" alt="{{ $k->merk }}"
                   class="h-12 w-16 shrink-0 rounded-lg object-cover">
            @else
              <div class="flex h-12 w-16 shrink-0 items-center justify-center rounded-lg bg-slate-200 text-xs text-slate-400">
                Tanpa foto
              </div>
            @endif

            <div class="min-w-0 flex-1">
              <p class="truncate text-sm font-semibold">{{ $k->merk }}</p>
              <p class="mt-0.5 inline-block rounded-md bg-white px-2 py-0.5 text-xs font-medium text-slate-700 ring-1 ring-slate-200">
                {{ $k->nomor_plat }}
              </p>
            </div>
          </div>

          <div class="mt-3 flex gap-2">
            <a href="{{ route('admin.kendaraan.edit', $k) }}"
               class="flex-1 rounded-lg bg-amber-400 py-1.5 text-center text-xs font-semibold text-white hover:bg-amber-500">
              Edit
            </a>
            <form action="{{ route('admin.kendaraan.destroy', $k) }}" method="POST" class="flex-1"
                  onsubmit="return confirm('Hapus kendaraan {{ $k->merk }} ({{ $k->nomor_plat }})? Data tidak bisa dikembalikan.')">
              @csrf
              @method('DELETE')
              <button type="submit"
                      class="w-full rounded-lg bg-red-500 py-1.5 text-xs font-semibold text-white hover:bg-red-600">
                Delete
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