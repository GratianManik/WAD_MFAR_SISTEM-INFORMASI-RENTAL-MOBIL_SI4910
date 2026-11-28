<?php

namespace App\Models;
namespace App\Models\Kendaraan;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_plat',
        'merk',
        'tahun_pembuatan',
        'tipe_transmisi',
        'foto',
    ];
}