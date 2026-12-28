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

    // Kuota maksimal per bulan sesuai kategori
    public const KUOTA_AWAL = [
        'RT_Desil_1_2' => 10,
        'RT_Desil_3_4' => 10,
        'UMKM_Mikro' => 20,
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

    public function getKuotaAwalAttribute(): int
    {
        return self::KUOTA_AWAL[$this->kategori] ?? 10;
    }

    public function getPersenKuotaAttribute(): int
    {
        $kuotaAwal = $this->kuota_awal;
        if ($kuotaAwal <= 0) {
            return 0;
        }

        $persen = (int) round(($this->sisa_kuota / $kuotaAwal) * 100);

        return max(0, min(100, $persen));
    }
}
