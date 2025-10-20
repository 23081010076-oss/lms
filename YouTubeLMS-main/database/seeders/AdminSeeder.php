<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@youtubelms.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
            'status' => '1',
            'email_verified_at' => now(),
        ]);

        \App\Models\User::create([
            'name' => 'Instructor',
            'email' => 'instructor@youtubelms.com',
            'password' => bcrypt('instructor123'),
            'role' => 'instructor',
            'status' => '1',
            'email_verified_at' => now(),
        ]);

        \App\Models\User::create([
            'name' => 'User',
            'email' => 'user@youtubelms.com',
            'password' => bcrypt('user123'),
            'role' => 'user',
            'status' => '1',
            'email_verified_at' => now(),
        ]);
    }
}
