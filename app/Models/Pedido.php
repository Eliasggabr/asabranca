<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    // Define o nome correto da tabela se o Laravel não adivinhar
    protected $table = 'pedidos';

    // Campos autorizados para gravação no banco de dados
    protected $fillable = [
        'user_id', 
        'itens_resumo', 
        'total', 
        'status'
    ];

    // Relacionamento com o usuário que fez o pedido
    public function user() {
        return $this->belongsTo(User::class);
    }
}