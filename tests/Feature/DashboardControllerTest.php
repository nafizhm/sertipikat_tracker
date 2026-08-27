<?php

namespace Tests\Feature;

use App\Models\LokasiPihak;
use App\Models\Sertipikat;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_dashboard_displays_total_and_certificate_position_statistics(): void
    {
        $user = User::factory()->create();
        $kantor = LokasiPihak::factory()->create(['nama' => 'Kantor']);
        $bank = LokasiPihak::factory()->create(['nama' => 'Bank']);
        Sertipikat::factory()->count(2)->create(['lokasi_pihak_id' => $kantor->id]);
        Sertipikat::factory()->create(['lokasi_pihak_id' => $bank->id]);
        Sertipikat::factory()->create(['lokasi_pihak_id' => null]);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertViewHas('totalSertipikat', 4)
            ->assertViewHas('belumDitentukan', 1)
            ->assertViewHas('posisiSertipikat', function (Collection $posisi) use ($kantor, $bank): bool {
                return $posisi->firstWhere('id', $kantor->id)?->sertipikats_count === 2
                    && $posisi->firstWhere('id', $bank->id)?->sertipikats_count === 1;
            })
            ->assertSee('Total Sertipikat')
            ->assertSee('Posisi Sertipikat')
            ->assertSee('Belum ditentukan')
            ->assertSee('dashboard-position-card', false);
    }
}
