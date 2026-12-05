<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password disimpan dalam bentuk hash (bcrypt), bukan teks biasa.
        User::updateOrCreate(
            ['email' => 'admin@kai.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin12345'),
            ]
        );
    }
}
