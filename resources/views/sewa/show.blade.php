@extends('layouts.user')

@section('nav_extra')
  {{-- <a href="#ketentuan">Ketentuan</a> --}}
   <a href="{{ route('sewa.riwayat') }}"
       class="text-sm font-medium text-zinc-600 hover:text-blue-600">
        Riwayat Penyewaan
    </a>
@endsection

@section('main_class', '')

@section('content')
@php $paket = $kendaraan->paketRental; @endphp
<div class="mx-auto w-full max-w-6xl flex-1 px-5 py-5">
  <nav aria-label="Breadcrumb" class="mb-5 flex gap-2 text-xs text-zinc-400">
    {{-- <a href="{{ route('home') }}">Beranda</a><span>/</span> --}}
    <a href="{{ route('sewa.index') }}">Mobil</a><span>/</span>
    <span class="text-zinc-800">{{ $kendaraan->merk }}</span>
  </nav>

  <div class="grid gap-10 md:grid-cols-2">
    <figure>
      <div class="flex aspect-[10/11] items-center justify-center overflow-hidden rounded-xl bg-white p-6">
        @if($kendaraan->foto)
          <img src="{{ asset('storage/'.$kendaraan->foto) }}" alt="{{ $kendaraan->merk }}" class="h-full w-full object-contain">
        @else
          <span class="text-sm text-zinc-400">Belum ada foto</span>
        @endif
      </div>
      <figcaption class="mt-2 text-right text-xs text-zinc-400">{{ $kendaraan->merk }} ({{ $kendaraan->nomor_plat }})</figcaption>
    </figure>

    <section class="md:pl-4 md:pt-3">
      <span class="rounded bg-blue-50 text-blue-600 px-2 py-1 text-xs font-semibold">{{ $paket->jenis_paket }}</span>
      <h1 class="mt-3 text-4xl font-medium tracking-tight">{{ $kendaraan->merk }}</h1>
      <p class="mt-2 text-lg font-semibold">Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>
      <p class="mt-2 max-w-sm text-sm leading-6 text-zinc-500">
        {{ $kendaraan->merk }} keluaran {{ $kendaraan->tahun_pembuatan }} dengan transmisi {{ strtolower($kendaraan->tipe_transmisi) }}, disewakan per {{ $paket->durasi }} hari.
      </p>

      <hr class="my-5 border-zinc-200">

      <p class="mb-2 text-sm">Paket</p>
      <div class="flex flex-wrap gap-2 text-sm">
        <span class="rounded-lg bg-blue-600 text-white px-4 py-2 font-semibold">{{ $paket->nama_paket }}</span>
        <span class="rounded-lg border border-zinc-300 px-4 py-2">{{ $paket->durasi }} hari</span>
        <span class="rounded-lg border border-zinc-300 px-4 py-2">{{ $kendaraan->tipe_transmisi }}</span>
      </div>

      <form method="POST" action="{{ route('sewa.store', $kendaraan) }}" class="mt-4">
        @csrf
        <label for="tanggal_mulai" class="text-sm">Tanggal mulai sewa</label>
        <input id="tanggal_mulai" type="date" name="tanggal_mulai" required min="{{ now()->toDateString() }}" value="{{ old('tanggal_mulai') }}"
               class="mt-2 w-full rounded-lg border border-zinc-300 bg-transparent px-3 py-2">
        @error('tanggal_mulai')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror

        <div class="mt-4 flex gap-2">
          <button class="flex-1 rounded-lg bg-blue-600 py-3 text-sm font-semibold text-white hover:bg-blue-700">Sewa sekarang</button>
          <a href="{{ route('sewa.index') }}" class="w-32 rounded-lg border border-zinc-300 py-3 text-center text-sm font-semibold">Kembali</a>
        </div>
      </form>
      <p class="mt-3 text-xs text-blue-600">● Jadwal mobil dicek otomatis saat kamu menyewa</p>

      <hr class="my-5 border-zinc-200">

      <h2 id="ketentuan" class="text-base font-semibold">Ketentuan sewa</h2>
      <p class="mt-2 whitespace-pre-line text-sm leading-6 text-zinc-500">{{ $paket->ketentuan ?: 'Belum ada ketentuan khusus untuk paket ini.' }}</p>
    </section>
  </div>
</div>
@endsection


