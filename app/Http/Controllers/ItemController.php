<?php

namespace App\Http\Controllers;

use App\Models\Item; // 1. Importe seu Model
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::all();

        return view('items.index', [
            'items' => $items
        ]);
    }

    public function addRandom()
    {

        Item::create([
            'name' => 'Item Aleatório ' . Str::random(5),
            'description' => 'Esta é uma descrição gerada automaticamente em ' . now()->toDateTimeString(),
        ]);

        return redirect()->route('items.index')
            ->with('success', '1 item aleatório foi adicionado com sucesso!');
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('items.index')
            ->with('success', 'Item removido com sucesso!');
    }
}
