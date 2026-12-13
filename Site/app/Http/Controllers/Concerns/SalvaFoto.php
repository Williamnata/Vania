<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait SalvaFoto
{
    // Grava a foto enviada (se houver) e apaga a anterior. Retorna o caminho a salvar no banco.
    protected function salvarFoto(Request $r, string $pasta, ?string $atual = null): ?string
    {
        if ($r->hasFile('foto')) {
            if ($atual) {
                Storage::disk('public')->delete($atual);
            }

            return $r->file('foto')->store($pasta, 'public');
        }

        return $atual;
    }

    protected function apagarFoto(?string $caminho): void
    {
        if ($caminho) {
            Storage::disk('public')->delete($caminho);
        }
    }
}
