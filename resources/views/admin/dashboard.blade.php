@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $badge = [
        'Selesai'  => 'bg-emerald-100 text-emerald-700',
        'Berjalan' => 'bg-sky-100 text-sky-700',
        'Menunggu' => 'bg-amber-100 text-amber-700',
        'Batal'    => 'bg-red-100 text-red-700',
    ];
@endphp

<div class="space-y-4">
    <div>
        <h1 class="text-2xl font-bold tracking-tight">Dashboard</h1>
        <p class="text-sm text-zinc-500">Ringkasan aktivitas rental hari ini.</p>
    </div>

    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-stat-card dark label="Total Kendaraan" :value="$stats['kendaraan']"
            icon="M5 17h14M6 17l1-6h10l1 6M8 17v2m8-2v2" />
        <x-stat-card label="Total Driver" :value="$stats['driver']"
            icon="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0" />
        <x-stat-card label="Total Paket" :value="$stats['paket']"
            icon="M20 7l-8-4-8 4v10l8 4 8-4V7z" />
        <x-stat-card label="Total Booking" :value="$stats['booking']"
            icon="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
    </section>

    <section class="grid gap-4 lg:grid-cols-3">
        {{-- Grafik booking --}}
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-zinc-200/70 lg:col-span-2">
            <h3 class="font-semibold">Booking per Bulan</h3>
            <p class="text-xs text-zinc-500">Tahun {{ now()->year }}</p>

            <div class="mt-4 flex h-48 gap-2">
                @foreach ($grafik as $g)
                    <div class="flex h-full flex-1 flex-col items-center gap-2">
                        <div class="flex w-full flex-1 items-end">
                            <div class="w-full rounded-t-md bg-amber-400" style="height: {{ $g['tinggi'] }}%"
                                 title="{{ $g['jumlah'] }} booking"></div>
                        </div>
                        <span class="text-[10px] text-zinc-400">{{ $g['bulan'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Mobil terpopuler --}}
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-zinc-200/70">
            <h3 class="font-semibold">Mobil Terpopuler</h3>
            <p class="text-xs text-zinc-500">Paling sering disewa</p>

            <div class="mt-4 space-y-4">
                @forelse ($populer as $m)
                    <div>
                        <div class="flex justify-between text-sm">
                            <span>{{ $m['nama'] }}</span>
                            <span class="text-zinc-500">{{ $m['sewa'] }}x</span>
                        </div>
                        <div class="mt-1 h-2 rounded-full bg-zinc-100">
                            <div class="h-2 rounded-full bg-amber-400" style="width: {{ $m['persen'] }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-zinc-400">Belum ada data.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Transaksi terbaru --}}
    <section class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-zinc-200/70">
        <h3 class="font-semibold">Transaksi Terbaru</h3>
        <p class="text-xs text-zinc-500">4 transaksi terakhir</p>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[520px] text-left text-sm">
                <thead>
                    <tr class="border-b border-zinc-100 text-xs uppercase tracking-wider text-zinc-400">
                        <th class="pb-3 font-medium">Kode</th>
                        <th class="pb-3 font-medium">Penyewa</th>
                        <th class="pb-3 font-medium">Kendaraan</th>
                        <th class="pb-3 font-medium">Total</th>
                        <th class="pb-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($transaksi as $t)
                        <tr class="transition hover:bg-stone-50">
                            <td class="py-3 font-medium text-zinc-900">{{ $t['kode'] }}</td>
                            <td class="py-3">
                                <p>{{ $t['nama'] }}</p>
                                <p class="text-xs text-zinc-400">{{ $t['tgl'] }}</p>
                            </td>
                            <td class="py-3 text-zinc-600">{{ $t['mobil'] }}</td>
                            <td class="py-3 font-semibold">{{ $t['total'] }}</td>
                            <td class="py-3">
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge[$t['status']] ?? 'bg-zinc-100 text-zinc-600' }}">
                                    {{ $t['status'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-zinc-400">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection