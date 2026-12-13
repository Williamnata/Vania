<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('categoria_id')->constrained('categorias')->cascadeOnDelete();
            $t->string('nome');
            $t->string('slug')->unique();
            $t->text('descricao')->nullable();
            $t->decimal('preco', 10, 2)->default(0);
            $t->boolean('preco_a_partir')->default(true);
            $t->string('foto')->nullable();
            $t->boolean('destaque')->default(false);
            $t->boolean('ativo')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
