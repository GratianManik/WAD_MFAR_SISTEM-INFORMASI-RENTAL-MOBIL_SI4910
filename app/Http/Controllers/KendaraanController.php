<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class KendaraanController extends Controller
{
    public function create()
    {
        $kendaraans = Kendaraan::latest()->get();

        return view('kendaraan.create', compact('kendaraans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'merk'            => 'required|string|max:255',
            'nomor_plat'      => 'required|string|max:20|unique:kendaraans,nomor_plat',
            'tahun_pembuatan' => 'required|digits:4',
            'tipe_transmisi'  => 'required|in:Manual,Automatic',
            'foto'            => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kendaraan', 'public');
        }

        Kendaraan::create($data);

        return redirect()
            ->route('admin.kendaraan.create')
            ->with('success', 'Kendaraan berhasil ditambahkan');
    }

    public function edit(Kendaraan $kendaraan)
    {
        $kendaraans = Kendaraan::latest()->get();

        return view('kendaraan.create', compact('kendaraans', 'kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $data = $request->validate([
            'merk'            => 'required|string|max:255',
            'nomor_plat'      => [
                'required', 'string', 'max:20',
                Rule::unique('kendaraans', 'nomor_plat')->ignore($kendaraan->id),
            ],
            'tahun_pembuatan' => 'required|digits:4',
            'tipe_transmisi'  => 'required|in:Manual,Automatic',
            'foto'            => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($kendaraan->foto) {
                Storage::disk('public')->delete($kendaraan->foto);
            }
            $data['foto'] = $request->file('foto')->store('kendaraan', 'public');
        }

        $kendaraan->update($data);

        return redirect()
            ->route('admin.kendaraan.create')
            ->with('success', 'Kendaraan berhasil diperbarui');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        if ($kendaraan->foto) {
            Storage::disk('public')->delete($kendaraan->foto);
        }

        $kendaraan->delete();

        return redirect()
            ->route('admin.kendaraan.create')
            ->with('success', 'Kendaraan berhasil dihapus');
    }
}