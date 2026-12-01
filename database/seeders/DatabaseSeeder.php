<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if (! app()->environment('local')) {
            return;
        }

        User::updateOrCreate(
            ['email' => 'admin@soporte.test'],
            [
                'name' => 'Administrador Demo',
                'password' => Hash::make('Admin2026!'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'usuario@soporte.test'],
            [
                'name' => 'Usuario Demo',
                'password' => Hash::make('Usuario2026!'),
                'role' => 'user',
            ]
        );
    }
}
