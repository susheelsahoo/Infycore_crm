<?php

namespace App\Http\Requests\Chat;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreConversationRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('title'))) {
            $this->merge(['title' => trim($this->input('title'))]);
        }
    }

    public function authorize(): bool
    {
        return $this->user()?->is_active === true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['direct', 'group'])],
            'recipient_user_id' => [
                'required_if:type,direct',
                'prohibited_if:type,group',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('is_active', true)->where('id', '<>', $this->user()->id)),
            ],
            'title' => ['required_if:type,group', 'nullable', 'string', 'min:1', 'max:120'],
            'member_ids' => ['required_if:type,group', 'prohibited_if:type,direct', 'array', 'min:2', 'max:49'],
            'member_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('is_active', true)->where('id', '<>', $this->user()->id)),
            ],
        ];
    }
}
