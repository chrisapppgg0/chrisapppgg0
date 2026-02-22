<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // CORREÇÃO: Estrutura de array plano para garantir a inserção de todos os 5 registros
        $data = [
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('Aa111111'),
                'role' => 'admin',
                'status' => true
            ],
            [
                'name' => 'Vendor1',
                'email' => 'vendor1@gmail.com',
                'password' => Hash::make('Aa111111'),
                'role' => 'vendor',
                'status' => true
            ],
            [
                'name' => 'Vendor2',
                'email' => 'vendor2@gmail.com',
                'password' => Hash::make('Aa111111'),
                'role' => 'vendor',
                'status' => true
            ],
            [
                'name' => 'User1',
                'email' => 'user1@gmail.com',
                'password' => Hash::make('Aa111111'),
                'role' => 'user',
                'status' => true
            ],
            [
                'name' => 'User2',
                'email' => 'user2@gmail.com',
                'password' => Hash::make('Aa111111'),
                'role' => 'user',
                'status' => true
            ],
        ];

        DB::table('users')->insert($data); // CORREÇÃO: Inserção direta do array completo
    }
}
