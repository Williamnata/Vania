<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>@yield('titulo', 'Painel') | Vânia Sonhos em Festas</title>
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="app">
  <aside>
    <div class="marca">Vânia<small>painel administrativo</small></div>
    <nav>
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">Painel</a>
      <a href="{{ route('admin.banners.index') }}" class="{{ request()->routeIs('admin.banners.*') ? 'on' : '' }}">Banners do carrossel</a>
      <a href="{{ route('admin.categorias.index') }}" class="{{ request()->routeIs('admin.categorias.*') ? 'on' : '' }}">Categorias</a>
      <a href="{{ route('admin.produtos.index') }}" class="{{ request()->routeIs('admin.produtos.*') ? 'on' : '' }}">Peças e preços</a>
      <a href="{{ route('admin.orcamentos.index') }}" class="{{ request()->routeIs('admin.orcamentos.*') ? 'on' : '' }}">Orçamentos @if($novos)<span class="badge">{{ $novos }}</span>@endif</a>
      <a href="{{ route('admin.configuracoes.edit') }}" class="{{ request()->routeIs('admin.configuracoes.*') ? 'on' : '' }}">Configurações</a>
    </nav>
    <div class="rodape">
      <a href="{{ route('home') }}" target="_blank">Ver o site</a>
      <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Sair</button></form>
    </div>
  </aside>
  <main>
    <header><h1>@yield('titulo')</h1> @yield('acoes')</header>
    @if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="erro">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('conteudo')
  </main>
</div>
</body>
</html>
