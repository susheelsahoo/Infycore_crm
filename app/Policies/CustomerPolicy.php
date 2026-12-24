<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $actor): bool
    {
        return in_array($actor->role, ['admin', 'manager', 'executive'], true);
    }

    public function view(User $actor, Customer $customer): bool
    {
        if ($actor->role === 'admin') {
            return true;
        }

        if ($actor->role === 'manager') {
            return $this->managerCanAccess($actor, $customer);
        }

        return $actor->role === 'executive'
            && $customer->status === 'active'
            && $customer->activeAssignments()->where('executive_id', $actor->id)->exists();
    }

    public function create(User $actor): bool
    {
        return in_array($actor->role, ['admin', 'manager', 'executive'], true);
    }

    public function update(User $actor, Customer $customer): bool
    {
        if ($actor->role === 'admin') {
            return true;
        }

        return $actor->role === 'manager' && $this->managerCanAccess($actor, $customer);
    }

    public function archive(User $actor, Customer $customer): bool
    {
        return $actor->role === 'admin';
    }

    private function managerCanAccess(User $actor, Customer $customer): bool
    {
        if ($customer->activeAssignments()
            ->whereHas('executive', fn ($query) => $query->where('manager_id', $actor->id))
            ->exists()) {
            return true;
        }

        if ($customer->activeAssignments()->exists()) {
            return false;
        }

        return (int) $customer->created_by === (int) $actor->id
            || $customer->createdBy()->where('manager_id', $actor->id)->exists();
    }
}
