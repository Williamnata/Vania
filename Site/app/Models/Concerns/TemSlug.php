<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait TemSlug
{
    protected static function bootTemSlug(): void
    {
        static::saving(function ($m) {
            if ($m->slug && ! $m->isDirty('nome')) {
                return;
            }
            $base = Str::slug($m->nome);
            $slug = $base;
            $i = 2;
            while (static::where('slug', $slug)->where('id', '!=', $m->id ?? 0)->exists()) {
                $slug = $base . '-' . $i++;
            }
            $m->slug = $slug;
        });
    }
}
