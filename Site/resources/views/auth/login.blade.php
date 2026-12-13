<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Entrar | Vânia Sonhos em Festas</title>
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="entrar">
  <form class="form" method="POST" action="{{ route('login.entrar') }}">
    @csrf
    <h1>Vânia sonhos em festas</h1>
    <p style="text-align:center;color:#6e5566">Acesso ao painel administrativo</p>
    @if($errors->any())<div class="erro">{{ $errors->first() }}</div>@endif
    <label>E-mail<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
    <label>Senha<input type="password" name="password" required autocomplete="current-password"></label>
    <label class="check"><input type="checkbox" name="lembrar" value="1"> Manter conectado</label>
    <button class="btn" type="submit">Entrar</button>
  </form>
</div>
</body>
</html>
