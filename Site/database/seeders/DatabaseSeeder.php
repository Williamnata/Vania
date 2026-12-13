<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Categoria;
use App\Models\Configuracao;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador: defina ADMIN_EMAIL e ADMIN_SENHA no .env antes de rodar
        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@vaniafestas.com')],
            ['name' => 'Vânia', 'password' => Hash::make(env('ADMIN_SENHA', 'trocar-esta-senha'))]
        );

        Configuracao::atual();

        if (Categoria::count()) {
            return; // conteúdo inicial só na primeira vez
        }

        $cats = [
            ['Arcos de balões', 'Orgânicos, clássicos e temáticos'],
            ['Cortinas', 'Voal, cetim e franzidas'],
            ['Painéis e fundos', 'Redondos, retos e com flores'],
            ['Mesas e toalhas', 'Mesa do bolo e mesa posta'],
            ['Acessórios', 'Bandejas, cachepôs e castiçais'],
            ['Flores e arranjos', 'Naturais e permanentes'],
            ['Festa de 15 anos', 'Decoração para debutantes'],
            ['Chá de bebê e panela', 'Delicadeza para cada ocasião'],
        ];
        foreach ($cats as $i => [$nome, $desc]) {
            $c[$nome] = Categoria::create(['nome' => $nome, 'descricao' => $desc, 'ordem' => $i]);
        }

        // [categoria, nome, preço, destaque, descrição] (exemplos: edite no painel)
        $produtos = [
            ['Arcos de balões', 'Arco de balões orgânico', 250, true, 'Balões em tons de rosa, branco e dourado. Cores e tamanho sob consulta.'],
            ['Arcos de balões', 'Arco orgânico champagne', 280, false, 'Champagne, branco e nude para festas elegantes. Cores e tamanho sob consulta.'],
            ['Arcos de balões', 'Arco clássico simétrico', 220, false, 'Montagem em curva regular, ideal para entradas e mesa do bolo.'],
            ['Cortinas', 'Cortina de voal branca', 120, true, 'Cortina leve para fundo de mesa e ambientes. Tamanho sob consulta.'],
            ['Painéis e fundos', 'Painel redondo com flores', 180, true, 'Painel redondo decorado com flores. Cores sob consulta.'],
            ['Mesas e toalhas', 'Kit mesa do bolo', 150, true, 'Mesa, toalha e suportes para o bolo e os doces.'],
            ['Acessórios', 'Bandeja espelhada', 30, false, 'Bandeja para doces e docinhos.'],
            ['Flores e arranjos', 'Arranjo de flores permanentes', 90, false, 'Arranjo para mesa principal. Cores sob consulta.'],
        ];
        foreach ($produtos as [$cat, $nome, $preco, $dest, $desc]) {
            Produto::create(['categoria_id' => $c[$cat]->id, 'nome' => $nome, 'preco' => $preco, 'destaque' => $dest, 'descricao' => $desc]);
        }

        $banners = [
            ['Arcos de balões', 'Uma entrada de festa que ninguém esquece', 'Arcos orgânicos, clássicos ou no tema que você escolher, montados no local pela nossa equipe.', 'Ver categorias', '#categorias'],
            ['Cortinas e painéis', 'O fundo perfeito para a mesa do bolo', 'Voal, cetim, painéis redondos e estruturas que dão elegância às fotos e ao ambiente.', 'Ver categorias', '#categorias'],
            ['Mesas e acessórios', 'Cada detalhe combinando com o seu tema', 'Flores, bandejas, castiçais e peças delicadas para aniversários, debutantes e chás.', 'Ver destaques', '#destaques'],
        ];
        foreach ($banners as $i => [$sub, $tit, $txt, $bt, $bl]) {
            Banner::create(['subtitulo' => $sub, 'titulo' => $tit, 'texto' => $txt, 'botao_texto' => $bt, 'botao_link' => $bl, 'ordem' => $i]);
        }
    }
}
