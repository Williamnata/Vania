<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\SalvaFoto;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    use SalvaFoto;

    private function dados(Request $r): array
    {
        $d = $r->validate([
            'subtitulo' => 'nullable|max:60',
            'titulo' => 'required|max:90',
            'texto' => 'nullable|max:250',
            'botao_texto' => 'nullable|max:30',
            'botao_link' => 'nullable|max:200',
            'ordem' => 'nullable|integer|min:0',
            'foto' => 'nullable|image|max:8192',
        ]);
        $d['ativo'] = $r->boolean('ativo');
        $d['ordem'] = $d['ordem'] ?? 0;

        return $d;
    }

    public function index()
    {
        return view('admin.banners.index', ['banners' => Banner::orderBy('ordem')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.banners.form', ['banner' => new Banner]);
    }

    public function store(Request $r)
    {
        $d = $this->dados($r);
        $d['foto'] = $this->salvarFoto($r, 'banners');
        Banner::create($d);

        return redirect()->route('admin.banners.index')->with('ok', 'Banner criado.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(Request $r, Banner $banner)
    {
        $d = $this->dados($r);
        $d['foto'] = $this->salvarFoto($r, 'banners', $banner->foto);
        $banner->update($d);

        return redirect()->route('admin.banners.index')->with('ok', 'Banner atualizado.');
    }

    public function destroy(Banner $banner)
    {
        $this->apagarFoto($banner->foto);
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('ok', 'Banner excluído.');
    }
}
