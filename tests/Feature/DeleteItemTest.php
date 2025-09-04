<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Item; // 1. Importe o Model

class DeleteItemTest extends TestCase
{
    use RefreshDatabase;
    public function test_it_deletes_an_item_and_redirects(): void
    {
        // 1. Arrange (Preparação)
        // Cria um item no banco de dados para que possamos deletá-lo.
        // Usamos create() em vez de factory para ser mais direto.
        $item = Item::create([
            'name' => 'Item Para Deletar',
            'description' => 'Este item será removido.'
        ]);

        // Garante que o item foi criado antes de prosseguir.
        $this->assertDatabaseCount('items', 1);

        // 2. Act (Ação)
        // Simula uma requisição DELETE para a rota, passando o objeto do item.
        // O Laravel extrairá o ID automaticamente para a URL.
        $response = $this->delete(route('items.destroy', $item));

        // 3. Assert (Verificação)
        // Verifica se fomos redirecionados para a página inicial.
        $response->assertRedirect(route('items.index'));

        // Verifica se a tabela 'items' agora está vazia.
        $this->assertDatabaseCount('items', 0);

        // (Opcional, mas muito bom) Verifica especificamente se o
        // registro com os dados do item deletado não existe mais.
        $this->assertDatabaseMissing('items', [
            'id' => $item->id,
            'name' => 'ITEM PARA DELETAR' // Lembre-se que o mutator o salvou em maiúsculas
        ]);
    }
}