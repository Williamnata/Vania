<?php

namespace App\Models;

use App\Models\Concerns\TemFoto;
use App\Models\Concerns\TemSlug;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use TemFoto, TemSlug;

    protected $fillable = ['categoria_id', 'nome', 'slug', 'descricao', 'preco', 'preco_a_partir', 'foto', 'destaque', 'ativo'];
    protected $casts = ['preco' => 'decimal:2', 'preco_a_partir' => 'boolean', 'destaque' => 'boolean', 'ativo' => 'boolean'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function scopeAtivos($q)
    {
        return $q->where('ativo', true);
    }

    public function getPrecoTextoAttribute(): string
    {
        return ($this->preco_a_partir ? 'A partir de ' : '') . 'R$ ' . number_format($this->preco, 2, ',', '.');
    }
}
