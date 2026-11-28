@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $bulan   = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $tinggi  = [40, 55, 45, 70, 60, 85, 75, 90, 65, 80, 95, 70];

    $populer = [
        ['nama' => 'Toyota Avanza',  'sewa' => 48, 'persen' => 90],
        ['nama' => 'Honda Brio',     'sewa' => 41, 'persen' => 78],
        ['nama' => 'Toyota Innova',  'sewa' => 35, 'persen' => 66],
        ['nama' => 'Mitsubishi Xpander', 'sewa' => 27, 'persen' => 50],
    ];

    $transaksi = [
        ['kode' => '#TRX-1024', 'nama' => 'Budi Santoso', 'mobil' => 'Toyota Avanza', 'tgl' => '26 Nov 2026', 'total' => 'Rp 450.000', 'status' => 'Selesai'],
        ['kode' => '#TRX-1023', 'nama' => 'Siti Aminah',  'mobil' => 'Honda Brio',    'tgl' => '25 Nov 2026', 'total' => 'Rp 380.000', 'status' => 'Berjalan'],
        ['kode' => '#TRX-1022', 'nama' => 'Rafi Pratama', 'mobil' => 'Toyota Innova', 'tgl' => '25 Nov 2026', 'total' => 'Rp 700.000', 'status' => 'Menunggu'],
        ['kode' => '#TRX-1021', 'nama' => 'Dewi Lestari', 'mobil' => 'Xpander',       'tgl' => '24 Nov 2026', 'total' => 'Rp 550.000', 'status' => 'Selesai'],
    ];

    $badge = [
        'Selesai'  => 'bg-emerald-100 text-emerald-700',
        'Berjalan' => 'bg-sky-100 text-sky-700',
        'Menunggu' => 'bg-amber-100 text-amber-700',
    ];
@endphp

<div class="space-y-4">

    {{-- Header halaman --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Dashboard</h1>
            <p class="text-sm text-zinc-500">Ringkasan aktivitas rental hari ini.</p>
        </div>
        {{-- <a href="#" class="inline-flex items-center gap-2 rounded-xl bg-zinc-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
            <span class="text-amber-400">+</span> Tambah Kendaraan
        </a> --}}
    </div>

    {{-- Kartu statistik --}}
    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-stat-card dark label="Total Kendaraan" :value="$stats['kendaraan']" trend="+12%"
            icon="M5 17h14M6 17l1-6h10l1 6M8 17v2m8-2v2" />
        <x-stat-card label="Total Driver" :value="$stats['driver']" trend="+4%"
            icon="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0" />
        <x-stat-card label="Total Paket" :value="$stats['paket']"
            icon="M20 7l-8-4-8 4v10l8 4 8-4V7z" />
        <x-stat-card label="Total Booking" :value="$stats['booking']" trend="+18%"
            icon="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
    </section>


    {{-- <section class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-zinc-200/70 lg:col-span-2">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-semibold">Grafik Pendapatan</h3>
                    <p class="text-xs text-zinc-500">Pendapatan bulanan tahun 2026</p>
                </div>
                <span class="rounded-lg bg-stone-100 px-3 py-1 text-xs font-medium text-zinc-600">2026</span>
            </div>

            <div class="mt-6 flex h-52 items-end gap-2 sm:gap-3">
                @foreach ($tinggi as $i => $h)
                    <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                        <div @class([
                            'w-full rounded-t-lg transition-all duration-300',
                            'bg-amber-400' => $h === max($tinggi),
                            'bg-zinc-200 group-hover:bg-amber-300' => $h !== max($tinggi),
                        ]) style="height: {{ $h }}%"></div>
                        <span class="text-[10px] text-zinc-400">{{ $bulan[$i] }}</span>
                    </div>
                @endforeach
            </div>
        </div> --}}

        
        {{-- <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-zinc-200/70">
            <h3 class="font-semibold">Status Armada</h3>
            <p class="text-xs text-zinc-500">Kondisi kendaraan saat ini</p>

            <div class="mt-6 flex justify-center">
                <div class="relative h-40 w-40 rounded-full"
                     style="background: conic-gradient(#fbbf24 0 55%, #34d399 55% 85%, #fb7185 85% 100%)">
                    <div class="absolute inset-5 flex flex-col items-center justify-center rounded-full bg-white">
                        <span class="text-2xl font-bold">{{ $stats['kendaraan'] }}</span>
                        <span class="text-[11px] text-zinc-500">Kendaraan</span>
                    </div>
                </div>
            </div>

            <ul class="mt-6 space-y-2 text-sm">
                <li class="flex items-center justify-between">
                    <span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>Disewa</span>
                    <span class="font-semibold">55%</span>
                </li>
                <li class="flex items-center justify-between">
                    <span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>Tersedia</span>
                    <span class="font-semibold">30%</span>
                </li>
                <li class="flex items-center justify-between">
                    <span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>Servis</span>
                    <span class="font-semibold">15%</span>
                </li>
            </ul>
        </div>
    </section> --}}

   
    {{-- <section class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-zinc-200/70">
            <h3 class="font-semibold">Kendaraan Terpopuler</h3>
            <p class="text-xs text-zinc-500">Berdasarkan jumlah sewa</p>

            <ul class="mt-5 space-y-5">
                @foreach ($populer as $i => $v)
                    <li>
                        <div class="flex items-center justify-between text-sm">
                            <span class="flex items-center gap-3">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-zinc-900 text-xs font-bold text-amber-400">
                                    {{ $i + 1 }}
                                </span>
                                <span class="font-medium">{{ $v['nama'] }}</span>
                            </span>
                            <span class="text-xs text-zinc-500">{{ $v['sewa'] }}x sewa</span>
                        </div>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-stone-100">
                            <div class="h-full rounded-full bg-amber-400" style="width: {{ $v['persen'] }}%"></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div> --}}

      
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-zinc-200/70 lg:col-span-2">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-semibold">Transaksi Terbaru</h3>
                    <p class="text-xs text-zinc-500">4 transaksi terakhir</p>
                </div>
                <a href="#" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Lihat semua</a>
            </div>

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
                        @foreach ($transaksi as $t)
                            <tr class="transition hover:bg-stone-50">
                                <td class="py-3 font-medium text-zinc-900">{{ $t['kode'] }}</td>
                                <td class="py-3">
                                    <p>{{ $t['nama'] }}</p>
                                    <p class="text-xs text-zinc-400">{{ $t['tgl'] }}</p>
                                </td>
                                <td class="py-3 text-zinc-600">{{ $t['mobil'] }}</td>
                                <td class="py-3 font-semibold">{{ $t['total'] }}</td>
                                <td class="py-3">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $badge[$t['status']] }}">
                                        {{ $t['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
@endsection