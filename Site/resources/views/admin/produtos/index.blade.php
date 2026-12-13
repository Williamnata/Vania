@extends('admin.layout')
@section('titulo', 'Peças e preços')
@section('acoes')<a class="btn" href="{{ route('admin.produtos.create') }}">Nova peça</a>@endsection
@section('conteudo')
<form method="GET" style="margin-bottom:1rem">
  <select name="categoria" onchange="this.form.submit()" style="padding:.5rem;border-radius:6px;border:1px solid #d9c6c2">
    <option value="">Todas as categorias</option>
    @foreach($categorias as $c)<option value="{{ $c->id }}" @selected(request('categoria') == $c->id)>{{ $c->nome }}</option>@endforeach
  </select>
</form>
@if($produtos->isEmpty())
  <div class="vazio">Nenhuma peça encontrada.</div>
@else
<table class="tabela">
  <tr><th></th><th>Peça</th><th>Categoria</th><th>Preço</th><th>Situação</th><th></th></tr>
  @foreach($produtos as $p)
  <tr>
    <td>@if($p->foto_url)<img class="mini" src="{{ $p->foto_url }}" alt="">@else<span class="mini" style="background:{{ $p->gradiente }}"></span>@endif</td>
    <td>{{ $p->nome }} @if($p->destaque)<span class="tag novo">Destaque</span>@endif</td>
    <td>{{ $p->categoria->nome }}</td><td>{{ $p->preco_texto }}</td>
    <td><span class="tag {{ $p->ativo ? 'on' : '' }}">{{ $p->ativo ? 'Visível' : 'Oculta' }}</span></td>
    <td class="acoes">
      <a class="link" href="{{ route('admin.produtos.edit', $p) }}">Editar</a>
      <form method="POST" action="{{ route('admin.produtos.destroy', $p) }}" onsubmit="return confirm('Excluir esta peça?')">@csrf @method('DELETE')<button class="link perigo">Excluir</button></form>
    </td>
  </tr>
  @endforeach
</table>
@endif
@endsection
