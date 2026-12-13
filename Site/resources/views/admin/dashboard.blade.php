@extends('admin.layout')
@section('titulo', 'Painel')
@section('conteudo')
<div class="cards">
  @foreach($totais as $nome => $total)<div class="card"><b>{{ $total }}</b>{{ $nome }}</div>@endforeach
</div>
<h2 style="font:600 1.3rem Georgia,serif;margin-bottom:.8rem">Últimos pedidos de orçamento</h2>
@if($recentes->isEmpty())
  <div class="vazio">Nenhum pedido de orçamento recebido ainda.</div>
@else
<table class="tabela">
  <tr><th>Recebido em</th><th>Nome</th><th>Tipo de festa</th><th></th></tr>
  @foreach($recentes as $o)
  <tr><td>{{ $o->created_at->format('d/m/Y H:i') }}</td><td>{{ $o->nome }}</td><td>{{ $o->tipo }}</td>
      <td><a class="link" href="{{ route('admin.orcamentos.show', $o) }}">Abrir</a></td></tr>
  @endforeach
</table>
@endif
@endsection
