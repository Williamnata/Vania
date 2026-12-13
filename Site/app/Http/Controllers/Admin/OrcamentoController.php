<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Orcamento;

class OrcamentoController extends Controller
{
    public function index()
    {
        return view('admin.orcamentos.index', ['orcamentos' => Orcamento::latest()->get()]);
    }

    public function show(Orcamento $orcamento)
    {
        $orcamento->update(['lido' => true]);

        return view('admin.orcamentos.show', compact('orcamento'));
    }

    public function destroy(Orcamento $orcamento)
    {
        $orcamento->delete();

        return redirect()->route('admin.orcamentos.index')->with('ok', 'Pedido excluído.');
    }
}
