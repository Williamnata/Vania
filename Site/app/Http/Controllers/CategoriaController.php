<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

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

}
