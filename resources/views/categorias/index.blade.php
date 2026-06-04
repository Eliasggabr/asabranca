<x-app-layout>
    <x-slot name="header">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gerenciar Categorias - Asa Branca') }}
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
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Nova Categoria</h3>
                    
                    <form action="{{ route('categorias.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="nome" class="block text-sm font-medium text-gray-700 mb-1">Nome da Categoria</label>
                            <input type="text" name="nome" id="nome" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Ex: Bebidas, Sobremesas" required>
                            @error('nome')
                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md shadow transition duration-150">
                            Cadastrar Categoria
                        </button>
                    </form>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 md:col-span-2">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Categorias Existentes</h3>
                    
                    @if($categorias->isEmpty())
                        <p class="text-gray-500 text-sm">Nenhuma categoria cadastrada ainda no cardápio.</p>
                    @else
                        <div class="border-t border-gray-200 divide-y divide-gray-200">
                            @foreach($categorias as $categoria)
                                <div class="py-3 flex justify-between items-center">
                                    <span class="text-gray-700 font-medium">{{ $categoria->nome }}</span>
                                    
                                    <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta categoria? Todos os pratos dela serão apagados.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 font-semibold text-sm">
                                            Excluir
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>