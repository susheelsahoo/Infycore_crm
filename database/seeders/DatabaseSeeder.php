<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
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

        $password = config('app.seed_users_password');

        if (! is_string($password) || $password === '') {
            throw new RuntimeException('Set SEED_USERS_PASSWORD before running the user seeder.');
        }

        $passwordIsValid = Validator::make(
            ['password' => $password],
            ['password' => ['required', Password::min(12)->letters()->mixedCase()->numbers()]],
        )->passes();

        if (! $passwordIsValid) {
            throw new RuntimeException('SEED_USERS_PASSWORD must be at least 12 characters and contain uppercase, lowercase and a number.');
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
                    'password' => Hash::make($password),
                ],
            );
        }
    }
}
