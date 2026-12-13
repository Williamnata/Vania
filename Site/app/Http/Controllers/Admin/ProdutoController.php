<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\SalvaFoto;
use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    use SalvaFoto;

    private function regras(): array
    {
        return [
            'categoria_id' => 'required|exists:categorias,id',
            'nome' => 'required|max:120',
            'descricao' => 'nullable|max:1000',
            'preco' => 'required|numeric|min:0|max:99999999',
            'foto' => 'nullable|image|max:8192',
        ];
    }

    private function dados(Request $r): array
    {
        $d = $r->validate($this->regras());
        foreach (['preco_a_partir', 'destaque', 'ativo'] as $c) {
            $d[$c] = $r->boolean($c);
        }

        return $d;
    }

    public function index(Request $r)
    {
        $produtos = Produto::with('categoria')
            ->when($r->categoria, fn ($q, $c) => $q->where('categoria_id', $c))
            ->orderBy('nome')->get();

        return view('admin.produtos.index', ['produtos' => $produtos, 'categorias' => Categoria::orderBy('nome')->get()]);
    }

    public function create()
    {
        return view('admin.produtos.form', ['produto' => new Produto, 'categorias' => Categoria::orderBy('nome')->get()]);
    }

    public function store(Request $r)
    {
        $d = $this->dados($r);
        $d['foto'] = $this->salvarFoto($r, 'produtos');
        Produto::create($d);

        return redirect()->route('admin.produtos.index')->with('ok', 'Peça cadastrada.');
    }

    public function edit(Produto $produto)
    {
        return view('admin.produtos.form', ['produto' => $produto, 'categorias' => Categoria::orderBy('nome')->get()]);
    }

    public function update(Request $r, Produto $produto)
    {
        $d = $this->dados($r);
        $d['foto'] = $this->salvarFoto($r, 'produtos', $produto->foto);
        $produto->update($d);

        return redirect()->route('admin.produtos.index')->with('ok', 'Peça atualizada.');
    }

    public function destroy(Produto $produto)
    {
        $this->apagarFoto($produto->foto);
        $produto->delete();

        return redirect()->route('admin.produtos.index')->with('ok', 'Peça excluída.');
    }
}
