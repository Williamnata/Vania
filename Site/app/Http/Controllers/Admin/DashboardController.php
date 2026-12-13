<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Categoria;
use App\Models\Orcamento;
use App\Models\Produto;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'totais' => [
                'Categorias' => Categoria::count(),
                'Peças' => Produto::count(),
                'Banners' => Banner::count(),
                'Orçamentos novos' => Orcamento::where('lido', false)->count(),
            ],
            'recentes' => Orcamento::latest()->take(5)->get(),
        ]);
    }
}
