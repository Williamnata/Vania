@extends('layouts.site')

@section('titulo', 'Pesquisar itens | Vânia Sonhos em Festas')

@section('conteudo')
<main>
  <div class="banner">
    <div class="wrap">
      <p class="trilha"><a href="{{ route('home') }}">Início</a> / Pesquisar itens</p>
      <h1>Encontre seu item</h1>
      <p>Pesquise entre os produtos de todas as categorias.</p>
    </div>
  </div>

  <div class="wrap">
    <form class="busca-itens" method="GET" action="{{ route('produtos.buscar') }}" role="search">
      <label for="buscar-item">Pesquisar item em todas as categorias</label>
      <div class="busca-campo"><input id="buscar-item" type="search" name="q" value="{{ $termo }}" placeholder="Ex.: painel, arco, mesa..." maxlength="100" required><button class="btn" type="submit">Pesquisar</button></div>
    </form>

    @if($termo === '')
      <p class="contagem">Digite o nome de um item para ver os resultados de todas as categorias.</p>
    @elseif($produtos->isEmpty())
      <p class="contagem">Nenhum item encontrado para “{{ $termo }}”. Tente outra palavra.</p>
    @else
      <p class="contagem">{{ $produtos->count() }} {{ $produtos->count() === 1 ? 'item encontrado' : 'itens encontrados' }} para “{{ $termo }}”</p>
      <div class="grade">
        @foreach($produtos as $p)
        <button type="button" class="peca" style="--g:{{ $p->gradiente }}"
          data-nome="{{ $p->nome }}" data-preco="{{ $p->preco_texto }}" data-desc="{{ $p->descricao }}"
          data-foto="{{ $p->foto_url }}" data-g="{{ $p->gradiente }}">
          <div class="foto">@if($p->foto_url)<img src="{{ $p->foto_url }}" alt="{{ $p->nome }}" loading="lazy">@endif</div>
          <div class="info"><h3>{{ $p->nome }}</h3><p class="preco">{{ $p->preco_texto }}</p><p class="categoria-item">{{ $p->categoria->nome }}</p></div>
        </button>
        @endforeach
      </div>
    @endif
  </div>
</main>

<dialog id="det" aria-labelledby="det-nome">
  <div class="det">
    <div class="foto" id="det-foto"></div>
    <div class="txt">
      <button type="button" class="fechar" id="fechar" aria-label="Fechar">&times;</button>
      <h2 id="det-nome"></h2>
      <p class="preco" id="det-preco"></p>
      <p id="det-desc"></p>
      <a class="btn" id="det-wa" href="#" target="_blank" rel="noopener">Pedir este item</a>
    </div>
  </div>
</dialog>
@endsection
