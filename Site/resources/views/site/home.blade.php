@extends('layouts.site')

@section('conteudo')
<main id="inicio">

@if($banners->count())
<div class="hero">
  <div class="wrap">
    <div class="carrossel" role="region" aria-roledescription="carrossel" aria-label="Destaques da Vânia Sonhos em Festas">
      @foreach($banners as $b)
      <article class="slide s{{ ($loop->index % 3) + 1 }} {{ $loop->first ? 'on' : '' }}">
        <div>
          @if($b->subtitulo)<small>{{ $b->subtitulo }}</small>@endif
          <h1>{{ $b->titulo }}</h1>
          @if($b->texto)<p>{{ $b->texto }}</p>@endif
          <div class="btns">
            <a class="btn ouro" href="#contato">Pedir orçamento</a>
            @if($b->botao_texto)<a class="btn linha" href="{{ $b->botao_link ?: '#categorias' }}">{{ $b->botao_texto }}</a>@endif
          </div>
        </div>
        <div class="arco-arte" @unless($b->foto_url) aria-hidden="true" @endunless>
          @if($b->foto_url)<img src="{{ $b->foto_url }}" alt="{{ $b->titulo }}">@else<i></i><i></i><i></i><i></i><i></i><i></i><i></i>@endif
        </div>
      </article>
      @endforeach
      <div class="controles">
        <button class="seta" id="ant" aria-label="Slide anterior">&#8249;</button>
        <div class="dots" id="dots"></div>
        <button class="seta" id="prox" aria-label="Próximo slide">&#8250;</button>
      </div>
    </div>
  </div>
</div>
@endif

<section id="categorias">
  <div class="wrap">
    <div class="titulo">
      <h2>Nossas categorias</h2>
      <p>Escolha uma categoria para ver as peças disponíveis e os valores de aluguel.</p>
    </div>
    @if($categorias->isEmpty())
      <p class="contagem">Em breve teremos categorias e peças disponíveis.</p>
    @else
      <div class="categorias">
        @foreach($categorias as $c)
        <a class="cat" href="{{ route('categorias.show', $c->slug) }}">
          <div class="foto" style="--g:{{ $c->gradiente }}">@if($c->foto_url)<img src="{{ $c->foto_url }}" alt="{{ $c->nome }}" loading="lazy">@endif</div>
          <h3>{{ $c->nome }}</h3><span>{{ $c->descricao }}</span>
        </a>
        @endforeach
      </div>
    @endif
  </div>
</section>

@if($destaques->count())
<section class="destaques" id="destaques">
  <div class="wrap">
    <div class="titulo">
      <h2>Peças em destaque</h2>
      <p>Valores por evento. Consulte a disponibilidade para a sua data.</p>
    </div>
    <div class="itens">
      @foreach($destaques as $p)
      <article class="item">
        <div class="foto" style="--g:{{ $p->gradiente }}">@if($p->foto_url)<img src="{{ $p->foto_url }}" alt="{{ $p->nome }}" loading="lazy">@endif</div>
        <div class="info"><h3>{{ $p->nome }}</h3><p class="preco">{{ $p->preco_texto }}</p>
          <a class="btn linha" href="{{ route('categorias.show', $p->categoria->slug) }}">Ver peça</a></div>
      </article>
      @endforeach
    </div>
  </div>
</section>
@endif

<section id="como-funciona">
  <div class="wrap">
    <div class="titulo"><h2>Como funciona</h2><p>Do primeiro contato até a retirada das peças, em quatro passos.</p></div>
    <div class="passos">
      <div class="passo"><h3>Escolha o tema</h3><p>Conte a data, o tema e o número de convidados.</p></div>
      <div class="passo"><h3>Receba o orçamento</h3><p>Enviamos as opções de peças com os valores.</p></div>
      <div class="passo"><h3>Entrega e montagem</h3><p>Levamos e montamos tudo antes da festa.</p></div>
      <div class="passo"><h3>Retirada</h3><p>Recolhemos as peças depois do evento.</p></div>
    </div>
  </div>
</section>

<section class="sobre" id="sobre">
  <div class="wrap">
    <div class="foto-sobre"><img src="{{ asset('images/monograma-sobre.png') }}" alt="Monograma da Vânia Sonhos em Festas" loading="lazy"></div>
    <div>
      <h2>Vânia sonhos em festas</h2>
      <p>Alugamos arcos, cortinas, painéis, mesas e acessórios para que a sua festa fique do jeito que você imaginou, sem a necessidade de comprar peças que serão usadas uma única vez. Cada pedido é atendido de perto, do tema à montagem.</p>
      <a class="btn" href="#contato">Falar com a Vânia</a>
    </div>
  </div>
</section>

<section class="contato" id="contato">
  <div class="wrap">
    <div class="titulo"><h2>Peça seu orçamento</h2><p>Preencha os dados e entraremos em contato pelo WhatsApp.</p></div>
    @if(session('ok'))
      <div class="aviso">{{ session('ok') }}
        <a href="https://wa.me/message/2TSIL25BQ4XQK1" target="_blank" rel="noopener">Conversar agora no WhatsApp</a></div>
    @endif
    @if($errors->any())
      <div class="aviso erro">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif
    <form method="POST" action="{{ route('orcamentos.store') }}">
      @csrf
      <label>Nome<input name="nome" value="{{ old('nome') }}" required autocomplete="name"></label>
      <label>WhatsApp<input name="telefone" value="{{ old('telefone') }}" required inputmode="tel" placeholder="(00) 90000-0000" autocomplete="tel"></label>
      <label>Data da festa<input name="data_festa" type="date" value="{{ old('data_festa') }}"></label>
      <label>Tipo de festa
        <select name="tipo">
          @foreach(['Aniversário','Festa de 15 anos','Chá de bebê','Chá de panela','Outro'] as $t)
            <option @selected(old('tipo') === $t)>{{ $t }}</option>
          @endforeach
        </select>
      </label>
      <label class="full">Número de convidados<input name="convidados" type="number" min="1" value="{{ old('convidados') }}"></label>
      <label class="full">Tema e peças que você procura<textarea name="mensagem" rows="4">{{ old('mensagem') }}</textarea></label>
      <button class="btn ouro" type="submit">Enviar pedido</button>
    </form>
  </div>
</section>

</main>
@endsection
