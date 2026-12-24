<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('Demo users can only be seeded outside production.');
        }

        foreach ([
            ['name' => 'CRM Admin', 'email' => 'admin@example.test', 'role' => 'admin'],
            ['name' => 'CRM Manager', 'email' => 'manager@example.test', 'role' => 'manager'],
            ['name' => 'CRM Executive', 'email' => 'executive@example.test', 'role' => 'executive'],
        ] as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'role' => $userData['role'],
                    'is_active' => true,
                    'password' => Hash::make($userData['email']),
                ],
            );
        }
    }
}
