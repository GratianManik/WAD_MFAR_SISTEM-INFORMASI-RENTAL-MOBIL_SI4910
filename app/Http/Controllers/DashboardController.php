<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Bengkel;
use App\Models\PaketRental;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'kendaraan' => Kendaraan::count(),
            'booking'   => 0, 
            'paket'     => PaketRental::count(), 
            'driver'    => Bengkel::count(), 
        ];

        return view('admin.dashboard', compact('stats'));
    }
}