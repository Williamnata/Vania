<?php

namespace App\Models;

use App\Models\Concerns\TemFoto;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use TemFoto;

    protected $fillable = ['subtitulo', 'titulo', 'texto', 'botao_texto', 'botao_link', 'foto', 'ordem', 'ativo'];
    protected $casts = ['ativo' => 'boolean'];

    public function scopeAtivos($q)
    {
        return $q->where('ativo', true)->orderBy('ordem')->orderBy('id');
    }
}
