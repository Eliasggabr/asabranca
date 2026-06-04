<?php

namespace App\Http\Controllers;

use App\Models\Prato;      // IMPORTANTE: Isto resolve o erro de classe não encontrada!
use App\Models\Categoria;  // IMPORTANTE: Isto permite encurtar o código
use Illuminate\Http\Request;
class PratoController extends Controller
{
    // Listar todos os pratos (E carregar o formulário na mesma tela)
    public function index() {
        $pratos = Prato::with('categoria')->get();
        $categorias = Categoria::all(); // ADICIONADO: Necessário para o formulário lateral funcionar
        
        return view('pratos.index', compact('pratos', 'categorias'));
    }

    // Tela de criação (Se preferir usar uma tela separada depois)
    public function create() {
        $categorias = Categoria::all();
        return view('pratos.create', compact('categorias'));
    }

    // Salvar no banco
    public function store(Request $request) {
        $request->validate([
            'nome' => 'required|string|max:255',
            'preco' => 'required|numeric',
            'categoria_id' => 'required|exists:categorias,id'
        ]);

        Prato::create($request->all());
        
        // Ajustado para voltar para a mesma página com a mensagem de sucesso
        return redirect()->back()->with('success', 'Prato criado com sucesso!');
    }

    // Tela de edição
    public function edit(Prato $prato) {
        $categorias = Categoria::all();
        return view('pratos.edit', compact('prato', 'categorias'));
    }

    // Atualizar no banco
    public function update(Request $request, Prato $prato) {
        $prato->update($request->all());
        return redirect()->route('pratos.index')->with('success', 'Prato atualizado!');
    }

    // Deletar do banco
    public function destroy(Prato $prato) {
        $prato->delete();
        return redirect()->route('pratos.index')->with('success', 'Prato excluído!');
    }
    public function cardapioPublico() {
        // Agora usamos apenas Categoria:: pois já importamos no topo!
        $categorias = Categoria::with('pratos')->get();
        return view('welcome', compact('categorias'));
    }
}
