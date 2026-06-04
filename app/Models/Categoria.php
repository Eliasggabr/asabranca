<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $fillable = ['nome']; // Permite salvar o nome via formulário

    // Uma categoria tem muitos pratos
    public function pratos() {
        return $this->hasMany(Prato::class);
    }
}
