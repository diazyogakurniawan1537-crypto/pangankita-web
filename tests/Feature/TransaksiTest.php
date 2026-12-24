<?php

namespace Tests\Feature;

use App\Models\Komoditas;
use App\Models\Penerima;
use App\Models\TransaksiPenebusan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TransaksiTest extends TestCase
{
    use RefreshDatabase;

    private function createPenerima(array $overrides = []): Penerima
    {
        return Penerima::create(array_merge([
            'nik_nib' => '3201011203900001',
            'nama_penerima' => 'Siti Aminah',
            'kategori' => 'RT_Desil_1_2',
            'sisa_kuota' => 10,
            'no_hp' => '081234567890',
        ], $overrides));
    }

    private function createKomoditas(array $overrides = []): Komoditas
    {
        return Komoditas::create(array_merge([
            'kode_komoditas' => 'KMD-001',
            'nama_komoditas' => 'Beras Medium',
            'satuan' => 'kg',
            'harga_normal' => 14000,
            'stok' => 100,
        ], $overrides));
    }

    public function test_seeder_membuat_akun_admin_default_secara_idempoten(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $admin = User::where('email', 'admin@pangankita.test')->first();
        $this->assertNotNull($admin);
        $this->assertTrue(Hash::check('password123', $admin->password));
    }

    public function test_login_dan_logout_bekerja(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('PANGANKITA');

        $this->from(route('login'))
            ->post(route('login.attempt'), [
                'email' => 'admin@pangankita.test',
                'password' => 'salah123',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => 'admin@pangankita.test',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $this->post(route('logout'))
            ->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_dashboard_menampilkan_kpi_dan_lima_transaksi_terbaru(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 24, 10, 0, 0));

        $penerima = $this->createPenerima(['sisa_kuota' => 20]);
        $komoditasA = $this->createKomoditas(['kode_komoditas' => 'KMD-001', 'stok' => 40]);
        $komoditasB = $this->createKomoditas(['kode_komoditas' => 'KMD-002', 'nama_komoditas' => 'Minyak Goreng', 'stok' => 60]);

        // 1 transaksi bulan lalu (tidak dihitung di KPI bulan ini)
        TransaksiPenebusan::create([
            'kode_transaksi' => 'TRX-202611-001',
            'id_penerima' => $penerima->id_penerima,
            'id_komoditas' => $komoditasA->id_komoditas,
            'jumlah_beli' => 9,
            'total_harga_normal' => 126000,
            'potongan_subsidi' => 63000,
            'total_bayar' => 63000,
            'tgl_transaksi' => now()->subMonth(),
        ]);

        // 6 transaksi bulan ini
        for ($i = 1; $i <= 6; $i++) {
            TransaksiPenebusan::create([
                'kode_transaksi' => sprintf('TRX-202612-%03d', $i),
                'id_penerima' => $penerima->id_penerima,
                'id_komoditas' => $komoditasB->id_komoditas,
                'jumlah_beli' => 2,
                'total_harga_normal' => 28000,
                'potongan_subsidi' => 14000,
                'total_bayar' => 14000,
                'tgl_transaksi' => now()->subMinutes(10 - $i),
            ]);
        }

        $response = $this->get(route('dashboard'));
        $response->assertOk();
        $response->assertViewHas('totalStok', 100);
        $response->assertViewHas('totalPenerima', 1);
        $response->assertViewHas('jumlahTransaksiBulanIni', 6);
        $response->assertViewHas('totalUnitBulanIni', 12);
        $response->assertViewHas('transaksiTerbaru', fn ($items) => $items->count() === 5);

        $response->assertSee('TRX-202612-006');
        $response->assertSee('TRX-202612-002');
        $response->assertDontSee('TRX-202612-001');
        $response->assertSee(route('transaksi.index'), false);

        Carbon::setTestNow();
    }

    public function test_halaman_create_menampilkan_kode_otomatis_dan_opsi_dropdown(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 24, 10, 0, 0));

        $this->createPenerima(['nama_penerima' => 'Budi Santoso', 'sisa_kuota' => 15]);
        $this->createKomoditas(['nama_komoditas' => 'Gula Pasir', 'harga_normal' => 16000, 'stok' => 50]);

        $response = $this->get(route('transaksi.create'));
        $response->assertOk();
        $response->assertSee('TRX-202612-001');
        $response->assertSee('Budi Santoso');
        $response->assertSee('Sisa kuota: 15');
        $response->assertSee('Gula Pasir');
        $response->assertSee('16.000');
        $response->assertSee('Stok: 50');

        Carbon::setTestNow();
    }

    public function test_store_menghitung_subsidi_sesuai_kategori_dalam_kuota(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 24, 10, 0, 0));

        $komoditas = $this->createKomoditas(['harga_normal' => 10000, 'stok' => 100]);

        $cases = [
            ['nik_nib' => '3201011203900001', 'kategori' => 'RT_Desil_1_2', 'kuota' => 10, 'beli' => 4, 'potongan' => 20000, 'bayar' => 20000, 'sisa' => 6, 'kode' => 'TRX-202612-001'],
            ['nik_nib' => '3201011203900002', 'kategori' => 'RT_Desil_3_4', 'kuota' => 10, 'beli' => 4, 'potongan' => 12000, 'bayar' => 28000, 'sisa' => 6, 'kode' => 'TRX-202612-002'],
            ['nik_nib' => '9120100123456', 'kategori' => 'UMKM_Mikro', 'kuota' => 10, 'beli' => 4, 'potongan' => 10000, 'bayar' => 30000, 'sisa' => 6, 'kode' => 'TRX-202612-003'],
        ];

        foreach ($cases as $case) {
            $penerima = $this->createPenerima([
                'nik_nib' => $case['nik_nib'],
                'kategori' => $case['kategori'],
                'sisa_kuota' => $case['kuota'],
            ]);

            $this->post(route('transaksi.store'), [
                'id_penerima' => $penerima->id_penerima,
                'id_komoditas' => $komoditas->id_komoditas,
                'jumlah_beli' => $case['beli'],
            ])->assertRedirect(route('transaksi.index'))
                ->assertSessionHas('success');

            $this->assertDatabaseHas('trx_penebusan', [
                'kode_transaksi' => $case['kode'],
                'id_penerima' => $penerima->id_penerima,
                'id_komoditas' => $komoditas->id_komoditas,
                'jumlah_beli' => $case['beli'],
                'total_harga_normal' => 40000,
                'potongan_subsidi' => $case['potongan'],
                'total_bayar' => $case['bayar'],
            ]);

            $this->assertSame($case['sisa'], $penerima->fresh()->sisa_kuota);
        }

        $this->assertSame(88, $komoditas->fresh()->stok);

        Carbon::setTestNow();
    }

    public function test_store_melebihi_sisa_kuota_hanya_mensubsidi_sesuai_sisa_kuota(): void
    {
        $penerima = $this->createPenerima([
            'kategori' => 'RT_Desil_1_2', // 50%
            'sisa_kuota' => 3,
        ]);
        $komoditas = $this->createKomoditas([
            'harga_normal' => 10000,
            'stok' => 20,
        ]);

        // Beli 5 unit: 3 unit subsidi 50% (potongan 15.000), 2 unit harga normal (potongan 0)
        $this->post(route('transaksi.store'), [
            'id_penerima' => $penerima->id_penerima,
            'id_komoditas' => $komoditas->id_komoditas,
            'jumlah_beli' => 5,
        ])->assertRedirect(route('transaksi.index'));

        $trx = TransaksiPenebusan::firstOrFail();
        $this->assertSame(50000, $trx->total_harga_normal);
        $this->assertSame(15000, $trx->potongan_subsidi);
        $this->assertSame(35000, $trx->total_bayar);
        $this->assertSame(0, $penerima->fresh()->sisa_kuota);
        $this->assertSame(15, $komoditas->fresh()->stok);

        // Relasi belongsTo berfungsi
        $this->assertTrue($trx->penerima->is($penerima));
        $this->assertTrue($trx->komoditas->is($komoditas));
    }

    public function test_store_menolak_jika_jumlah_beli_melebihi_stok(): void
    {
        $penerima = $this->createPenerima(['sisa_kuota' => 20]);
        $komoditas = $this->createKomoditas(['stok' => 3]);

        $response = $this->from(route('transaksi.create'))->post(route('transaksi.store'), [
            'id_penerima' => $penerima->id_penerima,
            'id_komoditas' => $komoditas->id_komoditas,
            'jumlah_beli' => 5,
        ]);

        $response->assertRedirect(route('transaksi.create'));
        $response->assertSessionHasErrors([
            'jumlah_beli' => 'Stok tidak mencukupi',
        ]);
        $this->assertDatabaseCount('trx_penebusan', 0);
        $this->assertSame(3, $komoditas->fresh()->stok);
        $this->assertSame(20, $penerima->fresh()->sisa_kuota);
    }

    public function test_riwayat_transaksi_pencarian_filter_kategori_tanggal_dan_pagination(): void
    {
        $rt = $this->createPenerima([
            'nik_nib' => '3201011203900001',
            'nama_penerima' => 'Siti Aminah',
            'kategori' => 'RT_Desil_1_2',
        ]);
        $umkm = $this->createPenerima([
            'nik_nib' => '9120100123456',
            'nama_penerima' => 'Warung Berkah',
            'kategori' => 'UMKM_Mikro',
        ]);
        $komoditas = $this->createKomoditas();

        for ($i = 1; $i <= 11; $i++) {
            TransaksiPenebusan::create([
                'kode_transaksi' => sprintf('TRX-202612-%03d', $i),
                'id_penerima' => $rt->id_penerima,
                'id_komoditas' => $komoditas->id_komoditas,
                'jumlah_beli' => 2,
                'total_harga_normal' => 28000,
                'potongan_subsidi' => 14000,
                'total_bayar' => 14000,
                'tgl_transaksi' => Carbon::create(2026, 12, 10, 9, $i, 0),
            ]);
        }

        TransaksiPenebusan::create([
            'kode_transaksi' => 'TRX-202612-099',
            'id_penerima' => $umkm->id_penerima,
            'id_komoditas' => $komoditas->id_komoditas,
            'jumlah_beli' => 4,
            'total_harga_normal' => 56000,
            'potongan_subsidi' => 14000,
            'total_bayar' => 42000,
            'tgl_transaksi' => Carbon::create(2026, 12, 20, 14, 0, 0),
        ]);

        // Pagination 10 per page
        $this->get(route('transaksi.index'))
            ->assertOk()
            ->assertViewHas('transaksi', fn ($p) => $p->total() === 12 && $p->count() === 10);

        // Search by kode transaksi
        $this->get(route('transaksi.index', ['q' => 'TRX-202612-099']))
            ->assertOk()
            ->assertSee('Warung Berkah')
            ->assertDontSee('Siti Aminah');

        // Search by nama penerima
        $this->get(route('transaksi.index', ['q' => 'Berkah']))
            ->assertOk()
            ->assertSee('TRX-202612-099')
            ->assertDontSee('TRX-202612-001');

        // Filter kategori
        $this->get(route('transaksi.index', ['kategori' => 'UMKM_Mikro']))
            ->assertOk()
            ->assertSee('TRX-202612-099')
            ->assertDontSee('TRX-202612-001');

        // Filter rentang tanggal
        $this->get(route('transaksi.index', ['tgl_mulai' => '2026-12-15', 'tgl_selesai' => '2026-12-25']))
            ->assertOk()
            ->assertSee('TRX-202612-099')
            ->assertDontSee('TRX-202612-001');

        // Filter invalid diabaikan dengan aman
        $this->get(route('transaksi.index', ['kategori' => 'invalid', 'tgl_mulai' => 'bukan-tanggal']))
            ->assertOk()
            ->assertViewHas('transaksi', fn ($p) => $p->total() === 12);
    }
}
