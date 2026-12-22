<?php

namespace Tests\Feature;

use App\Models\Penerima;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PenerimaTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'nik_nib' => '3201011203900001',
            'nama_penerima' => 'Siti Aminah',
            'kategori' => 'RT_Desil_1_2',
            'sisa_kuota' => 15,
            'no_hp' => '081234567890',
        ], $overrides);
    }

    public function test_index_menampilkan_pesan_kosong_saat_belum_ada_data(): void
    {
        $response = $this->get(route('penerima.index'));

        $response->assertOk();
        $response->assertSee('Belum ada data penerima');
    }

    public function test_index_menampilkan_daftar_penerima(): void
    {
        $penerima = Penerima::create($this->validPayload());

        $response = $this->get(route('penerima.index'));

        $response->assertOk();
        $response->assertSee($penerima->nama_penerima);
        $response->assertSee($penerima->nik_nib);
        $response->assertSee('Rumah Tangga Desil 1–2');
        $response->assertDontSee('Belum ada data penerima');
    }

    public function test_index_pencarian_berdasarkan_nama_dan_nik_nib(): void
    {
        Penerima::create($this->validPayload([
            'nik_nib' => '3201011203900001',
            'nama_penerima' => 'Siti Aminah',
        ]));
        Penerima::create($this->validPayload([
            'nik_nib' => '9120100123456',
            'nama_penerima' => 'Warung Berkah',
            'kategori' => 'UMKM_Mikro',
        ]));

        $byName = $this->get(route('penerima.index', ['q' => 'Warung']));
        $byName->assertOk();
        $byName->assertSee('Warung Berkah');
        $byName->assertDontSee('Siti Aminah');

        $byNik = $this->get(route('penerima.index', ['q' => '3201011203900001']));
        $byNik->assertOk();
        $byNik->assertSee('Siti Aminah');
        $byNik->assertDontSee('Warung Berkah');
    }

    public function test_index_pagination_10_per_halaman(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Penerima::create($this->validPayload([
                'nik_nib' => sprintf('320101120390%04d', $i),
                'nama_penerima' => sprintf('Penerima %02d', $i),
            ]));
        }

        $page1 = $this->get(route('penerima.index'));
        $page1->assertOk();
        $page1->assertViewHas('penerima', fn ($paginator) => $paginator->count() === 10 && $paginator->total() === 12);

        $page2 = $this->get(route('penerima.index', ['page' => 2]));
        $page2->assertOk();
        $page2->assertViewHas('penerima', fn ($paginator) => $paginator->count() === 2);
    }

    public function test_halaman_create_terbuka(): void
    {
        $response = $this->get(route('penerima.create'));

        $response->assertOk();
        $response->assertSee('Tambah Penerima Baru');
    }

    public function test_store_berhasil_dengan_nik_16_digit_dan_nib_13_digit(): void
    {
        $nikPayload = $this->validPayload([
            'nik_nib' => '3201011203900001',
            'nama_penerima' => 'Budi Santoso',
        ]);

        $responseNik = $this->post(route('penerima.store'), $nikPayload);
        $responseNik->assertRedirect(route('penerima.index'));
        $responseNik->assertSessionHas('success');
        $this->assertDatabaseHas('mst_penerima', [
            'nik_nib' => '3201011203900001',
            'nama_penerima' => 'Budi Santoso',
        ]);

        $nibPayload = $this->validPayload([
            'nik_nib' => '9120100123456',
            'nama_penerima' => 'Toko Sejahtera',
            'kategori' => 'UMKM_Mikro',
            'no_hp' => null,
        ]);

        $responseNib = $this->post(route('penerima.store'), $nibPayload);
        $responseNib->assertRedirect(route('penerima.index'));
        $responseNib->assertSessionHas('success');
        $this->assertDatabaseHas('mst_penerima', [
            'nik_nib' => '9120100123456',
            'nama_penerima' => 'Toko Sejahtera',
            'kategori' => 'UMKM_Mikro',
            'no_hp' => null,
        ]);
    }

    public function test_store_gagal_bila_validasi_tidak_terpenuhi(): void
    {
        $response = $this->from(route('penerima.create'))->post(route('penerima.store'), [
            'nik_nib' => '12345',
            'nama_penerima' => '',
            'kategori' => 'invalid_kategori',
            'sisa_kuota' => -5,
        ]);

        $response->assertRedirect(route('penerima.create'));
        $response->assertSessionHasErrors([
            'nik_nib' => 'NIK / NIB harus berupa angka dengan panjang 13 sampai 20 digit.',
            'nama_penerima' => 'Nama penerima wajib diisi.',
            'kategori' => 'Kategori penerima tidak valid.',
            'sisa_kuota' => 'Sisa kuota tidak boleh kurang dari 0.',
        ]);
        $this->assertDatabaseCount('mst_penerima', 0);

        $nonNumeric = $this->from(route('penerima.create'))->post(route('penerima.store'), $this->validPayload([
            'nik_nib' => '320101120390ABCD',
        ]));
        $nonNumeric->assertSessionHasErrors('nik_nib');
    }

    public function test_store_menolak_nik_nib_duplikat(): void
    {
        Penerima::create($this->validPayload(['nik_nib' => '3201011203900001']));

        $response = $this->from(route('penerima.create'))->post(
            route('penerima.store'),
            $this->validPayload(['nik_nib' => '3201011203900001', 'nama_penerima' => 'Nama Lain'])
        );

        $response->assertRedirect(route('penerima.create'));
        $response->assertSessionHasErrors([
            'nik_nib' => 'NIK / NIB sudah terdaftar.',
        ]);
        $this->assertDatabaseCount('mst_penerima', 1);
    }

    public function test_halaman_edit_terbuka(): void
    {
        $penerima = Penerima::create($this->validPayload());

        $response = $this->get(route('penerima.edit', $penerima->id_penerima));

        $response->assertOk();
        $response->assertSee('Edit Data Penerima');
        $response->assertSee($penerima->nama_penerima);
    }

    public function test_update_berhasil_dan_mengabaikan_nik_nib_sendiri(): void
    {
        $penerima = Penerima::create($this->validPayload([
            'nik_nib' => '3201011203900001',
            'nama_penerima' => 'Nama Awal',
            'sisa_kuota' => 10,
        ]));

        $response = $this->put(route('penerima.update', $penerima->id_penerima), [
            'nik_nib' => '3201011203900001',
            'nama_penerima' => 'Nama Diperbarui',
            'kategori' => 'RT_Desil_3_4',
            'sisa_kuota' => 18,
            'no_hp' => '085600001111',
        ]);

        $response->assertRedirect(route('penerima.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('mst_penerima', [
            'id_penerima' => $penerima->id_penerima,
            'nama_penerima' => 'Nama Diperbarui',
            'kategori' => 'RT_Desil_3_4',
            'sisa_kuota' => 18,
            'no_hp' => '085600001111',
        ]);
    }

    public function test_update_menolak_nik_nib_duplikat_milik_penerima_lain(): void
    {
        Penerima::create($this->validPayload(['nik_nib' => '3201011203900001']));
        $kedua = Penerima::create($this->validPayload([
            'nik_nib' => '3201011203900002',
            'nama_penerima' => 'Penerima Kedua',
        ]));

        $response = $this->from(route('penerima.edit', $kedua->id_penerima))
            ->put(route('penerima.update', $kedua->id_penerima), $this->validPayload([
                'nik_nib' => '3201011203900001',
                'nama_penerima' => 'Penerima Kedua',
            ]));

        $response->assertRedirect(route('penerima.edit', $kedua->id_penerima));
        $response->assertSessionHasErrors([
            'nik_nib' => 'NIK / NIB sudah terdaftar.',
        ]);
    }

    public function test_destroy_berhasil_bila_tidak_memiliki_transaksi(): void
    {
        $penerima = Penerima::create($this->validPayload());

        $response = $this->delete(route('penerima.destroy', $penerima->id_penerima));

        $response->assertRedirect(route('penerima.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('mst_penerima', [
            'id_penerima' => $penerima->id_penerima,
        ]);
    }

    public function test_destroy_ditolak_bila_sudah_memiliki_transaksi(): void
    {
        $penerima = Penerima::create($this->validPayload());

        $idKomoditas = DB::table('mst_komoditas')->insertGetId([
            'kode_komoditas' => 'KMD-001',
            'nama_komoditas' => 'Beras Medium',
            'satuan' => 'kg',
            'harga_normal' => 14000,
            'stok' => 100,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('trx_penebusan')->insert([
            'kode_transaksi' => 'TRX-001',
            'id_penerima' => $penerima->id_penerima,
            'id_komoditas' => $idKomoditas,
            'jumlah_beli' => 5,
            'total_harga_normal' => 70000,
            'potongan_subsidi' => 20000,
            'total_bayar' => 50000,
            'tgl_transaksi' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->delete(route('penerima.destroy', $penerima->id_penerima));

        $response->assertRedirect(route('penerima.index'));
        $response->assertSessionHas('error', 'Penerima tidak bisa dihapus karena sudah memiliki transaksi');
        $this->assertDatabaseHas('mst_penerima', [
            'id_penerima' => $penerima->id_penerima,
        ]);
    }
}
