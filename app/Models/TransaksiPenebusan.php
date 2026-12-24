<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class TransaksiPenebusan extends Model
{
    public const PERSEN_SUBSIDI = [
        'RT_Desil_1_2' => 50,
        'RT_Desil_3_4' => 30,
        'UMKM_Mikro' => 25,
    ];

    protected $table = 'trx_penebusan';

    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'kode_transaksi',
        'id_penerima',
        'id_komoditas',
        'jumlah_beli',
        'total_harga_normal',
        'potongan_subsidi',
        'total_bayar',
        'tgl_transaksi',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_beli' => 'integer',
            'total_harga_normal' => 'integer',
            'potongan_subsidi' => 'integer',
            'total_bayar' => 'integer',
            'tgl_transaksi' => 'datetime',
        ];
    }

    public function penerima(): BelongsTo
    {
        return $this->belongsTo(Penerima::class, 'id_penerima', 'id_penerima');
    }

    public function komoditas(): BelongsTo
    {
        return $this->belongsTo(Komoditas::class, 'id_komoditas', 'id_komoditas');
    }

    public static function persenSubsidiUntuk(string $kategori): int
    {
        return self::PERSEN_SUBSIDI[$kategori] ?? 0;
    }

    /**
     * Hitung rincian harga, subsidi (dibatasi sisa kuota), total bayar, dan sisa kuota baru.
     *
     * @return array{
     *     harga_normal: int,
     *     total_harga_normal: int,
     *     persen_subsidi: int,
     *     unit_bersubsidi: int,
     *     unit_normal: int,
     *     potongan_subsidi: int,
     *     total_bayar: int,
     *     sisa_kuota_baru: int
     * }
     */
    public static function hitungSubsidi(int $hargaNormal, int $jumlahBeli, string $kategori, int $sisaKuota): array
    {
        $persenSubsidi = self::persenSubsidiUntuk($kategori);
        $kuotaTersedia = max(0, $sisaKuota);
        $unitBersubsidi = min($jumlahBeli, $kuotaTersedia);
        $unitNormal = max(0, $jumlahBeli - $unitBersubsidi);

        $totalHargaNormal = $hargaNormal * $jumlahBeli;
        $potonganSubsidi = (int) round(($unitBersubsidi * $hargaNormal * $persenSubsidi) / 100);
        $totalBayar = max(0, $totalHargaNormal - $potonganSubsidi);
        $sisaKuotaBaru = max(0, $kuotaTersedia - $jumlahBeli);

        return [
            'harga_normal' => $hargaNormal,
            'total_harga_normal' => $totalHargaNormal,
            'persen_subsidi' => $persenSubsidi,
            'unit_bersubsidi' => $unitBersubsidi,
            'unit_normal' => $unitNormal,
            'potongan_subsidi' => $potonganSubsidi,
            'total_bayar' => $totalBayar,
            'sisa_kuota_baru' => $sisaKuotaBaru,
        ];
    }

    public static function generateKodeTransaksi(?Carbon $date = null): string
    {
        $date = $date ?? now();
        $prefix = 'TRX-'.$date->format('Ym').'-';

        $lastKode = self::query()
            ->where('kode_transaksi', 'like', $prefix.'%')
            ->orderByRaw('LENGTH(kode_transaksi) DESC')
            ->orderByDesc('kode_transaksi')
            ->value('kode_transaksi');

        $nextNumber = 1;
        if (is_string($lastKode) && str_starts_with($lastKode, $prefix)) {
            $nextNumber = (int) substr($lastKode, strlen($prefix)) + 1;
        }

        return $prefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
