<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orcamento extends Model
{
    protected $fillable = ['nome', 'telefone', 'data_festa', 'tipo', 'convidados', 'mensagem', 'lido'];
    protected $casts = ['data_festa' => 'date', 'lido' => 'boolean'];

    public function getWhatsappLinkAttribute(): string
    {
        $n = preg_replace('/\D/', '', $this->telefone);
        if (strlen($n) <= 11) {
            $n = '55' . $n;
        }

        return 'https://wa.me/' . $n . '?text=' . rawurlencode('Olá, ' . $this->nome . '! Recebi seu pedido de orçamento no site da Vânia Sonhos em Festas.');
    }
}
