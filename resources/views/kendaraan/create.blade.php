@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Tambah Kendaraan</h1>

@if(session('success'))
  <div class="mb-4 rounded-lg bg-green-100 text-green-700 px-4 py-2">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

  {{-- Form --}}
 <form action="{{ route('admin.kendaraan.store') }}" method="POST" enctype="multipart/form-data"
        class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-6 space-y-4">
    @csrf

    <div class="grid grid-cols-2 gap-4">
      <div>
        <label class="text-sm font-medium">Merk Kendaraan</label>
        <input type="text" name="merk" value="{{ old('merk') }}"
               class="mt-1 w-full rounded-lg border px-3 py-2">
        @error('merk')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
      </div>
      <div>
        <label class="text-sm font-medium">Plat Kendaraan</label>
        <input type="text" name="nomor_plat" value="{{ old('nomor_plat') }}"
               class="mt-1 w-full rounded-lg border px-3 py-2">
        @error('nomor_plat')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
      </div>
      <div>
        <label class="text-sm font-medium">Tahun Keluar</label>
        <input type="number" name="tahun_pembuatan" value="{{ old('tahun_pembuatan') }}"
               class="mt-1 w-full rounded-lg border px-3 py-2">
        @error('tahun_pembuatan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
      </div>
      <div>
        <label class="text-sm font-medium">Transmisi</label>
        <select name="tipe_transmisi" class="mt-1 w-full rounded-lg border px-3 py-2">
          <option value="Manual">Manual</option>
          <option value="Automatic">Automatic</option>
        </select>
      </div>
    </div>

    <div>
      <label class="text-sm font-medium">Foto Kendaraan</label>
      <input type="file" name="foto" accept="image/*"
             class="mt-1 w-full rounded-lg border border-dashed px-3 py-10">
      @error('foto')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <button type="submit" class="rounded-lg bg-indigo-500 text-white px-5 py-2">Simpan</button>
  </form>

  {{-- List Kendaraan --}}
  <div class="bg-white rounded-2xl shadow-sm p-6">
    <h2 class="font-semibold mb-4">List Kendaraan</h2>
    <div class="space-y-3">
      @forelse($kendaraans as $k)
        <div class="flex items-center gap-3 rounded-xl bg-gray-50 p-3">
          @if($k->foto)
            <img src="{{ asset('storage/'.$k->foto) }}" class="h-10 w-14 rounded object-cover">
          @endif
          <div class="flex-1">
            <p class="text-sm font-medium">{{ $k->merk }}</p>
            <p class="text-xs text-gray-500">{{ $k->nomor_plat }}</p>
          </div>
        </div>
      @empty
        <p class="text-sm text-gray-400">Belum ada kendaraan.</p>
      @endforelse
    </div>
  </div>

</div>
@endsection