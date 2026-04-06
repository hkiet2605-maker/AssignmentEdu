<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Giảng Viên Test',
            'email' => 'teacher@gmail.com',
            'password' => Hash::make('123123'),
            'role' => 'teacher',
        ]);

        User::create([
            'name' => 'Học Viên Test',
            'email' => 'student@gmail.com',
            'password' => Hash::make('123123'),
            'role' => 'student',
        ]);

        User::create([
            'name' => 'Quản Trị Viên',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123123'),
            'role' => 'admin', 
        ]);
    }
}