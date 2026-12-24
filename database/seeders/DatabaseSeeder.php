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

        $this->upsertUser('CRM Admin', 'admin@example.test', 'admin');

        $teams = [
            [
                'manager' => ['name' => 'CRM Manager 1', 'email' => 'manager@example.test'],
                'executives' => [
                    ['name' => 'CRM Executive 1', 'email' => 'executive@example.test'],
                    ['name' => 'CRM Executive 2', 'email' => 'executive2@example.test'],
                    ['name' => 'CRM Executive 3', 'email' => 'executive3@example.test'],
                ],
            ],
            [
                'manager' => ['name' => 'CRM Manager 2', 'email' => 'manager2@example.test'],
                'executives' => [
                    ['name' => 'CRM Executive 4', 'email' => 'executive4@example.test'],
                    ['name' => 'CRM Executive 5', 'email' => 'executive5@example.test'],
                    ['name' => 'CRM Executive 6', 'email' => 'executive6@example.test'],
                ],
            ],
        ];

        foreach ($teams as $team) {
            $manager = $this->upsertUser(
                $team['manager']['name'],
                $team['manager']['email'],
                'manager',
            );

            foreach ($team['executives'] as $executive) {
                $this->upsertUser(
                    $executive['name'],
                    $executive['email'],
                    'executive',
                    $manager->id,
                );
            }
        }
    }

    private function upsertUser(string $name, string $email, string $role, ?int $managerId = null): User
    {
        return User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'role' => $role,
                'manager_id' => $managerId,
                'is_active' => true,
                'password' => Hash::make($email),
            ],
        );
    }
}
