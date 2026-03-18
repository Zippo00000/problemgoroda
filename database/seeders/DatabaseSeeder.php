<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['login' => 'admin'],
            [
                'fio' => 'Администратор Системы Портала',
                'email' => 'admin@example.com',
                'password' => Hash::make('adminWSR'),
                'is_admin' => true,
            ]
        );

        foreach ([
            'Ремонт дорог',
            'Ремонт детских площадок',
            'Ремонт зданий и сооружений',
            'Уборка мусора',
        ] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
