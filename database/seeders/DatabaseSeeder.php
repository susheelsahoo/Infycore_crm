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

        $this->upsertUser('Infycore Admin', 'admin@crminfycore.in', 'admin');

        $teams = [
            [
                'manager' => ['name' => 'Infycore Manager 1', 'email' => 'manager@crminfycore.in'],
                'executives' => [
                    ['name' => 'Infycore Executive 1', 'email' => 'executive@crminfycore.in'],
                    ['name' => 'Infycore Executive 2', 'email' => 'executive2@crminfycore.in'],
                    ['name' => 'Infycore Executive 3', 'email' => 'executive3@crminfycore.in'],
                ],
            ],
            [
                'manager' => ['name' => 'Infycore Manager 2', 'email' => 'manager2@crminfycore.in'],
                'executives' => [
                    ['name' => 'Infycore Executive 4', 'email' => 'executive4@crminfycore.in'],
                    ['name' => 'Infycore Executive 5', 'email' => 'executive5@crminfycore.in'],
                    ['name' => 'Infycore Executive 6', 'email' => 'executive6@crminfycore.in'],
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
