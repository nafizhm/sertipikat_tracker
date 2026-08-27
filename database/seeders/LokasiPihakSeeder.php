<?php

namespace Database\Seeders;

use App\Models\LokasiPihak;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LokasiPihakSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lokasiPihaks = [
            'Kantor',
            'Lemari/Rak',
            'Bank',
            'Notaris',
            'BPN',
            'Developer lain',
            'Konsumen',
            'Pihak lainnya',
        ];

        foreach ($lokasiPihaks as $nama) {
            LokasiPihak::query()->firstOrCreate(['nama' => $nama]);
        }
    }
}
