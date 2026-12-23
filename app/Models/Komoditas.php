<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komoditas extends Model
{
    protected $table = 'mst_komoditas';

    protected $primaryKey = 'id_komoditas';

    protected $fillable = [
        'kode_komoditas',
        'nama_komoditas',
        'satuan',
        'harga_normal',
        'stok',
    ];

    protected function casts(): array
    {
        return ['harga_normal' => 'integer', 'stok' => 'integer'];
    }
}
