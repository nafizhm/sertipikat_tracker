<?php

namespace Tests\Feature;

use App\Models\LokasiPihak;
use App\Models\Sertipikat;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SertipikatControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_access_certificate_data(): void
    {
        $this->get('/data-sertipikat')->assertRedirect('/login');
    }

    public function test_index_renders_certificate_data_and_modal_forms(): void
    {
        $user = User::factory()->create();
        $sertipikat = Sertipikat::factory()->create([
            'nomor_sertipikat' => 'SHM-001',
            'cluster_perumahan' => 'Cluster Melati',
            'nomor_kavling' => 'A-12',
            'tanggal_terbit' => '2020-01-15',
            'scan_path' => 'sertipikat/scan.pdf',
        ]);

        $response = $this->actingAs($user)->get('/data-sertipikat');

        $response->assertSee('SHM-001')
            ->assertSee('15 Januari 2020')
            ->assertSee('Cluster Melati')
            ->assertSee('Kavling: A-12')
            ->assertSee('class=\'datatable-number-column\'>1</td>', false)
            ->assertSee('id=\'create-sertipikat-modal\'', false)
            ->assertSee('id=\'edit-sertipikat-'.$sertipikat->id.'-modal\'', false)
            ->assertSee('id=\'lampiran-sertipikat-'.$sertipikat->id.'-modal\'', false);
    }

    public function test_authenticated_user_can_store_certificate_with_private_scan(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $lokasiPihak = LokasiPihak::factory()->create(['nama' => 'Bank']);
        $scan = UploadedFile::fake()->create('sertipikat.pdf', 100, 'application/pdf');

        $response = $this->actingAs($user)->post('/data-sertipikat', $this->validPayload([
            'scan_sertipikat' => $scan,
            'lokasi_pihak_id' => $lokasiPihak->id,
        ]));

        $response->assertRedirect('/data-sertipikat')
            ->assertSessionHas('success', 'Data sertipikat berhasil ditambahkan.');
        $sertipikat = Sertipikat::query()->where('nomor_sertipikat', 'SHM-12345')->firstOrFail();
        $this->assertSame('Budi Santoso', $sertipikat->atas_nama);
        $this->assertSame($lokasiPihak->id, $sertipikat->lokasi_pihak_id);
        $this->assertModelExists($sertipikat);
        Storage::disk('local')->assertExists($sertipikat->scan_path);
    }

    public function test_validation_rejects_empty_certificate_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from('/data-sertipikat')->post('/data-sertipikat');

        $response->assertRedirect('/data-sertipikat')
            ->assertSessionHasErrors(['nomor_sertipikat', 'jenis', 'atas_nama', 'luas', 'tanggal_terbit']);
        $this->assertSame(0, Sertipikat::query()->count());
    }

    public function test_authenticated_user_can_update_certificate_and_replace_scan(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('sertipikat/lama.pdf', 'scan lama');
        $user = User::factory()->create();
        $sertipikat = Sertipikat::factory()->create([
            'nomor_sertipikat' => 'SHM-12345',
            'scan_path' => 'sertipikat/lama.pdf',
        ]);
        $scanBaru = UploadedFile::fake()->create('baru.pdf', 100, 'application/pdf');

        $response = $this->actingAs($user)->put('/data-sertipikat/'.$sertipikat->id, $this->validPayload([
            'atas_nama' => 'Siti Aminah',
            'scan_sertipikat' => $scanBaru,
        ]));

        $response->assertRedirect('/data-sertipikat')
            ->assertSessionHas('success', 'Data sertipikat berhasil diperbarui.');
        $sertipikat->refresh();
        $this->assertSame('Siti Aminah', $sertipikat->atas_nama);
        Storage::disk('local')->assertMissing('sertipikat/lama.pdf');
        Storage::disk('local')->assertExists($sertipikat->scan_path);
    }

    public function test_authenticated_user_can_preview_private_attachment_inline(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('sertipikat/scan.pdf', 'isi scan');
        $user = User::factory()->create();
        $sertipikat = Sertipikat::factory()->create(['scan_path' => 'sertipikat/scan.pdf']);

        $response = $this->actingAs($user)->get('/data-sertipikat/'.$sertipikat->id.'/lampiran');

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'inline; filename=scan.pdf');
    }

    public function test_authenticated_user_can_delete_certificate_and_its_scan(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('sertipikat/scan.pdf', 'isi scan');
        $user = User::factory()->create();
        $sertipikat = Sertipikat::factory()->create(['scan_path' => 'sertipikat/scan.pdf']);

        $response = $this->actingAs($user)->delete('/data-sertipikat/'.$sertipikat->id);

        $response->assertRedirect()
            ->assertSessionHas('success', 'Data sertipikat berhasil dihapus.');
        $this->assertModelMissing($sertipikat);
        Storage::disk('local')->assertMissing('sertipikat/scan.pdf');
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'nomor_sertipikat' => 'SHM-12345',
            'jenis' => 'SHM',
            'atas_nama' => 'Budi Santoso',
            'luas' => '120.50',
            'nomor_kavling' => 'A-12',
            'cluster_perumahan' => 'Cluster Melati',
            'tanggal_terbit' => '2020-01-15',
            'catatan' => 'Dokumen lengkap.',
        ], $overrides);
    }
}
