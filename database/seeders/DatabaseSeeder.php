<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Adicione a linha abaixo
        $this->call([
            ItemSeeder::class,
        ]);
    }
}