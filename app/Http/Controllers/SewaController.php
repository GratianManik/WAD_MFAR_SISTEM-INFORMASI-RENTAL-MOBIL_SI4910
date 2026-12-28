<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\PaketRental;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SewaController extends Controller
{
    public function index(Request $request)
    {
        $harga = PaketRental::select('harga')->whereColumn(
            (new PaketRental)->getQualifiedKeyName(),
            (new Kendaraan)->qualifyColumn('paket_rental_id')
        );

        $kendaraans = Kendaraan::with('paketRental')
            ->whereHas('paketRental', function ($q) use ($request) {
                $q->when($request->query('jenis'), fn ($q, $jenis) => $q->whereIn('jenis_paket', (array) $jenis))
                    ->when($request->query('min'), fn ($q, $min) => $q->where('harga', '>=', (int) $min))
                    ->when($request->query('max'), fn ($q, $max) => $q->where('harga', '<=', (int) $max));
            })
            ->when($request->query('cari'), fn ($q, $cari) => $q->where('merk', 'like', "%{$cari}%"))
            ->when($request->query('transmisi'), fn ($q, $t) => $q->where('tipe_transmisi', $t))
            ->when($request->query('urut') === 'murah', fn ($q) => $q->orderBy($harga))
            ->when($request->query('urut') === 'mahal', fn ($q) => $q->orderByDesc($harga))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $jenisPaket = PaketRental::distinct()->pluck('jenis_paket');

        return view('sewa.index', compact('kendaraans', 'jenisPaket'));
    }

    public function show(Kendaraan $kendaraan)
    {
        $kendaraan->load('paketRental');
        abort_unless($kendaraan->paketRental, 404);

        return view('sewa.show', compact('kendaraan'));
    }
    public function riwayat()
    
    {
    $penyewaans = Penyewaan::with('kendaraan')
        ->where('user_id', auth()->id())
        ->latest()
        ->paginate(10);

    return view('sewa.riwayat', compact('penyewaans'));
    }

    public function store(Request $request, Kendaraan $kendaraan)
    {
        $data = $request->validate([
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $paket = $kendaraan->paketRental;
        abort_unless($paket, 404);

        $mulai = Carbon::parse($data['tanggal_mulai']);
        $selesai = $mulai->copy()->addDays(max((int) $paket->durasi, 1) - 1);

        DB::transaction(function () use ($request, $kendaraan, $paket, $mulai, $selesai) {
            Kendaraan::whereKey($kendaraan->getKey())->lockForUpdate()->first();

            $bentrok = Penyewaan::where('kendaraan_id', $kendaraan->getKey())
                ->where('status', '!=', 'batal')
                ->whereDate('tanggal_mulai', '<=', $selesai)
                ->whereDate('tanggal_selesai', '>=', $mulai)
                ->exists();

            if ($bentrok) {
                throw ValidationException::withMessages([
                    'tanggal_mulai' => 'Mobil sudah dipesan pada tanggal tersebut. Pilih tanggal lain.',
                ]);
            }

            Penyewaan::create([
                'user_id' => $request->user()->id,
                'kendaraan_id' => $kendaraan->getKey(),
                'tanggal_mulai' => $mulai,
                'tanggal_selesai' => $selesai,
                'nama_paket' => $paket->nama_paket,
                'total_harga' => $paket->harga,
                'status' => 'menunggu',
            ]);
        });

        return redirect()->route('sewa.index')->with(
            'success',
            "Pesanan {$kendaraan->merk} terkirim: {$mulai->format('d/m/Y')} sampai {$selesai->format('d/m/Y')}."
        );
    }
}