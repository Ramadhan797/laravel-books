<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Penjualan>
 */
class PenjualanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'buku_id' => \App\Models\Buku::factory(),
            'user_id' => \App\Models\User::factory(),
            'jumlah' => fake()->numberBetween(1, 10),
            'harga_total' => fake()->randomFloat(2, 100, 1000),
            'tanggal_penjualan' => fake()->date(),
        ];
    }
}
