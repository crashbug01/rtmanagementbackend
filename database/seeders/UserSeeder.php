<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat akun Admin Default
        User::create([
            'name' => 'Administrator RT/RW',
            'email' => 'admin@rtmanagement.com', // Email untuk login
            'password' => Hash::make('password123'), // Password untuk login
            'email_verified_at' => now(),
        ]);
    }
}
