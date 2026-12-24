<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UserManagementService
{
    /** @param array{name: string, email: string, role: string, manager_id?: int|null, reason: string} $attributes */
    public function create(User $actor, array $attributes): User
    {
        return DB::transaction(function () use ($actor, $attributes): User {
            $user = User::create([
                'name' => $attributes['name'],
                'email' => strtolower($attributes['email']),
                'role' => $attributes['role'],
                'is_active' => true,
                'manager_id' => $attributes['manager_id'] ?? null,
                'password' => Str::password(64),
            ]);

            $this->recordAudit($actor, $user, 'user.created', $attributes['reason'], null, $this->snapshot($user));

            return $user;
        });
    }

    /** @param array{name: string, email: string, role: string, manager_id?: int|null, is_active: bool, reason: string} $attributes */
    public function update(User $actor, User $user, array $attributes): User
    {
        return DB::transaction(function () use ($actor, $user, $attributes): User {
            $user = User::query()->lockForUpdate()->findOrFail($user->id);
            $before = $this->snapshot($user);

            if ($actor->is($user) && ($attributes['role'] !== 'admin' || ! $attributes['is_active'])) {
                throw ValidationException::withMessages([
                    'role' => 'You cannot remove your own admin access or deactivate your own account.',
                ]);
            }

            $stopsManagingTeam = $user->role === 'manager'
                && $user->is_active
                && ($attributes['role'] !== 'manager' || ! $attributes['is_active']);

            if ($stopsManagingTeam && $user->directReports()->where('role', 'executive')->where('is_active', true)->exists()) {
                throw ValidationException::withMessages([
                    'role' => 'Reassign this manager’s active executives before changing their role or status.',
                ]);
            }

            $removesActiveAdmin = $user->role === 'admin'
                && $user->is_active
                && ($attributes['role'] !== 'admin' || ! $attributes['is_active']);

            if ($removesActiveAdmin) {
                $activeAdminIds = User::query()
                    ->where('role', 'admin')
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->pluck('id');

                if ($activeAdminIds->count() <= 1) {
                    throw ValidationException::withMessages([
                        'role' => 'At least one active admin account must remain.',
                    ]);
                }
            }

            $user->fill([
                'name' => $attributes['name'],
                'email' => strtolower($attributes['email']),
                'role' => $attributes['role'],
                'is_active' => $attributes['is_active'],
                'manager_id' => $attributes['manager_id'] ?? null,
            ])->save();

            $this->recordAudit($actor, $user, 'user.updated', $attributes['reason'], $before, $this->snapshot($user));

            return $user;
        });
    }

    public function recordPasswordSetupLinkRequest(User $actor, User $user): void
    {
        $this->recordAudit(
            $actor,
            $user,
            'user.password_setup_link_requested',
            'Admin requested a password setup link.',
            null,
            $this->snapshot($user),
        );
    }

    /** @return array{name: string, email: string, role: string, manager_id: int|null, is_active: bool} */
    private function snapshot(User $user): array
    {
        return [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'manager_id' => $user->manager_id,
            'is_active' => $user->is_active,
        ];
    }

    /** @param array{name: string, email: string, role: string, is_active: bool}|null $before
     * @param  array{name: string, email: string, role: string, is_active: bool}  $after
     */
    private function recordAudit(User $actor, User $user, string $action, string $reason, ?array $before, array $after): void
    {
        AuditLog::create([
            'actor_id' => $actor->id,
            'action' => $action,
            'entity_type' => User::class,
            'entity_id' => $user->id,
            'reason' => $reason,
            'before_data' => $before,
            'after_data' => $after,
        ]);
    }
}
