<?php

namespace App\Providers;

use App\Models\Configuracao;
use App\Models\Orcamento;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        View::composer(['layouts.site', 'site.*'], fn ($v) => $v->with('config', Configuracao::atual()));
        View::composer('admin.layout', fn ($v) => $v->with('novos', Orcamento::where('lido', false)->count()));
    }
}
