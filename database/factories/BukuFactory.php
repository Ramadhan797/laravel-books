<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Buku>
 */
class BukuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => $this->faker->sentence(4),
            'pengarang' => $this->faker->name,
            'cover' => '',
            'tahun_terbit' => $this->faker->year,
            'kategori_id' => \App\Models\Kategori::inRandomOrder()->first()->id ?? 1,
            'penerbit_id' => \App\Models\Penerbit::inRandomOrder()->first()->id ?? 1,
            'stok' => $this->faker->numberBetween(0, 100),
            'harga' => $this->faker->randomFloat(2, 10, 500),
        ];
    }
}
