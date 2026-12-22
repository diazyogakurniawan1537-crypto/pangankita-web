<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerima extends Model
{
    public const KATEGORI_LABELS = [
        'RT_Desil_1_2' => 'Rumah Tangga Desil 1–2',
        'RT_Desil_3_4' => 'Rumah Tangga Desil 3–4',
        'UMKM_Mikro' => 'UMKM Mikro',
    ];

    protected $table = 'mst_penerima';

    protected $primaryKey = 'id_penerima';

    public $timestamps = true;

    protected $fillable = [
        'nik_nib',
        'nama_penerima',
        'kategori',
        'sisa_kuota',
        'no_hp',
    ];

    protected function casts(): array
    {
        return [
            'sisa_kuota' => 'integer',
        ];
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI_LABELS[$this->kategori] ?? $this->kategori;
    }
}
