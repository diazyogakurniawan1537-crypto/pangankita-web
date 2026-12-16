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
        Schema::create('trx_penebusan', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->string('kode_transaksi', 30)->unique();
            $table->foreignId('id_penerima')->constrained('mst_penerima', 'id_penerima')->cascadeOnDelete();
            $table->foreignId('id_komoditas')->constrained('mst_komoditas', 'id_komoditas')->cascadeOnDelete();
            $table->integer('jumlah_beli');
            $table->integer('total_harga_normal');
            $table->integer('potongan_subsidi');
            $table->integer('total_bayar');
            $table->dateTime('tgl_transaksi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trx_penebusan');
    }
};
