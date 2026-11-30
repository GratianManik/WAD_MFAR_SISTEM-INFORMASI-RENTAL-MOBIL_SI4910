@php
    $b = $bengkel ?? null;
    $input = 'mt-1 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-200';
@endphp

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
  <div class="sm:col-span-2">
    <label for="nama_bengkel" class="text-sm font-medium">Nama Bengkel</label>
    <input id="nama_bengkel" type="text" name="nama_bengkel" maxlength="100"
           value="{{ old('nama_bengkel', $b->nama_bengkel ?? '') }}" class="{{ $input }}">
    @error('nama_bengkel')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
  </div>

  <div class="sm:col-span-2">
    <label for="alamat" class="text-sm font-medium">Alamat</label>
    <textarea id="alamat" name="alamat" rows="3" class="{{ $input }}">{{ old('alamat', $b->alamat ?? '') }}</textarea>
    @error('alamat')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
  </div>

  <div>
    <label for="kota" class="text-sm font-medium">Kota</label>
    <input id="kota" type="text" name="kota" maxlength="100"
           value="{{ old('kota', $b->kota ?? '') }}" class="{{ $input }}">
    @error('kota')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
  </div>

  <div>
    <label for="nomor_telepon" class="text-sm font-medium">Nomor Telepon</label>
    <input id="nomor_telepon" type="tel" name="nomor_telepon" maxlength="20"
           value="{{ old('nomor_telepon', $b->nomor_telepon ?? '') }}" class="{{ $input }}">
    @error('nomor_telepon')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
  </div>

  <div class="sm:col-span-2">
    <label for="email" class="text-sm font-medium">Email <span class="text-slate-400">(opsional)</span></label>
    <input id="email" type="email" name="email" maxlength="100"
           value="{{ old('email', $b->email ?? '') }}" class="{{ $input }}">
    @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
  </div>

  <div>
    <label for="jenis_layanan" class="text-sm font-medium">Jenis Layanan</label>
    <select id="jenis_layanan" name="jenis_layanan" class="{{ $input }}">
      <option value="">Pilih layanan</option>
      @foreach (\App\Models\Bengkel::DAFTAR_LAYANAN as $layanan)
        <option value="{{ $layanan }}" @selected(old('jenis_layanan', $b->jenis_layanan ?? '') === $layanan)>
          {{ $layanan }}
        </option>
      @endforeach
    </select>
    @error('jenis_layanan')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
  </div>

  <div>
    <label for="status" class="text-sm font-medium">Status Bengkel</label>
    <select id="status" name="status" class="{{ $input }}">
      @foreach (\App\Models\Bengkel::DAFTAR_STATUS as $st)
        <option value="{{ $st }}" @selected(old('status', $b->status ?? 'Aktif') === $st)>{{ $st }}</option>
      @endforeach
    </select>
    @error('status')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
  </div>
</div>

<div class="flex justify-end gap-3">
  <a href="{{ route('bengkel.index') }}"
     class="rounded-xl border border-slate-200 px-5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
    Batal
  </a>
  <button type="submit"
          class="rounded-xl bg-amber-400 px-6 py-2 font-medium text-white hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300">
    {{ $teksTombol }}
  </button>
</div>
