<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('titulo', 'Vânia Sonhos em Festas | Aluguel de arcos, cortinas e acessórios')</title>
<meta name="description" content="Aluguel de arcos de balões, cortinas, painéis, mesas e acessórios para festas.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body data-wa="{{ $config->whatsapp }}">

@if($config->texto_topo)<div class="topo">{{ $config->texto_topo }}</div>@endif
<header>
  <div class="wrap">
    <a href="{{ route('home') }}" class="logo" aria-label="Vânia Sonhos em Festas, início">
      <span class="mono" aria-hidden="true">V</span>
      <span>Vânia<small>sonhos em festas</small></span>
    </a>
    <nav aria-label="Principal">
      <a href="{{ route('home') }}#categorias">Categorias</a>
      <a href="{{ route('home') }}#destaques">Destaques</a>
      <a href="{{ route('home') }}#como-funciona">Como funciona</a>
      <a href="{{ route('home') }}#sobre">Sobre</a>
    </nav>
    <a href="{{ route('home') }}#contato" class="btn">Pedir orçamento</a>
  </div>
</header>

@yield('conteudo')

<footer>
  <div class="wrap">
    <div class="cols">
      <div><h3>Vânia sonhos em festas</h3><p>Aluguel de arcos, cortinas, painéis, mesas e acessórios para festas.</p></div>
      <div><h3>Navegue</h3><ul>
        <li><a href="{{ route('home') }}#categorias">Categorias</a></li>
        <li><a href="{{ route('home') }}#destaques">Destaques</a></li>
        <li><a href="{{ route('home') }}#como-funciona">Como funciona</a></li>
        <li><a href="{{ route('home') }}#contato">Orçamento</a></li></ul></div>
      <div><h3>Contato</h3><ul>
        <li><a href="https://wa.me/message/2TSIL25BQ4XQK1" target="_blank" rel="noopener">WhatsApp</a></li>
        @if($config->instagram)<li><a href="{{ $config->instagram }}" target="_blank" rel="noopener">Instagram</a></li>@endif
        @if($config->email)<li><a href="mailto:{{ $config->email }}">{{ $config->email }}</a></li>@endif</ul></div>
    </div>
    <div class="fim">&copy; <span id="ano">{{ date('Y') }}</span> Vânia Sonhos em Festas. Todos os direitos reservados.</div>
  </div>
</footer>

<a class="wa" href="https://wa.me/message/2TSIL25BQ4XQK1" target="_blank" rel="noopener">WhatsApp</a>
<script src="{{ asset('js/site.js') }}?v=20261213"></script>
</body>
</html>
