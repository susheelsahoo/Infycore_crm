<?php

namespace App\Http\Requests\Customers;

use App\Models\Customer;
use Illuminate\Support\Facades\Gate;

class StoreCustomerRequest extends CustomerFormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('create', Customer::class);

        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return array_merge([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'country' => ['nullable', 'string', 'max:100'],
            'reason' => ['required', 'string', 'max:1000'],
        ], $this->addressRules(), $this->paymentMethodRules(), $this->assignmentRules($this->user()->role === 'manager'));
    }
}
