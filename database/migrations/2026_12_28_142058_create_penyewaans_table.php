<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('penyewaans', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

        $table->foreignId('kendaraan_id')->constrained('kendaraans')->onDelete('cascade');

        $table->date('tanggal_mulai');
        $table->date('tanggal_selesai');

        $table->string('nama_paket');
        $table->decimal('total_harga', 12, 2);

        $table->string('status')->default('pending');

        $table->timestamps();
    });
}
};
