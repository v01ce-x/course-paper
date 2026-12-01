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
                    'phone' => '+7 (999) 000-00-00',
                ]
            );
        }

        $readers = [
            ['email' => 'elena.smirnova@example.com', 'FIO' => 'Елена Смирнова', 'phone' => '+7 (999) 111-22-33'],
            ['email' => 'mikhail.vasiliev@example.com', 'FIO' => 'Михаил Васильев', 'phone' => '+7 (999) 222-33-44'],
            ['email' => 'anna.kuznetsova@example.com', 'FIO' => 'Анна Кузнецова', 'phone' => '+7 (999) 333-44-55'],
            ['email' => 'dmitry.sokolov@example.com', 'FIO' => 'Дмитрий Соколов', 'phone' => '+7 (999) 444-55-66'],
            ['email' => 'olga.morozova@example.com', 'FIO' => 'Ольга Морозова', 'phone' => '+7 (999) 555-66-77'],
            ['email' => 'ivan.petrov@example.com', 'FIO' => 'Иван Петров', 'phone' => '+7 (999) 666-77-88'],
        ];

        foreach ($readers as $reader) {
            User::firstOrCreate(
                ['email' => $reader['email']],
                [
                    'FIO' => $reader['FIO'],
                    'password' => Hash::make('password'),
                    'role' => 'user',
                    'phone' => $reader['phone'],
                ]
            );
        }
    }
}
