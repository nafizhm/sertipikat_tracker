<?php

namespace Tests\Feature;

use App\Models\LokasiPihak;
use App\Models\User;
use Database\Seeders\LokasiPihakSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LokasiPihakControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_access_lokasi_pihak(): void
    {
        $this->get('/lokasi-pihak')->assertRedirect('/login');
    }

    public function test_index_renders_data_number_and_modal_forms(): void
    {
        $user = User::factory()->create();
        $lokasiPihak = LokasiPihak::factory()->create([
            'nama' => 'Bank Nusantara',
            'keterangan' => 'Agunan proyek',
            'nama_pic' => 'Budi',
            'no_telp' => '0812-3456-7890',
        ]);

        $response = $this->actingAs($user)->get('/lokasi-pihak');

        $response->assertSee('Bank Nusantara')
            ->assertSee('Agunan proyek')
            ->assertSee('Budi')
            ->assertSee('0812-3456-7890')
            ->assertSee('class=\'datatable-number-column\'>1</td>', false)
            ->assertSee('id=\'create-lokasi-pihak-modal\'', false)
            ->assertSee('id=\'edit-lokasi-pihak-'.$lokasiPihak->id.'-modal\'', false);
    }

    public function test_authenticated_user_can_store_lokasi_pihak(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/lokasi-pihak', $this->validPayload());

        $response->assertRedirect('/lokasi-pihak')
            ->assertSessionHas('success', 'Lokasi / pihak berhasil ditambahkan.');
        $lokasiPihak = LokasiPihak::query()->where('nama', 'Bank Sentosa')->firstOrFail();
        $this->assertSame('Andi Saputra', $lokasiPihak->nama_pic);
        $this->assertModelExists($lokasiPihak);
    }

    public function test_validation_rejects_empty_and_invalid_lokasi_pihak_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from('/lokasi-pihak')->post('/lokasi-pihak', [
            'no_telp' => 'telepon rahasia',
        ]);

        $response->assertRedirect('/lokasi-pihak')
            ->assertSessionHasErrors([
                'nama' => 'The nama field is required.',
                'no_telp' => 'Nomor telepon hanya boleh berisi angka, spasi, +, tanda kurung, titik, atau tanda hubung.',
            ]);
        $this->assertSame(0, LokasiPihak::query()->count());
    }

    public function test_duplicate_name_is_rejected_but_current_name_can_be_retained_on_update(): void
    {
        $user = User::factory()->create();
        $lokasiPihak = LokasiPihak::factory()->create(['nama' => 'Kantor Utama']);

        $this->actingAs($user)->post('/lokasi-pihak', $this->validPayload([
            'nama' => 'Kantor Utama',
        ]))->assertSessionHasErrors('nama');

        $this->actingAs($user)->put('/lokasi-pihak/'.$lokasiPihak->id, $this->validPayload([
            'nama' => 'Kantor Utama',
        ]))->assertRedirect('/lokasi-pihak');
        $this->assertSame(1, LokasiPihak::query()->where('nama', 'Kantor Utama')->count());
    }

    public function test_authenticated_user_can_update_lokasi_pihak(): void
    {
        $user = User::factory()->create();
        $lokasiPihak = LokasiPihak::factory()->create(['nama' => 'Bank Lama']);

        $response = $this->actingAs($user)->put('/lokasi-pihak/'.$lokasiPihak->id, $this->validPayload([
            'nama' => 'Bank Baru',
            'nama_pic' => 'Siti Aminah',
        ]));

        $response->assertRedirect('/lokasi-pihak')
            ->assertSessionHas('success', 'Lokasi / pihak berhasil diperbarui.');
        $lokasiPihak->refresh();
        $this->assertSame('Bank Baru', $lokasiPihak->nama);
        $this->assertSame('Siti Aminah', $lokasiPihak->nama_pic);
    }

    public function test_authenticated_user_can_delete_lokasi_pihak(): void
    {
        $user = User::factory()->create();
        $lokasiPihak = LokasiPihak::factory()->create();

        $response = $this->actingAs($user)->delete('/lokasi-pihak/'.$lokasiPihak->id);

        $response->assertRedirect()
            ->assertSessionHas('success', 'Lokasi / pihak berhasil dihapus.');
        $this->assertModelMissing($lokasiPihak);
    }

    public function test_index_escapes_user_provided_content(): void
    {
        $user = User::factory()->create();
        LokasiPihak::factory()->create([
            'nama' => '<script>alert(1)</script>',
            'keterangan' => '<img src=x onerror=alert(1)>',
        ]);

        $response = $this->actingAs($user)->get('/lokasi-pihak');

        $response->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    public function test_seeder_creates_eight_initial_records_without_duplicates(): void
    {
        $this->seed(LokasiPihakSeeder::class);
        $this->seed(LokasiPihakSeeder::class);

        $this->assertSame(8, LokasiPihak::query()->count());
        $this->assertDatabaseHas('lokasi_pihaks', ['nama' => 'Kantor']);
        $this->assertDatabaseHas('lokasi_pihaks', ['nama' => 'Pihak lainnya']);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Bank Sentosa',
            'keterangan' => 'Penyimpanan sertipikat agunan.',
            'nama_pic' => 'Andi Saputra',
            'no_telp' => '+62 812-3456-7890',
        ], $overrides);
    }
}
