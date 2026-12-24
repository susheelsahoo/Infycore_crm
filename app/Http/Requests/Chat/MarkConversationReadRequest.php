<?php

namespace App\Http\Requests\Chat;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MarkConversationReadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_active === true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'message_id' => [
                'required',
                'integer',
                Rule::exists('chat_messages', 'id')->where('conversation_id', $this->route('conversation')->id),
            ],
        ];
    }
}
