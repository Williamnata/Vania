@extends('admin.layout')
@section('titulo', 'Banners do carrossel')
@section('acoes')<a class="btn" href="{{ route('admin.banners.create') }}">Novo banner</a>@endsection
@section('conteudo')
@if($banners->isEmpty())
  <div class="vazio">Nenhum banner cadastrado. O carrossel só aparece no site com pelo menos um banner visível.</div>
@else
<table class="tabela">
  <tr><th></th><th>Título</th><th>Ordem</th><th>Situação</th><th></th></tr>
  @foreach($banners as $b)
  <tr>
    <td>@if($b->foto_url)<img class="mini" src="{{ $b->foto_url }}" alt="">@else<span class="mini" style="background:{{ $b->gradiente }}"></span>@endif</td>
    <td>{{ $b->titulo }}</td><td>{{ $b->ordem }}</td>
    <td><span class="tag {{ $b->ativo ? 'on' : '' }}">{{ $b->ativo ? 'Visível' : 'Oculto' }}</span></td>
    <td class="acoes">
      <a class="link" href="{{ route('admin.banners.edit', $b) }}">Editar</a>
      <form method="POST" action="{{ route('admin.banners.destroy', $b) }}" onsubmit="return confirm('Excluir este banner?')">@csrf @method('DELETE')<button class="link perigo">Excluir</button></form>
    </td>
  </tr>
  @endforeach
</table>
@endif
@endsection
