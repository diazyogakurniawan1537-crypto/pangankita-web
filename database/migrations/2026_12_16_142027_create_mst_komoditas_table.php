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
        Schema::create('mst_komoditas', function (Blueprint $table) {
            $table->id('id_komoditas');
            $table->string('kode_komoditas', 20)->unique();
            $table->string('nama_komoditas', 100);
            $table->string('satuan', 20);
            $table->integer('harga_normal');
            $table->integer('stok');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_komoditas');
    }
};
