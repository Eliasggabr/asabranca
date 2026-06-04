<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Meus Pedidos - Asa Branca') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-medium text-gray-900">Histórico de Pedidos</h3>
                    <a href="/" class="text-sm font-bold text-[#8B4513] hover:underline">← Voltar para o Cardápio</a>
                </div>

                @if($pedidos->isEmpty())
                    <p class="text-gray-500 text-center py-8">Você ainda não realizou nenhum pedido.</p>
                @else
                    <div class="space-y-4">
                        @foreach($pedidos as $pedido)
                            <div class="border border-[#EEDC82] rounded-xl p-4 bg-[#FDFBF7]">
                                <div class="flex justify-between items-start border-b border-gray-200 pb-2 mb-2">
                                    <div>
                                        <span class="text-xs text-gray-400 font-mono">PEDIDO #{{ $pedido->id }}</span>
                                        <div class="text-xs text-gray-500">{{ $pedido->created_at->format('d/m/Y \à\s H:i') }}</div>
                                    </div>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                                        @if($pedido->status == 'Pendente') bg-yellow-100 text-yellow-800
                                        @elseif($pedido->status == 'Preparando') bg-blue-100 text-blue-800
                                        @else bg-green-100 text-green-800 @endif">
                                        ● {{ $pedido->status }}
                                    </span>
                                </div>
                                <div class="text-sm text-gray-700 whitespace-pre-line leading-relaxed">
                                    {{ $pedido->itens_resumo }}
                                </div>
                                <div class="text-right border-t border-gray-100 mt-2 pt-2 font-bold text-gray-900">
                                    Total: R$ {{ number_format($pedido->total, 2, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>