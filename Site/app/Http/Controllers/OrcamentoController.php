<?php

namespace App\Http\Controllers;

use App\Models\Orcamento;
use Illuminate\Http\Request;

class OrcamentoController extends Controller
{
    public function store(Request $r)
    {
        $dados = $r->validate([
            'nome' => 'required|max:120',
            'telefone' => 'required|max:30',
            'data_festa' => 'nullable|date|after_or_equal:today',
            'tipo' => 'nullable|max:60',
            'convidados' => 'nullable|integer|min:1|max:5000',
            'mensagem' => 'nullable|max:1500',
        ]);

        Orcamento::create($dados);

        return redirect(route('home') . '#contato')
            ->with('ok', 'Pedido enviado! Entraremos em contato em breve.');
    }
}
