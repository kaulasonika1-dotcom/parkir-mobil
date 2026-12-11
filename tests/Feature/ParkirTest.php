<?php

namespace Tests\Feature;

use App\Models\Parkir;
use App\Services\TarifService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParkirTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_utama_terbuka(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_kendaraan_masuk_mendapat_slot(): void
    {
        $this->post('/masuk', ['plat' => 'bh 1234 ab', 'jenis' => 'sedan', 'pemilik' => 'Uji'])
            ->assertRedirect('/');

        $this->assertDatabaseHas('parkirs', ['plat' => 'BH 1234 AB', 'slot' => 'A1', 'status' => 'parkir']);
    }

    public function test_plat_ganda_ditolak(): void
    {
        $data = ['plat' => 'BH 1 A', 'jenis' => 'sedan', 'pemilik' => 'Uji'];
        $this->post('/masuk', $data);
        $this->post('/masuk', $data)->assertSessionHasErrors('plat');
    }

    public function test_tarif_sedan_tiga_jam(): void
    {
        $p = new Parkir(['jenis' => 'sedan', 'member' => false, 'masuk_at' => now()->subMinutes(150)]);
        $h = (new TarifService())->hitung($p);

        // 3 jam: 8.000 + 2 x 5.000 = 18.000, tanpa diskon.
        $this->assertSame(18000, $h['total']);
    }

    public function test_diskon_member_dan_denda(): void
    {
        $p = new Parkir(['jenis' => 'sedan', 'member' => true, 'masuk_at' => now()->subMinutes(30)]);
        $h = (new TarifService())->hitung($p, true);

        // 8.000 - 15% (1.200) + 50.000 = 56.800
        $this->assertSame(56800, $h['total']);
    }
}
