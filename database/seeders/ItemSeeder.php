<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item; // 1. IMPORTE O SEU MODEL

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        
        Item::truncate();

        Item::create([
            'name' => 'primeiro item de teste',
            'description' => 'Descrição vai aqui.',
        ]);

        Item::create([
            'name' => 'segundo item de teste',
            'description' => 'Outra descrição.',
        ]);

        Item::create([
            'name' => 'terceiro item de teste',
            'description' => 'E mais uma.',
        ]);
    }
}