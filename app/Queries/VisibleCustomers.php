<?php

namespace App\Queries;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class VisibleCustomers
{
    public function forUser(User $user): Builder
    {
        $query = Customer::query();

        if ($user->role === 'admin') {
            return $query;
        }

        if ($user->role === 'manager') {
            return $query->where(function (Builder $managerQuery) use ($user): void {
                $managerQuery->whereHas('activeAssignments.executive', fn (Builder $executives) => $executives->where('manager_id', $user->id))
                    ->orWhere(function (Builder $pendingQuery) use ($user): void {
                        $pendingQuery->whereDoesntHave('activeAssignments')
                            ->where(function (Builder $creatorQuery) use ($user): void {
                                $creatorQuery->where('created_by', $user->id)
                                    ->orWhereHas('createdBy', fn (Builder $executives) => $executives->where('manager_id', $user->id));
                            });
                    });
            });
        }

        if ($user->role === 'executive') {
            return $query->where('status', 'active')
                ->whereHas('activeAssignments', fn (Builder $assignments) => $assignments->where('executive_id', $user->id));
        }

        return $query->whereRaw('1 = 0');
    }
}
