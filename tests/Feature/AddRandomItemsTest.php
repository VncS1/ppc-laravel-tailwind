<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AddRandomItemsTest extends TestCase
{
    use RefreshDatabase; 

    public function test_it_adds_three_random_items_and_redirects(): void
    {
       
        $this->assertDatabaseCount('items', 0);

        $response = $this->post(route('items.addRandom'));
        
        $response->assertRedirect(route('items.index'));

        $this->assertDatabaseCount('items', 1);
    }
}