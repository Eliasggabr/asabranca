<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('pratos', function (Blueprint $table) {
        $table->id();
        $table->string('nome'); // Ex: "Baião de Dois"
        $table->text('descricao')->nullable();
        $table->decimal('preco', 8, 2);
        // Cria a chave estrangeira ligando o prato à sua categoria
        $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pratos');
    }
};
