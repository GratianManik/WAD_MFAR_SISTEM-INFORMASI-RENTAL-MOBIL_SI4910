<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Driver;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::all();

        return view('drivers.halamanUtama', compact('drivers'));
    }

    public function create()
    {
        // Mengambil semua data driver untuk ditampilkan di samping form
        $drivers = Driver::all();

        return view('drivers.input', compact('drivers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'gender' => 'required',
            'no_sim' => 'required',
            'jenis_sim' => 'required',
            'no_hp' => 'required',
            'alamat' => 'required',
        ]);

        Driver::create($request->all());

        return redirect()->route('drivers.index');
    }

    public function edit($id)
    {
        // Mengambil data driver yang akan diedit
        $data = Driver::findOrFail($id);

        // Mengambil semua data driver untuk list di samping
        $drivers = Driver::all();

        return view('drivers.edit', compact('data', 'drivers'));
    }

    public function update(Request $request, $id)
    {
        $data = Driver::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'gender' => 'required',
            'no_sim' => 'required',
            'jenis_sim' => 'required',
            'no_hp' => 'required',
            'alamat' => 'required',
        ]);

        $data->update($request->all());

        return redirect()->route('drivers.index');
    }

    public function destroy($id)
    {
        $data = Driver::findOrFail($id);

        $data->delete();

        return redirect()->route('drivers.index');
    }
}
