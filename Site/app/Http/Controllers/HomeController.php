<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Categoria;
use App\Models\Produto;

class HomeController extends Controller
{
    public function index()
    {
        return view('site.home', [
            'banners' => Banner::ativos()->get(),
            'categorias' => Categoria::ativas()->get(),
            'destaques' => Produto::ativos()->with('categoria')->where('destaque', true)->latest()->take(4)->get(),
        ]);
    }
}
