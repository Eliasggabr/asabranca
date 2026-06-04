<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    // Tela do Painel do Gerente (Monitor da Cozinha)
    public function index() {
        $pedidos = Pedido::with('user')->orderBy('created_at', 'desc')->get();
        return view('pedidos.index', compact('pedidos'));
    }

    // Cliente finaliza o pedido pelo site
    public function storeReal(Request $request)
    {
        // 1. Valida se os dados chegaram do formulário
        $request->validate([
            'itens' => 'required',
            'total' => 'required',
        ]);

        // 2. Cria o pedido salvando na coluna correta que está no seu banco
        Pedido::create([
            'user_id'      => auth()->id(),
            'itens_resumo' => $request->itens, 
            'total'        => $request->total,
            'status'       => 'Pendente', 
        ]);

        // 3. Redireciona o cliente de volta com uma mensagem de sucesso
        return redirect()->route('home')->with('sucesso', 'Pedido enviado para a cozinha com sucesso!');
    }

    // Tela de histórico do próprio cliente
    public function meusPedidos() {
        $pedidos = Pedido::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();
        return view('pedidos.cliente', compact('pedidos'));
    }

    // Gerente altera status da cozinha
    public function updateStatus(Request $request, $id) {
        $pedido = Pedido::findOrFail($id);
        $pedido->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Status do pedido atualizado!');
    }
}