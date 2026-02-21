<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // data
        $data = [
            'admin' => [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('Aa111111'),
                'username' => 'ad',
                'role' => 'admin',
                'status' => 1],


            'vendor' =>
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


            'user' =>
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

        // seed the db
        foreach ($data as $role => $userData)
            DB::table('users')->insert($userData);
    }
}
