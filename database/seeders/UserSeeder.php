<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Empresa;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // === ADMIN ===
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@my.istec.pt',
            'password' => Hash::make('admin123'),
            'user_type' => 'admin',
        ]);

        // === ALUNO ===
        User::create([
            'name' => 'João Silva',
            'email' => 'joao@my.istec.pt',
            'password' => Hash::make('aluno123'),
            'user_type' => 'aluno',
        ]);

        // === ORIENTADOR ===
        User::create([
            'name' => 'Maria Costa',
            'email' => 'maria@my.istec.pt',
            'password' => Hash::make('orientador123'),
            'user_type' => 'orientador',
        ]);

        // === EMPRESA ===
        $empresaUser = User::create([
            'name' => 'TechVision',
            'email' => 'contacto@techvision.pt',
            'password' => Hash::make('empresa123'),
            'user_type' => 'empresa',
        ]);

        Empresa::create([
            'user_id' => $empresaUser->id,
            'nome' => 'TechVision Solutions',
            'nif' => '509874321',
            'telemovel' => '912345678',
            'email_contacto' => 'contacto@techvision.pt',
            'morada' => 'Rua das Inovações, 45 - Lisboa',
            'website' => 'https://techvision.pt',
            'setor' => 'Tecnologia e Inovação',
            'descricao' => 'Empresa especializada em soluções web e automação.',
            'aceita_estagios' => true,
        ]);
    }
}
