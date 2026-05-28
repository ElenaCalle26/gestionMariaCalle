<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::truncate();

        User::create([
            'name' => 'Maria Calle',
            'username' => 'maria',
            'email' => 'maria@test.com',
            'password' => Hash::make('Maria123*'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Omar QM',
            'username' => 'omarqm',
            'email' => 'omar@test.com',
            'password' => Hash::make('Omar411*'),
            'role' => 'user'
        ]);

        User::create([
            'name' => 'Carlos Mendoza',
            'username' => 'carlosm',
            'email' => 'carlos@test.com',
            'password' => Hash::make('Carlos123*'),
            'role' => 'user'
        ]);
    }
}