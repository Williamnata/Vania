<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function show(Categoria $categoria)
    {
        abort_unless($categoria->ativo, 404);

        return view('site.categoria', [
            'categoria' => $categoria,
            'categorias' => Categoria::ativas()->get(),
            'produtos' => $categoria->produtos()->where('ativo', true)->orderBy('nome')->get(),
        ]);
    }

    public function search(Request $request)
    {
        $dados = $request->validate(['q' => 'nullable|string|max:100']);
        $termo = trim($dados['q'] ?? '');

        $produtos = $termo === '' ? collect() : Produto::ativos()
            ->with('categoria')
            ->whereHas('categoria', fn ($q) => $q->where('ativo', true))
            ->where(function ($q) use ($termo) {
                $q->where('nome', 'like', '%' . $termo . '%')
                    ->orWhere('descricao', 'like', '%' . $termo . '%');
            })
            ->orderBy('nome')
            ->get();

        return view('site.buscar', [
            'termo' => $termo,
            'produtos' => $produtos,
            'categorias' => Categoria::ativas()->get(),
        ]);
    }
}
