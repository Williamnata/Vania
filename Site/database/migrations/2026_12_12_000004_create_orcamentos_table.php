<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orcamentos', function (Blueprint $t) {
            $t->id();
            $t->string('nome');
            $t->string('telefone', 30);
            $t->date('data_festa')->nullable();
            $t->string('tipo')->nullable();
            $t->unsignedInteger('convidados')->nullable();
            $t->text('mensagem')->nullable();
            $t->boolean('lido')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orcamentos');
    }
};
