<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'remember_token' => Str::random(60),
        ]);

        User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Treasurer User',
            'email' => 'treasurer@example.com',
            'password' => Hash::make('password'),
            'role' => 'treasurer',
            'remember_token' => Str::random(60),
        ]);

        User::create([
            'id' => (string) Str::uuid(),
            'name' => 'Member User',
            'email' => 'member@example.com',
            'password' => Hash::make('password'),
            'role' => 'member',
            'remember_token' => Str::random(60),
        ]);
    }
}
