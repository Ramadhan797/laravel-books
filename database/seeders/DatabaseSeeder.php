<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Buku;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        /** User::factory()->create([
        *       'name' => 'Ika Farikha',
        *       'email' => 'fika1717@gmail.com',
        *       'password' => Hash::make('12345678'),
        *   ]); */

        \App\Models\Kategori::factory()->count(10)->create();
        \App\Models\Penerbit::factory()->count(10)->create();
        Buku::factory()->count(50)->create();

        \App\Models\Penjualan::factory()->count(100)->create();
    }
}
