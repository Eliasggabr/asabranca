<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prato extends Model
{
    protected $fillable = ['nome', 'descricao', 'preco', 'categoria_id'];

    // Um prato pertence a uma categoria
    public function categoria() {
        return $this->belongsTo(Categoria::class);
    }
}