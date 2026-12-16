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
        Schema::create('mst_penerima', function (Blueprint $table) {
            $table->id('id_penerima');
            $table->string('nik_nib', 20)->unique();
            $table->string('nama_penerima', 100);
            $table->enum('kategori', ['RT_Desil_1_2', 'RT_Desil_3_4', 'UMKM_Mikro']);
            $table->integer('sisa_kuota');
            $table->string('no_hp', 15)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_penerima');
    }
};
