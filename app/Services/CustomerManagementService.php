<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\CustomerAssignment;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CustomerManagementService
{
    /** @param array<string, mixed> $attributes */
    public function addAddress(Customer $customer, array $attributes): CustomerAddress
    {
        return DB::transaction(function () use ($customer, $attributes): CustomerAddress {
            $customer = Customer::query()->lockForUpdate()->findOrFail($customer->id);
            $isDefault = (bool) ($attributes['is_default'] ?? false)
                || ! $customer->addresses()->where('is_default', true)->exists();

            if ($isDefault) {
                $customer->addresses()->update(['is_default' => false]);
            }

            return $customer->addresses()->create([
                'type' => $attributes['type'],
                'line1' => $attributes['line1'],
                'line2' => $attributes['line2'] ?: null,
                'city' => $attributes['city'],
                'state' => $attributes['state'] ?: null,
                'postal_code' => $attributes['postal_code'] ?: null,
                'country' => $attributes['country'],
                'is_default' => $isDefault,
            ]);
        });
    }

    /** @param array<string, mixed> $attributes */
    public function create(User $actor, array $attributes): Customer
    {
        return DB::transaction(function () use ($actor, $attributes): Customer {
            $customer = Customer::create([
                'name' => $attributes['name'],
                'email' => $attributes['email'] ?: null,
                'phone' => $attributes['phone'] ?: null,
                'country' => $attributes['country'] ?: null,
                'status' => 'active',
                'created_by' => $actor->id,
            ]);

            $this->syncAddresses($customer, $attributes['addresses'] ?? []);
            $this->syncPaymentMethods($customer, $attributes['payment_methods'] ?? []);

            $this->syncAssignments(
                $customer,
                $actor,
                $actor->role === 'executive'
                    ? [$actor->id]
                    : ($attributes['assigned_user_ids'] ?? []),
                $attributes['reason'],
            );

            $this->recordCustomerAudit($actor, $customer, 'customer.created', $attributes['reason'], null);

            return $customer;
        });
    }

    /** @param array<string, mixed> $attributes */
    public function update(User $actor, Customer $customer, array $attributes): Customer
    {
        return DB::transaction(function () use ($actor, $customer, $attributes): Customer {
            $customer = Customer::query()->lockForUpdate()->findOrFail($customer->id);
            $before = $this->snapshot($customer);

            $customer->fill([
                'name' => $attributes['name'],
                'email' => $attributes['email'] ?: null,
                'phone' => $attributes['phone'] ?: null,
                'country' => $attributes['country'] ?: null,
            ])->save();

            $this->syncAddresses($customer, $attributes['addresses'] ?? []);
            $this->syncPaymentMethods($customer, $attributes['payment_methods'] ?? []);
            $this->syncAssignments(
                $customer,
                $actor,
                $attributes['assigned_user_ids'] ?? [],
                $attributes['reason'],
            );

            $this->recordCustomerAudit($actor, $customer, 'customer.updated', $attributes['reason'], $before);

            return $customer;
        });
    }

    public function archive(User $actor, Customer $customer, string $reason): Customer
    {
        return $this->changeStatus($actor, $customer, 'archived', 'customer.archived', $reason);
    }

    public function restore(User $actor, Customer $customer, string $reason): Customer
    {
        return $this->changeStatus($actor, $customer, 'active', 'customer.restored', $reason);
    }

    /** @return Collection<int, User> */
    public function availableExecutives(User $actor): Collection
    {
        $query = User::query()->where('role', 'executive')->where('is_active', true)->orderBy('name');

        if ($actor->role === 'manager') {
            $query->where('manager_id', $actor->id);
        }

        return $query->get(['id', 'name', 'email']);
    }

    private function changeStatus(User $actor, Customer $customer, string $status, string $action, string $reason): Customer
    {
        return DB::transaction(function () use ($actor, $customer, $status, $action, $reason): Customer {
            $customer = Customer::query()->lockForUpdate()->findOrFail($customer->id);
            $before = $this->snapshot($customer);
            $customer->update(['status' => $status]);
            $this->recordCustomerAudit($actor, $customer, $action, $reason, $before);

            return $customer;
        });
    }

    /** @param array<int, array<string, mixed>> $addresses */
    private function syncAddresses(Customer $customer, array $addresses): void
    {
        $existingIds = collect($addresses)
            ->pluck('id')
            ->filter()
            ->map(fn ($id): int => (int) $id)
            ->all();

        if ($existingIds === []) {
            $customer->addresses()->delete();
        } else {
            $customer->addresses()->whereNotIn('id', $existingIds)->delete();
        }

        $saved = [];

        foreach ($addresses as $addressData) {
            $address = isset($addressData['id'])
                ? $customer->addresses()->findOrFail((int) $addressData['id'])
                : new CustomerAddress;

            $address->fill([
                'type' => $addressData['type'],
                'line1' => $addressData['line1'],
                'line2' => $addressData['line2'] ?: null,
                'city' => $addressData['city'],
                'state' => $addressData['state'] ?: null,
                'postal_code' => $addressData['postal_code'] ?: null,
                'country' => $addressData['country'],
                'is_default' => false,
            ]);
            $customer->addresses()->save($address);

            $saved[] = [
                'id' => $address->id,
                'is_default' => (bool) ($addressData['is_default'] ?? false),
            ];
        }

        if ($saved === []) {
            return;
        }

        $customer->addresses()->update(['is_default' => false]);
        $defaultAddressId = collect($saved)->firstWhere('is_default', true)['id'] ?? $saved[0]['id'];
        $customer->addresses()->whereKey($defaultAddressId)->update(['is_default' => true]);
    }

    /** @param array<int, array<string, mixed>> $paymentMethods */
    private function syncPaymentMethods(Customer $customer, array $paymentMethods): void
    {
        $existingIds = collect($paymentMethods)
            ->pluck('id')
            ->filter()
            ->map(fn ($id): int => (int) $id)
            ->all();

        if ($existingIds === []) {
            $customer->paymentMethods()->delete();
        } else {
            $customer->paymentMethods()->whereNotIn('id', $existingIds)->delete();
        }

        foreach ($paymentMethods as $methodData) {
            $method = isset($methodData['id'])
                ? $customer->paymentMethods()->findOrFail((int) $methodData['id'])
                : $customer->paymentMethods()->make();

            $method->fill([
                'type' => $methodData['type'],
                'brand' => $methodData['brand'] ?: null,
                'last_four' => $methodData['last_four'] ?: null,
                'provider_reference' => $methodData['provider_reference'] ?: null,
            ])->save();
        }
    }

    /** @param array<int, int|string> $requestedIds */
    private function syncAssignments(Customer $customer, User $actor, array $requestedIds, string $reason): void
    {
        $scopeIds = User::query()
            ->where('role', 'executive')
            ->when($actor->role === 'manager', fn ($query) => $query->where('manager_id', $actor->id))
            ->when($actor->role === 'executive', fn ($query) => $query->whereKey($actor->id)->where('is_active', true))
            ->pluck('id');
        $requestedIds = collect($requestedIds)->map(fn ($id): int => (int) $id)->unique()->values();

        $currentAssignments = CustomerAssignment::query()
            ->where('customer_id', $customer->id)
            ->whereNull('ended_at')
            ->whereIn('executive_id', $scopeIds)
            ->lockForUpdate()
            ->get();

        $currentIds = $currentAssignments->pluck('executive_id');
        $toEnd = $currentAssignments->whereNotIn('executive_id', $requestedIds->all());

        foreach ($toEnd as $assignment) {
            $assignment->update(['ended_at' => now()]);
        }

        $toAdd = $requestedIds->diff($currentIds);

        foreach ($toAdd as $executiveId) {
            if (! $scopeIds->contains($executiveId)) {
                throw ValidationException::withMessages([
                    'assigned_user_ids' => 'You can only assign customers to active executives in your authorized team.',
                ]);
            }

            CustomerAssignment::create([
                'customer_id' => $customer->id,
                'executive_id' => $executiveId,
                'assigned_by' => $actor->id,
                'started_at' => now(),
                'reason' => $reason,
            ]);
        }
    }

    /** @return array<string, mixed> */
    private function snapshot(Customer $customer): array
    {
        return [
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'country' => $customer->country,
            'status' => $customer->status,
            'address_count' => $customer->addresses()->count(),
            'payment_method_count' => $customer->paymentMethods()->count(),
            'active_executive_ids' => $customer->activeAssignments()->pluck('executive_id')->all(),
        ];
    }

    /** @param array<string, mixed>|null $before */
    private function recordCustomerAudit(User $actor, Customer $customer, string $action, string $reason, ?array $before): void
    {
        AuditLog::create([
            'actor_id' => $actor->id,
            'action' => $action,
            'entity_type' => Customer::class,
            'entity_id' => $customer->id,
            'reason' => $reason,
            'before_data' => $before,
            'after_data' => $this->snapshot($customer),
        ]);
    }
}
