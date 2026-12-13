@extends('admin.layout')
@section('titulo', 'Categorias')
@section('acoes')<a class="btn" href="{{ route('admin.categorias.create') }}">Nova categoria</a>@endsection
@section('conteudo')
@if($categorias->isEmpty())
  <div class="vazio">Nenhuma categoria cadastrada.</div>
@else
<table class="tabela">
  <tr><th></th><th>Nome</th><th>Peças</th><th>Ordem</th><th>Situação</th><th></th></tr>
  @foreach($categorias as $c)
  <tr>
    <td>@if($c->foto_url)<img class="mini" src="{{ $c->foto_url }}" alt="">@else<span class="mini" style="background:{{ $c->gradiente }}"></span>@endif</td>
    <td>{{ $c->nome }}</td><td>{{ $c->produtos_count }}</td><td>{{ $c->ordem }}</td>
    <td><span class="tag {{ $c->ativo ? 'on' : '' }}">{{ $c->ativo ? 'Visível' : 'Oculta' }}</span></td>
    <td class="acoes">
      <a class="link" href="{{ route('admin.categorias.edit', $c) }}">Editar</a>
      <form method="POST" action="{{ route('admin.categorias.destroy', $c) }}" onsubmit="return confirm('Excluir esta categoria e todas as suas peças?')">@csrf @method('DELETE')<button class="link perigo">Excluir</button></form>
    </td>
  </tr>
  @endforeach
</table>
@endif
@endsection
