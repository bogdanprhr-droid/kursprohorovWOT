<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@wotfanhub.test'],
            [
                'name' => 'Ангар-Адміністратор',
                'password' => 'password',
                'is_admin' => true,
            ],
        );

        User::updateOrCreate(
            ['email' => 'player@wotfanhub.test'],
            [
                'name' => 'Тестовий Танкіст',
                'password' => 'password',
                'is_admin' => false,
            ],
        );
    }
}
