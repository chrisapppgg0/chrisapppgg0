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
                'username' => 'ad',
                'role' => 'admin',
                'status' => 1
            ],
            [
                'name' => 'Vendor1',
                'email' => 'vendor1@gmail.com',
                'password' => Hash::make('Aa111111'),
                'username' => 'vd1',
                'role' => 'vendor',
                'status' => 0
            ],
            [
                'name' => 'Vendor2',
                'email' => 'vendor2@gmail.com',
                'password' => Hash::make('Aa111111'),
                'username' => 'vd2',
                'role' => 'vendor',
                'status' => 0
            ],
            [
                'name' => 'User1',
                'email' => 'user1@gmail.com',
                'password' => Hash::make('Aa111111'),
                'username' => 'us1',
                'role' => 'user',
                'status' => 0
            ],
            [
                'name' => 'User2',
                'email' => 'user2@gmail.com',
                'password' => Hash::make('Aa111111'),
                'username' => 'us2',
                'role' => 'user',
                'status' => 0
            ],
        ];

        DB::table('users')->insert($data); // CORREÇÃO: Inserção direta do array completo
    }
}
