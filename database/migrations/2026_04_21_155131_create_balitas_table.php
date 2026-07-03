<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('balitas', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->date('tanggal_lahir'); // ganti dari umur
        $table->float('berat_badan');
        $table->float('tinggi_badan');
        $table->enum('jenis_kelamin', ['L', 'P']);
        $table->enum('status_gizi', ['Buruk', 'Kurang', 'Baik', 'Lebih']); // tambahan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('balitas');
    }
};
