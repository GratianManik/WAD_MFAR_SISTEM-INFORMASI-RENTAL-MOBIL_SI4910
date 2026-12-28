
@extends('layouts.user')

@section('main_class', '')
@section('nav_extra')
  {{-- <a href="#ketentuan">Ketentuan</a> --}}
   <a href="{{ route('sewa.index') }}"
       class="text-sm font-medium text-zinc-600 hover:text-blue-600">
        Home
    </a>
@endsection

@section('content')
<div class="mx-auto w-full max-w-6xl flex-1 px-5 py-6">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-zinc-800">
            Riwayat Penyewaan
        </h1>
        <p class="mt-1 text-sm text-zinc-500">
            Daftar transaksi penyewaan kendaraan kamu.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @forelse($penyewaans as $sewa)
        <div class="mb-4 rounded-xl border border-zinc-200 bg-white p-5 shadow-sm">

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-lg text-zinc-800">
                        {{ $sewa->kendaraan->merk ?? 'Kendaraan' }}
                    </h2>
                    <p class="text-xs text-zinc-400">
                        {{ $sewa->kendaraan->nomor_plat ?? '-' }}
                    </p>
                </div>

                @php
                    $statusClass = match($sewa->status) {
                        'menunggu' => 'bg-yellow-100 text-yellow-700',
                        'disetujui' => 'bg-green-100 text-green-700',
                        'selesai' => 'bg-blue-100 text-blue-700',
                        'batal' => 'bg-red-100 text-red-700',
                        default => 'bg-zinc-100 text-zinc-600',
                    };
                @endphp

                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                    {{ ucfirst($sewa->status) }}
                </span>
            </div>

            <hr class="my-4 border-zinc-100">

            <div class="grid grid-cols-2 gap-4 text-sm md:grid-cols-4">
                <div>
                    <p class="text-zinc-400">Paket</p>
                    <p class="font-semibold">{{ $sewa->nama_paket }}</p>
                </div>

                <div>
                    <p class="text-zinc-400">Tanggal Mulai</p>
                    <p class="font-semibold">
                        {{ \Carbon\Carbon::parse($sewa->tanggal_mulai)->format('d/m/Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-zinc-400">Tanggal Selesai</p>
                    <p class="font-semibold">
                        {{ \Carbon\Carbon::parse($sewa->tanggal_selesai)->format('d/m/Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-zinc-400">Total Harga</p>
                    <p class="font-bold text-blue-600">
                        Rp {{ number_format($sewa->total_harga, 0, ',', '.') }}
                    </p>
                </div>
            </div>

        </div>
    @empty
        <div class="rounded-xl border border-dashed border-zinc-300 bg-white p-10 text-center">
            <h2 class="font-semibold text-zinc-700">
                Belum Ada Penyewaan
            </h2>

            <p class="mt-2 text-sm text-zinc-400">
                Kamu belum melakukan transaksi penyewaan mobil.
            </p>

            <a href="{{ route('sewa.index') }}"
               class="mt-5 inline-block rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                Cari Mobil
            </a>
        </div>
    @endforelse

    <div class="mt-5">
        {{ $penyewaans->links() }}
    </div>

</div>
@endsection
