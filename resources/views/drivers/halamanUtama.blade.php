@extends('layouts.admin')

@section('content')

<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">Driver / Pengemudi</h1>
        <p class="text-sm text-slate-500">
            Kelola data profil driver, SIM, kontak, dan alamat.
        </p>
    </div>

    <a href="{{ route('drivers.create') }}"
       class="rounded-xl bg-amber-400 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-amber-500">
        + Tambah Driver
    </a>
</div>

@if(session('success'))
    <div class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
    </div>
@endif

<div class="rounded-2xl bg-white p-6 shadow-sm">
    <div class="mb-5">
        <h2 class="font-semibold text-slate-800">Daftar Data Driver</h2>
        <p class="text-sm text-slate-500">
            Seluruh data driver yang terdaftar di sistem rental mobil.
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-left text-slate-500">
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama Lengkap</th>
                    <th class="px-4 py-3">Gender</th>
                    <th class="px-4 py-3">Nomor SIM</th>
                    <th class="px-4 py-3">Jenis SIM</th>
                    <th class="px-4 py-3">No. HP</th>
                    <th class="px-4 py-3">Alamat</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($drivers as $index => $row)
                    <tr class="border-b border-slate-100 hover:bg-slate-50">
                        <td class="px-4 py-4">{{ $index + 1 }}</td>

                        <td class="px-4 py-4 font-semibold text-slate-800">
                            {{ $row->nama }}
                        </td>

                        <td class="px-4 py-4">{{ $row->gender }}</td>
                        <td class="px-4 py-4">{{ $row->no_sim }}</td>

                        <td class="px-4 py-4">
                            <span class="rounded-lg bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">
                                {{ $row->jenis_sim }}
                            </span>
                        </td>

                        <td class="px-4 py-4">{{ $row->no_hp }}</td>

                        <td class="px-4 py-4 max-w-xs">
                            {{ $row->alamat }}
                        </td>

                        <td class="px-4 py-4">
                            <div class="flex items-center justify-center gap-2">

                                <a href="{{ route('drivers.edit', $row->id) }}"
                                   title="Edit"
                                   class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-amber-400 hover:text-white hover:ring-amber-400">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                         stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                                    </svg>
                                </a>

                                <form action="{{ route('drivers.destroy', $row->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus driver ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            title="Hapus"
                                            class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-600 shadow-sm ring-1 ring-slate-200 transition hover:bg-red-500 hover:text-white hover:ring-red-500">

                                        <svg class="h-4 w-4" fill="none" stroke="currentColor"
                                             stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                        </svg>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-10 text-center text-slate-400">
                            Belum ada data driver. Silakan tambahkan driver baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection