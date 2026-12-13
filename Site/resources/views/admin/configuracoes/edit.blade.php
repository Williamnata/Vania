@extends('admin.layout')
@section('titulo', 'Configurações do site')
@section('conteudo')
<form class="form" method="POST" action="{{ route('admin.configuracoes.update') }}">
  @csrf @method('PUT')
  <label>WhatsApp<small>Somente números, com 55 + DDD. Ex.: 5571999999999</small><input name="whatsapp" value="{{ old('whatsapp', $cfg->whatsapp) }}" required maxlength="20"></label>
  <label>E-mail<input type="email" name="email" value="{{ old('email', $cfg->email) }}" maxlength="120"></label>
  <label class="full">Link do Instagram<small>Ex.: https://instagram.com/seu_perfil</small><input name="instagram" value="{{ old('instagram', $cfg->instagram) }}" maxlength="200"></label>
  <label class="full">Frase da barra do topo<small>Deixe em branco para esconder a barra.</small><input name="texto_topo" value="{{ old('texto_topo', $cfg->texto_topo) }}" maxlength="120"></label>
  <div class="full botoes"><button class="btn" type="submit">Salvar</button></div>
</form>
@endsection
