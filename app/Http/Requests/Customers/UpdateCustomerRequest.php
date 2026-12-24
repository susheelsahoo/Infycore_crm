<?php

namespace App\Http\Requests\Customers;

use Illuminate\Support\Facades\Gate;

class UpdateCustomerRequest extends CustomerFormRequest
{
    public function authorize(): bool
    {
        Gate::authorize('update', $this->route('customer'));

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
        ], $this->addressRules(true), $this->paymentMethodRules(), $this->assignmentRules());
    }
}
