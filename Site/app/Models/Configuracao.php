<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracao extends Model
{
    protected $table = 'configuracoes';
    protected $fillable = ['whatsapp', 'email', 'instagram', 'texto_topo'];

    // Sempre existe uma única linha de configurações
    public static function atual(): self
    {
        return static::first() ?? static::create([
            'whatsapp' => '5500000000000',
            'email' => 'contato@exemplo.com.br',
            'instagram' => '',
            'texto_topo' => 'Orçamento sem compromisso, com entrega, montagem e retirada',
        ]);
    }
}
