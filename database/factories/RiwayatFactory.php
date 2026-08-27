<?php

namespace Database\Factories;

use App\Models\Riwayat;
use App\Models\Sertipikat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Riwayat>
 */
class RiwayatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sertipikat_id' => Sertipikat::factory(),
            'nama_menyerahkan' => fake()->name(),
            'nama_menerima' => fake()->name(),
            'keperluan' => fake()->sentence(),
            'tanggal' => fake()->date(),
            'bukti_path' => null,
        ];
    }
}
