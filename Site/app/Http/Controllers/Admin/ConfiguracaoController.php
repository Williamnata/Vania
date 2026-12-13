<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Configuracao;
use Illuminate\Http\Request;

class ConfiguracaoController extends Controller
{
    public function edit()
    {
        return view('admin.configuracoes.edit', ['cfg' => Configuracao::atual()]);
    }

    public function update(Request $r)
    {
        $d = $r->validate([
            'whatsapp' => 'required|max:20',
            'email' => 'nullable|email|max:120',
            'instagram' => 'nullable|max:200',
            'texto_topo' => 'nullable|max:120',
        ]);
        $d['whatsapp'] = preg_replace('/\D/', '', $d['whatsapp']); // só números

        Configuracao::atual()->update($d);

        return back()->with('ok', 'Configurações salvas.');
    }
}
