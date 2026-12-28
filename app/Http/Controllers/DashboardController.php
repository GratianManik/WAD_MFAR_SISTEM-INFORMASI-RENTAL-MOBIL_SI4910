<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Kendaraan;
use App\Models\PaketRental;
use App\Models\Penyewaan;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'kendaraan' => Kendaraan::count(),
            'driver'    => Driver::count(),
            'paket'     => PaketRental::count(),
            'booking'   => Penyewaan::count(),
        ];

        
        $bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

        $perBulan = Penyewaan::whereYear('created_at', now()->year)
            ->where('status', '!=', 'batal')
            ->get(['created_at'])
            ->countBy(fn ($p) => $p->created_at->month);

        $maks = max($perBulan->max() ?? 0, 1);

        $grafik = collect($bulan)->map(fn ($nama, $i) => [
            'bulan'  => $nama,
            'jumlah' => $perBulan->get($i + 1, 0),
            'tinggi' => round($perBulan->get($i + 1, 0) / $maks * 100),
        ]);

        
        $teratas = Penyewaan::with('kendaraan')
            ->selectRaw('kendaraan_id, COUNT(*) as sewa')
            ->where('status', '!=', 'batal')
            ->groupBy('kendaraan_id')
            ->orderByDesc('sewa')
            ->take(4)
            ->get();

        $sewaMaks = max($teratas->max('sewa') ?? 0, 1);

        $populer = $teratas->map(fn ($p) => [
            'nama'   => $p->kendaraan?->merk ?? '-',
            'sewa'   => $p->sewa,
            'persen' => round($p->sewa / $sewaMaks * 100),
        ]);

        
        $transaksi = Penyewaan::with(['user', 'kendaraan'])
            ->latest()
            ->take(4)
            ->get()
            ->map(fn ($p) => [
                'kode'   => '#TRX-' . $p->getKey(),
                'nama'   => $p->user?->name ?? '-',
                'mobil'  => $p->kendaraan?->merk ?? '-',
                'tgl'    => Carbon::parse($p->tanggal_mulai)->format('d M Y'),
                'total'  => 'Rp ' . number_format($p->total_harga, 0, ',', '.'),
                'status' => ucfirst($p->status ?? 'menunggu'),
            ]);

        return view('admin.dashboard', compact('stats', 'grafik', 'populer', 'transaksi'));
    }
}