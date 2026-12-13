@extends('admin.layout')
@section('titulo', 'Pedidos de orçamento')
@section('conteudo')
@if($orcamentos->isEmpty())
  <div class="vazio">Nenhum pedido de orçamento recebido ainda.</div>
@else
<table class="tabela">
  <tr><th>Recebido em</th><th>Nome</th><th>WhatsApp</th><th>Festa</th><th></th><th></th></tr>
  @foreach($orcamentos as $o)
  <tr>
    <td>{{ $o->created_at->format('d/m/Y H:i') }}</td><td>{{ $o->nome }}</td><td>{{ $o->telefone }}</td>
    <td>{{ $o->tipo }} @if($o->data_festa)em {{ $o->data_festa->format('d/m/Y') }}@endif</td>
    <td><span class="tag {{ $o->lido ? '' : 'novo' }}">{{ $o->lido ? 'Lido' : 'Novo' }}</span></td>
    <td><a class="link" href="{{ route('admin.orcamentos.show', $o) }}">Abrir</a></td>
  </tr>
  @endforeach
</table>
@endif
@endsection
