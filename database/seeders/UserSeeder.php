<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User; // 🔥 WAJIB
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            User::create([
        'name' => 'Admin TPID',
        'email' => 'db727155@gmail.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin'
    ]);

    User::create([
        'name' => 'Petugas Disperindag',
        'email' => 'vinprasetyo04@gmail.com',
        'password' => Hash::make('user123'),
        'role' => 'user'
    ]);
    }
}
