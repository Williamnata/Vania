<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\SalvaFoto;
use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    use SalvaFoto;

    private function regras(): array
    {
        return [
            'nome' => 'required|max:80',
            'descricao' => 'nullable|max:150',
            'ordem' => 'nullable|integer|min:0',
            'foto' => 'nullable|image|max:8192',
        ];
    }

    public function index()
    {
        return view('admin.categorias.index', ['categorias' => Categoria::withCount('produtos')->orderBy('ordem')->orderBy('nome')->get()]);
    }

    public function create()
    {
        return view('admin.categorias.form', ['categoria' => new Categoria]);
    }

    public function store(Request $r)
    {
        $d = $r->validate($this->regras());
        $d['ativo'] = $r->boolean('ativo');
        $d['ordem'] = $d['ordem'] ?? 0;
        $d['foto'] = $this->salvarFoto($r, 'categorias');
        Categoria::create($d);

        return redirect()->route('admin.categorias.index')->with('ok', 'Categoria criada.');
    }

    public function edit(Categoria $categoria)
    {
        return view('admin.categorias.form', compact('categoria'));
    }

    public function update(Request $r, Categoria $categoria)
    {
        $d = $r->validate($this->regras());
        $d['ativo'] = $r->boolean('ativo');
        $d['ordem'] = $d['ordem'] ?? 0;
        $d['foto'] = $this->salvarFoto($r, 'categorias', $categoria->foto);
        $categoria->update($d);

        return redirect()->route('admin.categorias.index')->with('ok', 'Categoria atualizada.');
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->produtos->each(fn ($p) => $this->apagarFoto($p->foto));
        $this->apagarFoto($categoria->foto);
        $categoria->delete();

        return redirect()->route('admin.categorias.index')->with('ok', 'Categoria e suas peças foram excluídas.');
    }
}
