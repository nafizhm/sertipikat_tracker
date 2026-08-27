<?php

namespace Database\Factories;

use App\Models\LokasiPihak;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LokasiPihak>
 */
class LokasiPihakFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->unique()->company(),
            'keterangan' => fake()->optional()->sentence(),
            'nama_pic' => fake()->optional()->name(),
            'no_telp' => fake()->optional()->numerify('08##########'),
        ];
    }
}
