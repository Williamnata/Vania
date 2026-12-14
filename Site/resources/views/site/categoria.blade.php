@extends('layouts.site')

@section('titulo', $categoria->nome . ' | Vânia Sonhos em Festas')

@section('conteudo')
<main>
  <div class="banner">
    <div class="wrap">
      <p class="trilha"><a href="{{ route('home') }}">Início</a> / <a href="{{ route('home') }}#categorias">Categorias</a> / {{ $categoria->nome }}</p>
      <h1>{{ $categoria->nome }}</h1>
      <p>{{ $categoria->descricao }} Toque em uma peça para ver os detalhes e pedir o orçamento.</p>
    </div>
  </div>

  <div class="wrap">
    <form class="busca-itens" method="GET" action="{{ route('produtos.buscar') }}" role="search">
      <label for="buscar-item">Pesquisar item em todas as categorias</label>
      <div class="busca-campo"><input id="buscar-item" type="search" name="q" placeholder="Ex.: painel, arco, mesa..." maxlength="100" required><button class="btn" type="submit">Pesquisar</button></div>
    </form>

    <nav class="outras" aria-label="Categorias">
      @foreach($categorias as $c)
        <a href="{{ route('categorias.show', $c->slug) }}" @if($c->id === $categoria->id) aria-current="page" @endif>{{ $c->nome }}</a>
      @endforeach
    </nav>

    @if($produtos->isEmpty())
      <p class="contagem">Em breve teremos novas peças nesta categoria.</p>
    @else
      <p class="contagem">{{ $produtos->count() }} {{ $produtos->count() === 1 ? 'peça' : 'peças' }} nesta categoria</p>
    @endif

    <div class="grade">
      @foreach($produtos as $p)
      <button type="button" class="peca" style="--g:{{ $p->gradiente }}"
        data-nome="{{ $p->nome }}" data-preco="{{ $p->preco_texto }}" data-desc="{{ $p->descricao }}"
        data-foto="{{ $p->foto_url }}" data-g="{{ $p->gradiente }}">
        <div class="foto">@if($p->foto_url)<img src="{{ $p->foto_url }}" alt="{{ $p->nome }}" loading="lazy">@endif</div>
        <div class="info"><h3>{{ $p->nome }}</h3><p class="preco">{{ $p->preco_texto }}</p></div>
      </button>
      @endforeach
    </div>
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
