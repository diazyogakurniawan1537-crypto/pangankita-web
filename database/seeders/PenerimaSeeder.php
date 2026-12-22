<?php

namespace Database\Seeders;

use App\Models\Penerima;
use Illuminate\Database\Seeder;

class PenerimaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'nik_nib' => '3201011203850001',
                'nama_penerima' => 'Siti Aminah',
                'kategori' => 'RT_Desil_1_2',
                'sisa_kuota' => 20,
                'no_hp' => '081234567801',
            ],
            [
                'nik_nib' => '3201012405800002',
                'nama_penerima' => 'Budi Santoso',
                'kategori' => 'RT_Desil_1_2',
                'sisa_kuota' => 15,
                'no_hp' => '081234567802',
            ],
            [
                'nik_nib' => '3201010809790003',
                'nama_penerima' => 'Ahmad Fauzi',
                'kategori' => 'RT_Desil_1_2',
                'sisa_kuota' => 20,
                'no_hp' => null,
            ],
            [
                'nik_nib' => '3201015602920004',
                'nama_penerima' => 'Rina Kartika',
                'kategori' => 'RT_Desil_3_4',
                'sisa_kuota' => 10,
                'no_hp' => '085612340004',
            ],
            [
                'nik_nib' => '3201011707880005',
                'nama_penerima' => 'Hendra Wijaya',
                'kategori' => 'RT_Desil_3_4',
                'sisa_kuota' => 15,
                'no_hp' => '081398760005',
            ],
            [
                'nik_nib' => '3201016211950006',
                'nama_penerima' => 'Dewi Lestari',
                'kategori' => 'RT_Desil_3_4',
                'sisa_kuota' => 10,
                'no_hp' => null,
            ],
            [
                'nik_nib' => '3201013004830007',
                'nama_penerima' => 'Slamet Riyadi',
                'kategori' => 'RT_Desil_1_2',
                'sisa_kuota' => 20,
                'no_hp' => '082145670007',
            ],
            [
                'nik_nib' => '9120100123456',
                'nama_penerima' => 'Warung Berkah Jaya',
                'kategori' => 'UMKM_Mikro',
                'sisa_kuota' => 20,
                'no_hp' => '087811223308',
            ],
            [
                'nik_nib' => '9120100654321',
                'nama_penerima' => 'Toko Sembako Mandiri',
                'kategori' => 'UMKM_Mikro',
                'sisa_kuota' => 15,
                'no_hp' => '081566778809',
            ],
            [
                'nik_nib' => '9120100987654',
                'nama_penerima' => 'Kedai Pangan Sejahtera',
                'kategori' => 'UMKM_Mikro',
                'sisa_kuota' => 10,
                'no_hp' => '085299887710',
            ],
        ];

        foreach ($items as $data) {
            Penerima::updateOrCreate(
                ['nik_nib' => $data['nik_nib']],
                $data,
            );
        }
    }
}
