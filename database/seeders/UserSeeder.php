<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::find(1);
        if (!$admin) {
            User::firstOrCreate(
                ['email' => 'admin@admin.com'],
                [
                    'id' => 1,
                    'FIO' => 'Администратор Системы',
                    'password' => Hash::make('password'),
                    'role' => 'admin',
                    'phone' => '79990000000',
                ]
            );
        }
    }
}
