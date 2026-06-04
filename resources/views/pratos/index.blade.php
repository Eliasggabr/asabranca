<x-app-layout>
    <x-slot name="header">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Cardápio - Asa Branca') }}
        </h2>
        
        <a href="{{ route('dashboard') }}" class="inline-flex items-center bg-gray-800 hover:bg-gray-950 text-white text-xs font-bold px-4 py-2 rounded-lg shadow-sm transition duration-150 ease-in-out">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"></path>
            </svg>
            Voltar ao Painel
        </a>
    </div>
</x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 h-fit">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Novo Prato</h3>
                    
                    <form action="{{ route('pratos.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="nome" class="block text-sm font-medium text-gray-700 mb-1">Nome do Prato</label>
                            <input type="text" name="nome" id="nome" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required placeholder="Ex: Baião de Dois">
                        </div>

                        <div class="mb-4">
                            <label for="categoria_id" class="block text-sm font-medium text-gray-700 mb-1">Categoria</label>
                            <select name="categoria_id" id="categoria_id" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">Selecione uma categoria</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nome }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="preco" class="block text-sm font-medium text-gray-700 mb-1">Preço (R$)</label>
                            <input type="number" name="preco" id="preco" step="0.01" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required placeholder="0.00">
                        </div>

                        <div class="mb-4">
                            <label for="descricao" class="block text-sm font-medium text-gray-700 mb-1">Descrição / Ingredientes</label>
                            <textarea name="descricao" id="descricao" rows="3" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Opcional..."></textarea>
                        </div>
                        
                        <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-semibold py-2 px-4 rounded-md shadow transition duration-150">
                            Cadastrar no Cardápio
                        </button>
                    </form>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 md:col-span-2">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Lista de Pratos</h3>
                    
                    @if($pratos->isEmpty())
                        <p class="text-gray-500 text-sm py-4">Nenhum prato cadastrado ainda no cardápio.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 text-gray-700 text-xs font-semibold uppercase border-b border-gray-200">
                                        <th class="p-3">Nome</th>
                                        <th class="p-3">Categoria</th>
                                        <th class="p-3">Preço</th>
                                        <th class="p-3 text-center">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 text-gray-600 text-sm">
                                    @foreach($pratos as $prato)
                                        <tr class="hover:bg-gray-50">
                                            <td class="p-3 font-medium text-gray-900">{{ $prato->nome }}</td>
                                            <td class="p-3">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    {{ $prato->categoria->nome }}
                                                </span>
                                            </td>
                                            <td class="p-3 font-semibold text-gray-900">R$ {{ number_format($prato->preco, 2, ',', '.') }}</td>
                                            <td class="p-3 text-center">
                                                <form action="{{ route('pratos.destroy', $prato) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este prato?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 font-semibold text-xs">
                                                        Excluir
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>