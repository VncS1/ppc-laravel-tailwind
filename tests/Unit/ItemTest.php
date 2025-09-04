<?php

namespace Tests\Unit;


use App\Models\Item; // Importe seu Model
use PHPUnit\Framework\TestCase;

class ItemTest extends TestCase
{
    public function test_name_attribute_is_always_set_to_uppercase(): void
    {
   
        $item = new Item();

        $item->name = 'Meu Item de Teste';

        $this->assertEquals('MEU ITEM DE TESTE', $item->name);

        $item->name = 'Outro nome';
        $this->assertEquals('OUTRO NOME', $item->name);
    }
}