@extends('admin.layout')
@section('titulo', 'Pedido de ' . $orcamento->nome)
@section('acoes')<a class="btn sec" href="{{ route('admin.orcamentos.index') }}">Voltar</a>@endsection
@section('conteudo')
<dl class="detalhe">
  <div><dt>Recebido em</dt><dd>{{ $orcamento->created_at->format('d/m/Y H:i') }}</dd></div>
  <div><dt>Nome</dt><dd>{{ $orcamento->nome }}</dd></div>
  <div><dt>WhatsApp</dt><dd>{{ $orcamento->telefone }}</dd></div>
  <div><dt>Tipo de festa</dt><dd>{{ $orcamento->tipo ?: 'Não informado' }}</dd></div>
  <div><dt>Data da festa</dt><dd>{{ $orcamento->data_festa ? $orcamento->data_festa->format('d/m/Y') : 'Não informada' }}</dd></div>
  <div><dt>Convidados</dt><dd>{{ $orcamento->convidados ?: 'Não informado' }}</dd></div>
  <div><dt>Tema e peças</dt><dd>{!! nl2br(e($orcamento->mensagem ?: 'Não informado')) !!}</dd></div>
  <div class="acoes">
    <a class="btn" href="{{ $orcamento->whatsapp_link }}" target="_blank" rel="noopener">Responder no WhatsApp</a>
    <form method="POST" action="{{ route('admin.orcamentos.destroy', $orcamento) }}" onsubmit="return confirm('Excluir este pedido?')">@csrf @method('DELETE')<button class="link perigo">Excluir</button></form>
  </div>
</dl>
@endsection
