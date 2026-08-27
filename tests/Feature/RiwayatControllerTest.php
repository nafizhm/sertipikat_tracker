<?php

namespace Tests\Feature;

use App\Models\Riwayat;
use App\Models\Sertipikat;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RiwayatControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_cannot_access_riwayat(): void
    {
        $this->get('/riwayat')->assertRedirect('/login');
    }

    public function test_index_renders_riwayat_and_modal_forms(): void
    {
        $user = User::factory()->create();
        $sertipikat = Sertipikat::factory()->create([
            'nomor_sertipikat' => 'SHM-009',
            'atas_nama' => 'Budi Santoso',
        ]);
        $riwayat = Riwayat::factory()->for($sertipikat)->create([
            'nama_menyerahkan' => 'Andi',
            'nama_menerima' => 'Siti',
            'keperluan' => 'Pengecekan dokumen',
            'tanggal' => '2026-08-27',
        ]);

        $response = $this->actingAs($user)->get('/riwayat');

        $response->assertSee('SHM-009')
            ->assertSee('Budi Santoso')
            ->assertSee('Andi')
            ->assertSee('Siti')
            ->assertSee('Pengecekan dokumen')
            ->assertSee('27 Agustus 2026')
            ->assertSee('class=\'datatable-number-column\'>1</td>', false)
            ->assertSee('id=\'create-riwayat-modal\'', false)
            ->assertSee('id=\'edit-riwayat-'.$riwayat->id.'-modal\'', false);
    }

    public function test_index_warns_when_certificate_data_is_empty(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/riwayat');

        $response->assertSee('Tambahkan data sertipikat terlebih dahulu sebelum membuat riwayat.')
            ->assertSee('disabled', false);
    }

    public function test_authenticated_user_can_store_riwayat(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $sertipikat = Sertipikat::factory()->create();
        $bukti = UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf');

        $response = $this->actingAs($user)->post('/riwayat', $this->validPayload($sertipikat, [
            'bukti' => $bukti,
        ]));

        $response->assertRedirect('/riwayat')
            ->assertSessionHas('success', 'Riwayat berhasil ditambahkan.');
        $riwayat = Riwayat::query()->where('keperluan', 'Proses pengecekan dokumen.')->firstOrFail();
        $this->assertSame($sertipikat->id, $riwayat->sertipikat_id);
        $this->assertModelExists($riwayat);
        Storage::disk('local')->assertExists($riwayat->bukti_path);
    }

    public function test_validation_rejects_empty_and_unknown_certificate_data(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from('/riwayat')->post('/riwayat', [
            'sertipikat_id' => 999999,
        ]);

        $response->assertRedirect('/riwayat')
            ->assertSessionHasErrors(['sertipikat_id', 'nama_menyerahkan', 'nama_menerima', 'keperluan', 'tanggal']);
        $this->assertSame(0, Riwayat::query()->count());
    }

    public function test_authenticated_user_can_update_riwayat(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('bukti-riwayat/lama.pdf', 'bukti lama');
        $user = User::factory()->create();
        $sertipikat = Sertipikat::factory()->create();
        $riwayat = Riwayat::factory()->for($sertipikat)->create(['bukti_path' => 'bukti-riwayat/lama.pdf']);
        $buktiBaru = UploadedFile::fake()->image('bukti-baru.jpg');

        $response = $this->actingAs($user)->put('/riwayat/'.$riwayat->id, $this->validPayload($sertipikat, [
            'nama_menerima' => 'Dewi Lestari',
            'bukti' => $buktiBaru,
        ]));

        $response->assertRedirect('/riwayat')
            ->assertSessionHas('success', 'Riwayat berhasil diperbarui.');
        $riwayat->refresh();
        $this->assertSame('Dewi Lestari', $riwayat->nama_menerima);
        Storage::disk('local')->assertMissing('bukti-riwayat/lama.pdf');
        Storage::disk('local')->assertExists($riwayat->bukti_path);
    }

    public function test_authenticated_user_can_delete_riwayat(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('bukti-riwayat/bukti.pdf', 'bukti');
        $user = User::factory()->create();
        $riwayat = Riwayat::factory()->create(['bukti_path' => 'bukti-riwayat/bukti.pdf']);

        $response = $this->actingAs($user)->delete('/riwayat/'.$riwayat->id);

        $response->assertRedirect()
            ->assertSessionHas('success', 'Riwayat berhasil dihapus.');
        $this->assertModelMissing($riwayat);
        Storage::disk('local')->assertMissing('bukti-riwayat/bukti.pdf');
    }

    public function test_authenticated_user_can_preview_private_evidence_inline(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('bukti-riwayat/bukti.pdf', 'isi bukti');
        $user = User::factory()->create();
        $riwayat = Riwayat::factory()->create(['bukti_path' => 'bukti-riwayat/bukti.pdf']);

        $response = $this->actingAs($user)->get('/riwayat/'.$riwayat->id.'/bukti');

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'inline; filename=bukti.pdf');
    }

    public function test_authenticated_user_can_print_handover_report_as_fpdf(): void
    {
        $user = User::factory()->create();
        $sertipikat = Sertipikat::factory()->create(['nomor_sertipikat' => 'SHM/001']);
        $riwayat = Riwayat::factory()->for($sertipikat)->create([
            'nama_menyerahkan' => 'Andi Saputra',
            'nama_menerima' => 'Siti Aminah',
            'tanggal' => '2026-08-27',
        ]);

        $response = $this->actingAs($user)->get('/riwayat/'.$riwayat->id.'/cetak');

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'inline; filename=berita-acara-shm001.pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_upload_rejects_unsupported_evidence_file(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $sertipikat = Sertipikat::factory()->create();
        $file = UploadedFile::fake()->create('bukti.txt', 10, 'text/plain');

        $response = $this->actingAs($user)->from('/riwayat')->post('/riwayat', $this->validPayload($sertipikat, [
            'bukti' => $file,
        ]));

        $response->assertRedirect('/riwayat')
            ->assertSessionHasErrors(['bukti' => 'Bukti harus berupa PDF, JPG, JPEG, atau PNG.']);
        $this->assertSame(0, Riwayat::query()->count());
    }

    public function test_deleting_certificate_also_deletes_its_history(): void
    {
        $sertipikat = Sertipikat::factory()->create();
        $riwayat = Riwayat::factory()->for($sertipikat)->create();

        $sertipikat->delete();

        $this->assertModelMissing($riwayat);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(Sertipikat $sertipikat, array $overrides = []): array
    {
        return array_merge([
            'sertipikat_id' => $sertipikat->id,
            'nama_menyerahkan' => 'Andi Saputra',
            'nama_menerima' => 'Siti Aminah',
            'keperluan' => 'Proses pengecekan dokumen.',
            'tanggal' => '2026-08-27',
        ], $overrides);
    }
}
