<?php

namespace Database\Factories;

use App\Models\Sertipikat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sertipikat>
 */
class SertipikatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'lokasi_pihak_id' => null,
            'nomor_sertipikat' => fake()->unique()->numerify('SHM-####'),
            'jenis' => fake()->randomElement(['SHM', 'SHGB', 'SHP']),
            'atas_nama' => fake()->name(),
            'luas' => fake()->randomFloat(2, 60, 5000),
            'nomor_kavling' => fake()->optional()->bothify('KAV-##??'),
            'cluster_perumahan' => fake()->optional()->company(),
            'tanggal_terbit' => fake()->dateTimeBetween('-20 years', 'now')->format('Y-m-d'),
            'scan_path' => null,
            'catatan' => fake()->optional()->sentence(),
        ];
    }
}
