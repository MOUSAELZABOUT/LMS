<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'name' => 'User ' . $i,
                'email' => 'user' . $i . '@test.com',
                'password' => Hash::make('12345678'),
                'usertype' => $i === 1 ? 'admin' : 'user'
            ]);
        }
    }
}
