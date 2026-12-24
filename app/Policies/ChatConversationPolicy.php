<?php

namespace App\Policies;

use App\Models\ChatConversation;
use App\Models\User;

class ChatConversationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, ChatConversation $conversation): bool
    {
        return $user->is_active && $conversation->members()->whereKey($user->id)->exists();
    }

    public function send(User $user, ChatConversation $conversation): bool
    {
        return $this->view($user, $conversation);
    }

    public function manageMembers(User $user, ChatConversation $conversation): bool
    {
        return $user->is_active
            && $conversation->type === 'group'
            && (int) $conversation->created_by === (int) $user->id;
    }
}
