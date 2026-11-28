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
            'driver'    => 0, 
            'paket'     => 0, 
            'booking'   => 0, 
        ];

        return view('admin.dashboard', compact('stats'));
    }
}