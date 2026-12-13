<?php

namespace App\Models;

use App\Models\Concerns\TemFoto;
use App\Models\Concerns\TemSlug;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use TemFoto, TemSlug;

    protected $fillable = ['nome', 'slug', 'descricao', 'foto', 'ordem', 'ativo'];
    protected $casts = ['ativo' => 'boolean'];

    public function produtos()
    {
        return $this->hasMany(Produto::class);
    }

    public function scopeAtivas($q)
    {
        return $q->where('ativo', true)->orderBy('ordem')->orderBy('nome');
    }
}
