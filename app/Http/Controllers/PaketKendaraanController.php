<?php

namespace App\Http\Controllers;

use App\Models\PaketRental;
use Illuminate\Http\Request;

class PaketRentalController extends Controller
{
    // Pengganti read.php
    public function index(Request $request)
    {
        $q = $request->query('q');

        $pakets = PaketRental::query()
            ->when($q, fn ($query) => $query->where('nama_paket', 'like', "%{$q}%"))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total'    => PaketRental::count(),
            'termurah' => PaketRental::min('harga') ?? 0,
            'termahal' => PaketRental::max('harga') ?? 0,
        ];

        return view('paket.index', compact('pakets', 'stats', 'q'));
    }

    // Pengganti tambah.php
    public function create()
    {
        return view('paket.create');
    }

    // Pengganti proses.php
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_paket'  => 'required|string|max:255',
            'jenis_paket' => 'required|in:Lepas Kunci,All-in,Luar Kota',
            'durasi'      => 'required|integer|min:1',
            'harga'       => 'required|integer|min:0',
            'ketentuan'   => 'nullable|string',
        ]);

        PaketRental::create($validated);

        return redirect()->route('paket.index')
            ->with('success', 'Paket rental berhasil ditambahkan!');
    }

    // Pengganti edit.php (menampilkan form)
    public function edit(PaketRental $paket)
    {
        return view('paket.edit', compact('paket'));
    }

    // Pengganti edit.php (proses update)
    public function update(Request $request, PaketRental $paket)
    {
        $validated = $request->validate([
            'nama_paket'  => 'required|string|max:255',
            'jenis_paket' => 'required|in:Lepas Kunci,All-in,Luar Kota',
            'durasi'      => 'required|integer|min:1',
            'harga'       => 'required|integer|min:0',
            'ketentuan'   => 'nullable|string',
        ]);

        $paket->update($validated);

        return redirect()->route('paket.index')
            ->with('success', 'Paket rental berhasil diperbarui!');
    }

    // Pengganti hapus.php
    public function destroy(PaketRental $paket)
    {
        $paket->delete();

        return redirect()->route('paket.index')
            ->with('success', 'Paket rental berhasil dihapus!');
    }
}