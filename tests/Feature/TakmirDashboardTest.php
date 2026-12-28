<?php

namespace Tests\Feature;

use App\Models\PosDana;
use Database\Seeders\MasjidAlFalahSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TakmirDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_takmir_renders_segregated_funds(): void
    {
        $this->seed(MasjidAlFalahSeeder::class);

        $response = $this->get('/takmir');

        $response->assertOk()
            ->assertSee('Masjid Al Falah Gadang')
            ->assertSee('Kas Operasional / Infaq Umum')
            ->assertSee('Dana Zakat (Maal &amp; Fitrah)', false)
            ->assertSee('Dana Wakaf Produktif')
            ->assertSee('Dana Sosial &amp; Santunan Yatim', false);
    }

    public function test_can_record_transaction_and_blocks_wakaf_pokok_withdrawal(): void
    {
        $this->seed(MasjidAlFalahSeeder::class);

        $operasional = PosDana::where('kategori_syariah', 'operasional')->firstOrFail();
        $initialSaldo = (float) $operasional->saldo_saat_ini;

        $this->post('/takmir/transaksi', [
            'pos_dana_id' => $operasional->id,
            'tipe' => 'masuk',
            'akad' => 'Infaq Kotak Jumat',
            'nominal_pokok' => 500000,
            'metode_bayar' => 'tunai',
            'keterangan' => 'Uji coba pencatatan kas',
        ])->assertRedirect();

        $this->assertEquals($initialSaldo + 500000, (float) $operasional->fresh()->saldo_saat_ini);

        $wakaf = PosDana::where('kategori_syariah', 'wakaf')->firstOrFail();
        $wakafSaldo = (float) $wakaf->saldo_saat_ini;

        $this->post('/takmir/transaksi', [
            'pos_dana_id' => $wakaf->id,
            'tipe' => 'keluar',
            'akad' => 'Penarikan Pokok Wakaf',
            'nominal_pokok' => 1000000,
            'metode_bayar' => 'transfer',
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertEquals($wakafSaldo, (float) $wakaf->fresh()->saldo_saat_ini);
    }

    public function test_laporan_jumat_page_loads(): void
    {
        $this->seed(MasjidAlFalahSeeder::class);

        $this->get('/takmir/laporan-jumat')
            ->assertOk()
            ->assertSee('Laporan Keuangan Pekanan (Jumat)');
    }
}

