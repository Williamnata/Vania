<?php

namespace App\Models\Concerns;

trait TemFoto
{
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

    // Cor de fundo usada enquanto não há foto cadastrada
    public function getGradienteAttribute(): string
    {
        $g = ['#f6d9df,#d98ea3', '#fff8ee,#e4cfa9', '#e4c3d8,#a8528f', '#f4e4e6,#c9798f',
              '#f3e3c6,#b8935a', '#f9dbe5,#d17c9b', '#e9d5f0,#9a5a9a', '#fde8d8,#e8a999'];

        return 'linear-gradient(160deg,' . $g[($this->id ?? 0) % count($g)] . ')';
    }
}
