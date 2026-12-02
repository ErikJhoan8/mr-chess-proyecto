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
            ['email' => 'mrchess@gmail.com'],
            [
                'name'     => 'Docente Administrador',
                'password' => bcrypt('mrchess123'),
                'role'     => 'admin',
            ]
        );
    }
}
