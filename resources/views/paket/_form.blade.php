<div class="form-group">
    <label for="nama_paket">Nama Paket</label>
    <input type="text" id="nama_paket" name="nama_paket"
           class="{{ $errors->has('nama_paket') ? 'is-invalid' : '' }}"
           value="{{ old('nama_paket', $paket->nama_paket ?? '') }}"
           placeholder="Contoh: Paket Weekend Hemat">
    @error('nama_paket') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="jenis_paket">Jenis Paket</label>
    <select id="jenis_paket" name="jenis_paket"
            class="{{ $errors->has('jenis_paket') ? 'is-invalid' : '' }}">
        @foreach (['Lepas Kunci', 'All-in', 'Luar Kota'] as $jenis)
            <option value="{{ $jenis }}"
                {{ old('jenis_paket', $paket->jenis_paket ?? '') == $jenis ? 'selected' : '' }}>
                {{ $jenis }}
            </option>
        @endforeach
    </select>
    @error('jenis_paket') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="durasi">Durasi Sewa (Hari)</label>
    <input type="number" id="durasi" name="durasi" min="1"
           class="{{ $errors->has('durasi') ? 'is-invalid' : '' }}"
           value="{{ old('durasi', $paket->durasi ?? '') }}"
           placeholder="Contoh: 1">
    @error('durasi') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="harga">Harga (Rp)</label>
    <input type="number" id="harga" name="harga" min="0"
           class="{{ $errors->has('harga') ? 'is-invalid' : '' }}"
           value="{{ old('harga', $paket->harga ?? '') }}"
           placeholder="Contoh: 350000">
    @error('harga') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="ketentuan">Ketentuan</label>
    <textarea id="ketentuan" name="ketentuan"
              placeholder="Masukkan ketentuan paket...">{{ old('ketentuan', $paket->ketentuan ?? '') }}</textarea>
    @error('ketentuan') <small class="error">{{ $message }}</small> @enderror
</div>