<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Cria um usuário para acessar o painel administrativo';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nome do administrador'));
        $email = trim((string) $this->ask('E-mail'));

        if ($name === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Informe um nome e um e-mail válido.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Já existe um usuário com esse e-mail.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Senha (mínimo de 8 caracteres)');

        if (strlen($password) < 8) {
            $this->error('A senha precisa ter pelo menos 8 caracteres.');

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
        ]);

        $this->info('Acesso administrativo criado.');

        return self::SUCCESS;
    }
}