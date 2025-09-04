<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Itens do Banco de Dados</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 p-8">
    <div class="max-w-xl mx-auto bg-white rounded-xl shadow-lg p-6">
        <h1 class="text-3xl font-bold text-center text-indigo-600 mb-6">
            Itens do Banco de Dados
        </h1>

        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
        @endif

        <div class="mb-6 text-center">
            <form action="/items/add-random" method="POST">
                @csrf {{-- Diretiva de segurança OBRIGATÓRIA do Laravel --}}
                <button type="submit" class="bg-indigo-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-indigo-700 transition-colors shadow-md">
                    Adicionar 1 Item
                </button>
            </form>
        </div>

        @if($items->count() > 0)
        <ul class="space-y-4">
            @foreach($items as $item)
            <li class="flex justify-between p-4 border border-gray-200 rounded-md bg-gray-50 hover:bg-gray-100 transition-colors">
                <div>
                    <strong class="block text-lg font-medium text-gray-800">
                        {{ $item->name }}
                    </strong>
                    <p class="text-gray-600 mt-1">
                        {{ $item->description }}
                    </p>
                </div>
                <div>
                    <form action="/items/{{ $item->id }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white font-bold py-1 px-3 rounded-md hover:bg-red-600 transition-colors text-sm">
                            Remover
                        </button>
                    </form>
                </div>
            </li>
            @endforeach
        </ul>
        @else
        <p class="text-center text-gray-500 italic">
            Não há itens cadastrados no momento.
        </p>
        @endif
    </div>
</body>

</html>