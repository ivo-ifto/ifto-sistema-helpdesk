<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Str::random(12);
        
        User::create([
            'name' => 'admin',
            'email' => 'admin@email.com',
            'matricula' => 'admin',
            'senha' => Hash::make($password),
            'admin' => 1,
            'chefe' => 1,
            'copad' => 1,
        ]);

        $this->command->info("Usuário admin criado com sucesso!");
        $this->command->info("E-mail: admin@email.com");
        $this->command->info("Senha: $password");
    }
}
