<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'kendaraan' => Kendaraan::count(),
            'driver'    => 0, // ganti: Driver::count()
            'paket'     => 0, // ganti: Paket::count()
            'booking'   => 0, // kartu ke-4 (bebas, mis. Total Booking)
        ];

        return view('admin.dashboard', compact('stats'));
    }
}