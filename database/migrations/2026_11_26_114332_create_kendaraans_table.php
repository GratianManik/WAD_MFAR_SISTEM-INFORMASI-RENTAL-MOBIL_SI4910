<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
    {
    Schema::create('kendaraans', function (Blueprint $table) {
        $table->id();
        $table->string('nomor_plat')->unique();
        $table->string('merk');
        $table->year('tahun_pembuatan');
        $table->enum('tipe_transmisi', ['Manual', 'Automatic']);
        $table->timestamps();
     });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kendaraans');
    }
};
