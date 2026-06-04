<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurante Asa Branca - Sabores do Sertão</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FDFBF7] text-gray-800 antialiased font-corpo">

    <header class="bg-[#120c00] text-[#FDFBF7] shadow-md relative z-20 py-3">
        <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-4">
            
            <a href="{{ route('home') }}" class="flex flex-col items-center transition hover:opacity-90 shrink-0 group">
                <span class="text-xl md:text-2xl font-titulo font-bold tracking-wide text-[#FDFBF7] group-hover:text-[#FFDEAD] transition">
                    Asa Branca
                </span>
                <span class="text-[10px] uppercase tracking-widest text-[#D2691E] font-medium -mt-0.5">
                    Sabores do Sertão
                </span>
            </a>

            <div class="flex items-center gap-4 flex-wrap justify-center md:justify-end">
                @auth
                    <span class="text-white text-sm mr-2">Olá, {{ auth()->user()->name }}</span>
                    
                    @if(!auth()->user()->adm)
                        <a href="{{ route('meusPedidos') }}" class="text-sm text-gray-200 hover:text-white mr-2 transition">Meus Pedidos</a>
                    @endif

                    @if(auth()->user()->adm) 
                        <a href="{{ url('/dashboard') }}" class="bg-[#D2691E] hover:bg-[#8B4513] text-white text-sm font-bold px-4 py-2 rounded shadow transition mr-2">
                            Cozinha
                        </a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline m-0">
                        @csrf
                        <button type="submit" class="text-sm text-red-400 hover:text-red-500 transition font-semibold bg-transparent border-none cursor-pointer">
                            Sair
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-[#D2691E] hover:bg-[#8B4513] text-white text-sm font-bold px-5 py-2 rounded-lg transition shadow-md whitespace-nowrap">
                        Entrar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <section class="relative h-[90vh] w-full flex items-center justify-center bg-cover bg-center bg-no-repeat" 
             style="background-image: url('https://images.unsplash.com/photo-1559688665-040666a2f326?q=80&w=870&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');">
        
        <div class="absolute inset-0 bg-black/70 z-0"></div>

        <div class="relative z-10 text-center px-4 max-w-2xl">
            <h2 class="text-4xl md:text-5xl font-titulo font-bold text-[#FDFBF7] drop-shadow-xl mb-4">
                Restaurante Asa Branca
            </h2>
            <p class="text-lg md:text-xl text-[#FFDEAD] italic mb-8 drop-shadow-md">
                Receitas tradicionais feitas com amor, tempero forte e ingredientes selecionados.
            </p>
            <a href="#cardapio" class="inline-block bg-[#D2691E] hover:bg-[#8B4513] text-[#FDFBF7] font-bold px-6 py-3 rounded-full shadow-lg transition duration-300 transform hover:scale-105">
                Ver o Cardápio 
            </a>
        </div>
    </section>

    <main id="cardapio" class="max-w-7xl mx-auto px-4 py-12 scroll-mt-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start w-full">
            
            <div class="lg:col-span-2 w-full">
                @if(session('error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
                </option>
                @endif

                <h2 class="text-2xl font-titulo font-bold text-[#8B4513] border-b-2 border-[#D2691E] pb-2 mb-8">Cardápio</h2>

                @foreach($categorias as $categoria)
                    @if($categoria->pratos->isNotEmpty())
                        <div class="mb-10">
                            <h3 class="text-xl font-bold text-[#CD853F] mb-4 flex items-center gap-2">
                                 {{ $categoria->nome }}
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($categoria->pratos as $prato)
                                    <div class="bg-white p-4 rounded-xl border border-[#EEDC82] shadow-sm flex flex-col justify-between hover:shadow-md transition">
                                        <div>
                                            <div class="flex justify-between items-start gap-2">
                                                <h4 class="font-bold text-gray-900 text-base">{{ $prato->nome }}</h4>
                                                <span class="text-[#8B4513] font-bold whitespace-nowrap">R$ {{ number_format($prato->preco, 2, ',', '.') }}</span>
                                            </div>
                                            <p class="text-gray-500 text-xs mt-1 leading-relaxed">{{ $prato->descricao ?? 'Sem descrição disponível.' }}</p>
                                        </div>
                                        <button onclick="adicionarAoCarrinho('{{ $prato->nome }}', {{ $prato->preco }})" class="mt-4 w-full bg-[#8B4513] hover:bg-[#D2691E] text-[#FDFBF7] text-xs font-bold py-2 px-3 rounded-lg shadow-sm transition">
                                            + Adicionar ao Pedido
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="bg-white p-6 rounded-2xl border-2 border-[#EEDC82] shadow-md h-fit sticky top-6">
                <h3 class="text-lg font-serif font-bold text-[#8B4513] border-b border-gray-200 pb-3 mb-4 flex items-center gap-2">
                    🛒 Carrinho
                </h3>
                
                <div id="itens-carrinho" class="space-y-3 text-sm text-gray-600 max-h-60 overflow-y-auto pr-1">
                    <p class="text-gray-400 text-xs text-center py-6 italic">O carrinho está vazio. Escolha um prato arretado de bom!</p>
                </div>

                <div class="border-t border-gray-200 mt-4 pt-4">
                    <div class="flex justify-between font-bold text-base text-gray-900 mb-6">
                        <span>Total do Pedido:</span>
                        <span id="total-carrinho">R$ 0,00</span>
                    </div>

                    @auth
                        <form action="{{ route('cliente.pedido.store') }}" method="POST" onsubmit="return verificarEnvio(event)">
                            @csrf
                            
                            <input type="hidden" name="itens_resumo" id="input-itens" value="">
                            <input type="hidden" name="total" id="input-total" value="">

                            <button type="submit" id="btn-finalizar" disabled class="w-full bg-[#D2691E] text-white font-bold py-3 px-4 rounded-xl shadow opacity-50 cursor-not-allowed transition">
                                Finalizar Pedido
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="w-full bg-gray-700 text-white font-bold py-3 px-4 rounded-xl shadow text-center block text-sm hover:bg-gray-800 transition">
                            Faça login para Finalizar o Pedido
                        </a>
                    @endauth
                </div>
            </div>

        </div> 
    </main>

    <script>
        let carrinho = [];

        function adicionarAoCarrinho(nome, preco) {
            const itemExistente = carrinho.find(item => item.nome === nome);
            if (itemExistente) {
                itemExistente.quantidade++;
            } else {
                carrinho.push({ nome: nome, preco: preco, WebKitTransition: 1, quantidade: 1 });
            }
            renderizarCarrinho();
        }

        function removerDoCarrinho(nome) {
            carrinho = carrinho.filter(item => item.nome !== nome);
            renderizarCarrinho();
        }

        function renderizarCarrinho() {
            const container = document.getElementById('itens-carrinho');
            const totalText = document.getElementById('total-carrinho');
            const btn = document.getElementById('btn-finalizar');
            
            if (carrinho.length === 0) {
                container.innerHTML = '<p class="text-gray-400 text-xs text-center py-6 italic">O carrinho está vazio. Escolha um prato arretado de bom!</p>';
                totalText.innerText = 'R$ 0,00';
                if(btn) { 
                    btn.disabled = true; 
                    btn.classList.add('opacity-50', 'cursor-not-allowed'); 
                    btn.classList.remove('hover:bg-[#8B4513]');
                }
                return;
            }

            let html = '';
            let total = 0;

            carrinho.forEach(item => {
                const subtotal = item.preco * item.quantidade;
                total += subtotal;
                html += `
                    <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                        <div>
                            <span class="font-semibold text-gray-900">${item.quantidade}x</span> ${item.nome}
                            <div class="text-xs text-gray-400">R$ ${item.preco.toFixed(2).replace('.', ',')} cada</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-gray-800">R$ ${subtotal.toFixed(2).replace('.', ',')}</span>
                            <button onclick="removerDoCarrinho('${item.nome}')" class="text-red-500 hover:text-red-700 text-xs font-bold">✕</button>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
            totalText.innerText = 'R$ ' + total.toFixed(2).replace('.', ',');
            
            if(btn) {
                btn.disabled = false;
                btn.classList.remove('opacity-50', 'cursor-not-allowed');
                btn.classList.add('hover:bg-[#8B4513]');
            }

            const inputTotal = document.getElementById('input-total');
            const inputItens = document.getElementById('input-itens');
            
            if(inputTotal && inputItens) {
                inputTotal.value = total.toFixed(2);
                inputItens.value = carrinho.map(i => `${i.quantidade}x ${i.nome}`).join(', ');
            }
        }

        function verificarEnvio(e) {
            if (carrinho.length === 0) {
                alert('Seu carrinho está vazio!');
                e.preventDefault();
                return false;
            }
            return true;
        }
    </script>
</body>
</html>