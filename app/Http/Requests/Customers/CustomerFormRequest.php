<?php

namespace App\Http\Requests\Customers;

use App\Models\Customer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

abstract class CustomerFormRequest extends FormRequest
{
    /** @return array<int, mixed> */
    protected function countryRules(): array
    {
        $countries = array_values(config('countries', []));
        $existingCountry = $this->route('customer')?->country;

        if ($existingCountry && ! in_array($existingCountry, $countries, true)) {
            $countries[] = $existingCountry;
        }

        return ['nullable', 'string', 'max:100', Rule::in(array_unique($countries))];
    }

    /** @return array<string, array<int, mixed>> */
    protected function addressRules(bool $allowExistingIds = false): array
    {
        if ($this->user()->role === 'executive') {
            return ['addresses' => ['prohibited']];
        }

        $rules = [
            'addresses' => ['nullable', 'array', 'max:12'],
            'addresses.*.type' => ['required', Rule::in(['billing', 'shipping', 'other'])],
            'addresses.*.line1' => ['required', 'string', 'max:255'],
            'addresses.*.line2' => ['nullable', 'string', 'max:255'],
            'addresses.*.city' => ['required', 'string', 'max:100'],
            'addresses.*.state' => ['nullable', 'string', 'max:100'],
            'addresses.*.postal_code' => ['nullable', 'string', 'max:32'],
            'addresses.*.country' => ['required', 'string', 'max:100'],
            'addresses.*.is_default' => ['sometimes', 'boolean'],
        ];

        if ($allowExistingIds) {
            /** @var Customer $customer */
            $customer = $this->route('customer');
            $rules['addresses.*.id'] = [
                'nullable',
                'integer',
                'distinct',
                Rule::exists('customer_addresses', 'id')->where('customer_id', $customer->id),
            ];
        }

        return $rules;
    }

    /** @return array<string, array<int, mixed>> */
    protected function paymentMethodRules(): array
    {
        if ($this->user()->role === 'executive') {
            return ['payment_methods' => ['prohibited']];
        }

        $rules = [
            'payment_methods' => ['nullable', 'array', 'max:20'],
            'payment_methods.*.type' => ['required', Rule::in(['card', 'bank', 'wallet', 'other'])],
            'payment_methods.*.brand' => ['nullable', 'string', 'max:50'],
            'payment_methods.*.last_four' => ['nullable', 'regex:/^\\d{4}$/'],
            'payment_methods.*.provider_reference' => ['nullable', 'string', 'max:255', 'not_regex:/^\\s*\\d[\\d -]{11,22}\\s*$/'],
        ];

        if ($this->route('customer')) {
            $customer = $this->route('customer');
            $rules['payment_methods.*.id'] = [
                'nullable',
                'integer',
                'distinct',
                Rule::exists('customer_payment_methods', 'id')->where('customer_id', $customer->id),
            ];
        }

        return $rules;
    }

    /** @return array<string, array<int, mixed>> */
    protected function assignmentRules(bool $required = false): array
    {
        if ($this->user()->role === 'executive') {
            return ['assigned_user_ids' => ['prohibited']];
        }

        $ids = $required ? ['required', 'array', 'min:1', 'max:50'] : ['nullable', 'array', 'max:50'];

        return [
            'assigned_user_ids' => $ids,
            'assigned_user_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('users', 'id')->where(function ($query): void {
                    $query->where('role', 'executive')->where('is_active', true);

                    if ($this->user()->role === 'manager') {
                        $query->where('manager_id', $this->user()->id);
                    }
                }),
            ],
        ];
    }

    /** @return array<int, callable> */
    public function after(): array
    {
        return [function (Validator $validator): void {
            $addresses = $this->input('addresses', []);
            $defaults = collect(is_array($addresses) ? $addresses : [])
                ->filter(fn ($address): bool => is_array($address) && (bool) ($address['is_default'] ?? false))
                ->count();

            if ($defaults > 1) {
                $validator->errors()->add('addresses', 'Choose only one default address.');
            }
        }];
    }
}
