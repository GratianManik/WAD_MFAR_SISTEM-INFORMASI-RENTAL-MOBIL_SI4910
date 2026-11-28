<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;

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
            'nomor_plat'      => 'required|string|unique:kendaraans,nomor_plat',
            'tahun_pembuatan' => 'required|digits:4',
            'tipe_transmisi'  => 'required|in:Manual,Automatic',
            'foto'            => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kendaraan', 'public');
        }

        Kendaraan::create($data);

        return redirect()->route('kendaraan.create')->with('success', 'Kendaraan berhasil ditambahkan');
    }
}