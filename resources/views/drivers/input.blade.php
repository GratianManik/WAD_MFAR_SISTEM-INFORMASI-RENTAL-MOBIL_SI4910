@extends('layouts.admin')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">Tambah Driver</h1>
    <p class="text-sm text-slate-500">
        Input profil driver baru ke dalam sistem rental mobil.
    </p>
</div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

    {{-- FORM INPUT DRIVER --}}
    <form action="{{ route('drivers.store') }}"
          method="POST"
          class="space-y-5 rounded-2xl bg-white p-6 shadow-sm lg:col-span-2">

        @csrf

        <div>
            <h2 class="font-semibold text-slate-800">Formulir Driver Baru</h2>
            <p class="text-sm text-slate-500">
                Lengkapi data driver di bawah ini lalu klik Simpan Data.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div>
                <label for="nama" class="text-sm font-medium">Nama Lengkap</label>
                <input id="nama" type="text" name="nama"
                       value="{{ old('nama') }}"
                       placeholder="Masukkan nama lengkap"
                       required
                       class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200">
                @error('nama')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="gender" class="text-sm font-medium">Jenis Kelamin</label>
                <select id="gender" name="gender" required
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('gender')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="no_sim" class="text-sm font-medium">Nomor SIM</label>
                <input id="no_sim" type="text" name="no_sim"
                       value="{{ old('no_sim') }}"
                       placeholder="Masukkan nomor SIM"
                       required
                       class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200">
                @error('no_sim')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="jenis_sim" class="text-sm font-medium">Jenis SIM</label>
                <select id="jenis_sim" name="jenis_sim" required
                        class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200">
                    <option value="">Pilih Jenis SIM</option>
                    <option value="SIM A" {{ old('jenis_sim') == 'SIM A' ? 'selected' : '' }}>SIM A</option>
                    <option value="SIM B1" {{ old('jenis_sim') == 'SIM B1' ? 'selected' : '' }}>SIM B1</option>
                    <option value="SIM B2" {{ old('jenis_sim') == 'SIM B2' ? 'selected' : '' }}>SIM B2</option>
                </select>
                @error('jenis_sim')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="no_hp" class="text-sm font-medium">Nomor HP</label>
                <input id="no_hp" type="text" name="no_hp"
                       value="{{ old('no_hp') }}"
                       placeholder="Masukkan nomor HP"
                       required
                       class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200">
                @error('no_hp')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div>
            <label for="alamat" class="text-sm font-medium">Alamat</label>
            <textarea id="alamat" name="alamat" rows="4"
                      placeholder="Masukkan alamat lengkap"
                      required
                      class="mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200">{{ old('alamat') }}</textarea>
            @error('alamat')
                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('drivers.index') }}"
               class="rounded-xl border border-slate-200 px-5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                    class="rounded-xl bg-amber-400 px-6 py-2 font-medium text-white hover:bg-amber-500">
                Simpan Data
            </button>
        </div>

    </form>

    {{-- LIST DRIVER --}}
    <div class="rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="mb-4 font-semibold text-slate-800">List Driver</h2>

        <div class="space-y-3">
            @forelse($drivers as $d)
                <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-100 px-4 py-3">

                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-800">
                            {{ $d->nama }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $d->jenis_sim }} · {{ $d->no_hp }}
                        </p>
                    </div>

                    <a href="{{ route('drivers.edit', $d->id) }}"
                       class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-slate-600 shadow-sm ring-1 ring-slate-200 hover:bg-amber-400 hover:text-white"
                       title="Edit">

                        <svg class="h-4 w-4" fill="none" stroke="currentColor"
                             stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                        </svg>
                    </a>

                </div>
            @empty
                <p class="text-sm text-slate-400">
                    Belum ada driver terdaftar.
                </p>
            @endforelse
        </div>
    </div>

</div>

@endsection