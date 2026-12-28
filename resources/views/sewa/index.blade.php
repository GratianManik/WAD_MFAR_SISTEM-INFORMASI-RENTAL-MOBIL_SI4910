@extends('layouts.user')

@section('main_class', '')
@section('nav_extra')
  {{-- <a href="#ketentuan">Ketentuan</a> --}}
   <a href="{{ route('sewa.riwayat') }}"
       class="text-sm font-medium text-zinc-600 hover:text-blue-600">
        Riwayat Penyewaan
    </a>
@endsection

@section('topbar')
  <div class="mx-5 my-3 flex max-w-md items-center gap-2 rounded-lg border border-zinc-200 bg-zinc-50 py-1 pl-3 pr-1 focus-within:border-blue-500 focus-within:bg-white">
    <svg class="h-4 w-4 shrink-0 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3-3"/></svg>
    <input form="filter" type="search" name="cari" value="{{ request('cari') }}" placeholder="Cari mobil" aria-label="Cari mobil" class="min-w-0 flex-1 bg-transparent py-1 text-sm outline-none">
    <button form="filter" class="rounded-md bg-blue-600 px-4 py-1.5 text-sm font-semibold text-white hover:bg-blue-700">Cari</button>
  </div>
@endsection

@section('content')
@php $head = 'flex cursor-pointer items-center justify-between px-5 py-4 text-sm font-semibold'; @endphp
<div class="md:flex">
  <form id="filter" method="GET" action="{{ route('sewa.index') }}" class="bg-zinc-50 md:w-64 md:shrink-0 md:border-r md:border-zinc-200">
    <details class="border-b border-zinc-200" open>
      <summary class="{{ $head }}">Harga sewa <span>+</span></summary>
      <div class="grid grid-cols-2 gap-2 px-5 pb-4">
        @foreach(['min' => 'Dari (Rp)', 'max' => 'Sampai (Rp)'] as $name => $label)
          <label class="rounded bg-white px-3 py-2 text-xs text-zinc-400 shadow-sm">{{ $label }}
            <input type="number" min="0" name="{{ $name }}" value="{{ request($name) }}" class="w-full text-sm font-semibold text-zinc-800 outline-none">
          </label>
        @endforeach
      </div>
    </details>

    <details class="border-b border-zinc-200" @if(request('transmisi')) open @endif>
      <summary class="{{ $head }}">Transmisi <span>+</span></summary>
      <div class="space-y-2 px-5 pb-4 text-sm">
        @foreach(['' => 'Semua', 'Manual' => 'Manual', 'Automatic' => 'Automatic'] as $val => $label)
          <label class="flex gap-2"><input type="radio" name="transmisi" value="{{ $val }}" class="accent-blue-600" @checked(request('transmisi', '') === $val)> {{ $label }}</label>
        @endforeach
      </div>
    </details>

    <details class="border-b border-zinc-200" @if(request('jenis')) open @endif>
      <summary class="{{ $head }}">Jenis paket <span>+</span></summary>
      <div class="space-y-2 px-5 pb-4 text-sm">
        @foreach($jenisPaket as $jenis)
          <label class="flex gap-2"><input type="checkbox" name="jenis[]" value="{{ $jenis }}" class="accent-blue-600" @checked(in_array($jenis, (array) request('jenis')))> {{ $jenis }}</label>
        @endforeach
      </div>
    </details>

    <details class="border-b border-zinc-200" @if(request('urut')) open @endif>
      <summary class="{{ $head }}">Urutkan <span>+</span></summary>
      <div class="px-5 pb-4">
        <select name="urut" aria-label="Urutkan" class="w-full rounded bg-white px-3 py-2 text-sm shadow-sm">
          @foreach(['terbaru' => 'Terbaru', 'murah' => 'Termurah', 'mahal' => 'Termahal'] as $val => $label)
            <option value="{{ $val }}" @selected(request('urut') === $val)>{{ $label }}</option>
          @endforeach
        </select>
      </div>
    </details>

    <div class="p-5">
      <p class="mb-3 text-sm">Mobil ditemukan: <b>{{ $kendaraans->total() }}</b></p>
      <div class="flex gap-2">
        <button class="flex-1 rounded bg-blue-600 py-2 text-sm font-semibold text-white hover:bg-blue-700">Tampilkan</button>
        <a href="{{ route('sewa.index') }}" aria-label="Reset filter" class="rounded bg-blue-50 px-4 py-2 text-sm text-blue-600">✕</a>
      </div>
    </div>
  </form>

  <section class="flex-1 p-5">
    @if(session('success'))
      <div class="mb-4 rounded bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
      @forelse($kendaraans as $k)
        <article class="flex flex-col rounded bg-white p-5 shadow-sm">
          <p class="text-xs text-zinc-400">{{ $k->nomor_plat }}</p>
          <h2 class="truncate font-bold">{{ $k->merk }} ({{ $k->tahun_pembuatan }})</h2>

          @if($k->foto)
            <img src="{{ asset('storage/'.$k->foto) }}" alt="{{ $k->merk }}" class="my-4 aspect-square w-full rounded object-cover">
          @else
            <div class="my-4 flex aspect-square items-center justify-center rounded bg-zinc-100 text-sm text-zinc-400">Belum ada foto</div>
          @endif

          <dl class="mb-4 grid grid-cols-2 gap-2 text-xs">
            <div><dt class="inline text-zinc-400">Transmisi:</dt> <dd class="inline font-semibold">{{ $k->tipe_transmisi }}</dd></div>
            <div><dt class="inline text-zinc-400">Durasi:</dt> <dd class="inline font-semibold">{{ $k->paketRental->durasi }} hari</dd></div>
            <div class="col-span-2"><dt class="inline text-zinc-400">Paket:</dt> <dd class="inline font-semibold">{{ $k->paketRental->nama_paket }}</dd></div>
          </dl>

          <div class="mt-auto flex items-center justify-between gap-2">
            <p class="font-extrabold">Rp {{ number_format($k->paketRental->harga, 0, ',', '.') }}</p>
            <a href="{{ route('sewa.show', $k) }}" class="rounded bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">Lihat detail</a>
          </div>
        </article>
      @empty
        <p class="text-sm text-zinc-500">Tidak ada mobil yang cocok. Klik ✕ untuk reset filter.</p>
      @endforelse
    </div>
    <div class="mt-6">{{ $kendaraans->links() }}</div>
  </section>
</div>
@endsection