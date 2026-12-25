@extends('layouts.app')

@php
    $selected = $conversation ?? null;
    $userId = auth()->id();
    $selectedOtherMembers = $selected?->members->filter(fn ($member) => $member->id !== $userId) ?? collect();
    $selectedTitle = $selected?->type === 'group'
        ? $selected->title
        : ($selectedOtherMembers->first()?->name ?? 'Direct conversation');
    $unreadTotal = $conversations->sum('unread_count');
@endphp

@section('title', 'Chat')
@section('page-title', 'Chat')

@section('content')
    <div class="chat-page" data-chat-user-id="{{ $userId }}" data-chat-user-channel="chat.user.{{ $userId }}" data-chat-unread-count="{{ $unreadTotal }}" @if ($selected) data-chat-conversation-id="{{ $selected->id }}" data-chat-is-group="{{ $selected->type === 'group' ? '1' : '0' }}" data-chat-read-url="{{ route('chat.read', $selected) }}" @endif>
        <div class="chat-page-heading"><div><div class="page-eyebrow">TEAM MESSAGING</div><h1>Your conversations</h1><p>Private chats for the people working together every day.</p></div><span class="chat-unread-summary"><span></span><b data-chat-unread-total>{{ number_format($unreadTotal) }} unread</b></span></div>
        @if (session('status'))<div class="module-alert" role="status"><span class="alert-check" aria-hidden="true">✓</span>{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="chat-validation-alert" role="alert">{{ $errors->first() }}</div>@endif

        <section class="chat-workspace {{ $selected ? 'chat-workspace-open' : '' }}">
            <aside class="chat-inbox-panel" aria-label="Conversations">
                <div class="chat-inbox-heading"><div><h2>Messages</h2><span>{{ $conversations->count() }} conversations</span></div><button class="chat-new-button" type="button" aria-expanded="false" aria-controls="chat-new-conversation" data-chat-new-toggle><span aria-hidden="true">＋</span> New</button></div>

                <div class="chat-new-conversation" id="chat-new-conversation" hidden>
                    <form method="POST" action="{{ route('chat.conversations.store') }}" class="chat-create-form">
                        @csrf
                        <input type="hidden" name="type" value="direct">
                        <label class="chat-form-label" for="chat-direct-user">Start a direct chat</label>
                        <div class="chat-create-control"><select id="chat-direct-user" name="recipient_user_id" required><option value="">Choose a teammate</option>@foreach ($availableUsers as $availableUser)<option value="{{ $availableUser->id }}">{{ $availableUser->name }} · {{ ucfirst($availableUser->role) }}</option>@endforeach</select><button type="submit" aria-label="Start direct conversation">→</button></div>
                    </form>
                    <form method="POST" action="{{ route('chat.conversations.store') }}" class="chat-create-form chat-group-create-form">
                        @csrf
                        <input type="hidden" name="type" value="group">
                        <label class="chat-form-label" for="chat-group-title">Create a group</label>
                        <input id="chat-group-title" class="chat-group-title-input" name="title" maxlength="120" placeholder="Group name" required>
                        <label class="chat-form-label" for="chat-group-members">Choose at least two teammates</label>
                        <select class="chat-member-picker" id="chat-group-members" name="member_ids[]" multiple size="4" required>@foreach ($availableUsers as $availableUser)<option value="{{ $availableUser->id }}">{{ $availableUser->name }} · {{ ucfirst($availableUser->role) }}</option>@endforeach</select>
                        <button class="chat-group-submit" type="submit">Create group</button>
                    </form>
                </div>

                <div class="chat-conversation-list">
                    @forelse ($conversations as $item)
                        @php
                            $otherMembers = $item->members->filter(fn ($member) => $member->id !== $userId);
                            $itemTitle = $item->type === 'group' ? $item->title : ($otherMembers->first()?->name ?? 'Former teammate');
                            $itemInitial = strtoupper(substr($itemTitle ?: 'C', 0, 1));
                        @endphp
                        <div class="chat-conversation-row {{ $selected?->id === $item->id ? 'is-selected' : '' }}">
                            <a class="chat-conversation-link {{ $selected?->id === $item->id ? 'is-selected' : '' }}" href="{{ route('chat.show', $item) }}" data-conversation-id="{{ $item->id }}">
                                <span class="chat-conversation-avatar {{ $item->type === 'group' ? 'chat-avatar-group' : '' }}">{{ $itemInitial }}</span>
                                <span class="chat-conversation-copy"><strong>{{ $itemTitle }}</strong><small>{{ $item->latestMessage?->sender?->name ? $item->latestMessage->sender->name.': ' : '' }}{{ $item->latestMessage?->body ?? ($item->type === 'group' ? $item->members->count().' members' : 'Start a conversation') }}</small></span>
                                <span class="chat-conversation-meta"><small>{{ $item->latestMessage?->created_at?->diffForHumans() }}</small>@if ($item->unread_count > 0)<span class="chat-unread-badge" data-unread-badge>{{ $item->unread_count > 99 ? '99+' : $item->unread_count }}</span>@endif</span>
                            </a>
                            <details class="chat-conversation-menu">
                                <summary aria-label="Options for {{ $itemTitle }}" title="Conversation options">•••</summary>
                                <div class="chat-conversation-menu-panel">
                                    @if ($item->type === 'direct')
                                        <form method="POST" action="{{ route('chat.conversations.destroy', $item) }}" data-confirm="Delete this conversation for everyone? All messages will be permanently removed.">
                                            @csrf
                                            @method('DELETE')
                                            <button class="chat-conversation-menu-delete" type="submit">Delete conversation</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('chat.conversations.leave', $item) }}" data-confirm="Leave this group? You will no longer see its messages.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit">Leave group</button>
                                        </form>
                                    @endif
                                </div>
                            </details>
                        </div>
                    @empty
                        <div class="chat-inbox-empty"><span>✧</span><strong>No conversations yet</strong><p>Start a direct chat or create a group with your team.</p><button type="button" data-chat-new-empty>Start a conversation</button></div>
                    @endforelse
                </div>
            </aside>

            <section class="chat-thread-panel" aria-label="Conversation">
                @if (! $selected)
                    <div class="chat-thread-empty"><div class="chat-empty-illustration"><span>✉</span><i></i><i></i></div><h2>A little more connected.</h2><p>Choose a conversation to catch up, or start a new one with your team.</p><button type="button" class="button-primary" data-chat-new-empty>Start a conversation</button></div>
                @else
                    <header class="chat-thread-header">
                        <a class="chat-mobile-back" href="{{ route('chat.index') }}" aria-label="Back to conversations">←</a>
                        <span class="chat-thread-avatar {{ $selected->type === 'group' ? 'chat-avatar-group' : '' }}">{{ strtoupper(substr($selectedTitle ?: 'C', 0, 1)) }}</span>
                        <div class="chat-thread-heading-copy"><h2>{{ $selectedTitle }}</h2><p>{{ $selected->type === 'group' ? $selected->members->count().' group members' : ucfirst($selectedOtherMembers->first()?->role ?? 'Team member') }}</p></div>
                        <span class="chat-live-status" data-chat-connection><i></i><span>Connecting</span></span>
                        @if ($canManageMembers)
                            <details class="chat-group-options"><summary aria-label="Group options">•••</summary><div class="chat-group-popover"><h3>Group members</h3><div class="chat-group-member-list">@foreach ($selected->members as $member)<div class="chat-group-member"><span>{{ strtoupper(substr($member->name, 0, 1)) }}</span><strong>{{ $member->name }}@if ($member->id === $selected->created_by)<small>Creator</small>@endif</strong>@if ($member->id !== $selected->created_by)<form method="POST" action="{{ route('chat.members.destroy', [$selected, $member]) }}" data-confirm="Remove {{ $member->name }} from this group?">@csrf @method('DELETE')<button type="submit" aria-label="Remove {{ $member->name }}">×</button></form>@endif</div>@endforeach</div>
                                @php($groupCandidates = $availableUsers->reject(fn ($candidate) => $selected->members->contains('id', $candidate->id)))
                                @if ($groupCandidates->isNotEmpty())<form method="POST" action="{{ route('chat.members.store', $selected) }}" class="chat-add-member-form">@csrf<label class="chat-form-label" for="chat-add-member">Add teammate</label><div><select id="chat-add-member" name="user_id" required><option value="">Choose user</option>@foreach ($groupCandidates as $availableUser)<option value="{{ $availableUser->id }}">{{ $availableUser->name }}</option>@endforeach</select><button type="submit">Add</button></div></form>@endif
                            </div></details>
                        @endif
                    </header>
                    <div class="chat-message-scroll" data-chat-message-scroll>
                        @if ($messages->currentPage() > 1)<div class="chat-older-messages"><a href="{{ $messages->previousPageUrl() }}">Return to newer messages</a></div>@endif
                        @if ($messages->hasMorePages())<div class="chat-older-messages"><a href="{{ $messages->nextPageUrl() }}">Load older messages</a></div>@endif
                        @if ($messages->isEmpty())<div class="chat-no-messages"><span>✦</span><p>This is the start of your conversation.</p></div>@endif
                        <div class="chat-message-list" data-chat-message-list aria-live="polite" aria-relevant="additions">
                            @foreach ($messages as $message)
                                @php($isOwnMessage = (int) $message->sender_id === (int) $userId)
                                @if ((int) $message->id === (int) $unreadDividerMessageId)<div class="chat-unread-divider" role="separator"><span>Unread messages</span></div>@endif
                                <article class="chat-message {{ $isOwnMessage ? 'chat-message-own' : 'chat-message-incoming' }}" data-message-id="{{ $message->id }}">
                                    @unless ($isOwnMessage)<span class="chat-message-avatar">{{ strtoupper(substr($message->sender?->name ?? '?', 0, 1)) }}</span>@endunless
                                    <div class="chat-message-content">
                                        @if ($selected->type === 'group' && ! $isOwnMessage)<strong class="chat-message-sender">{{ $message->sender?->name }}</strong>@endif
                                        @if ($message->body !== '')<div class="chat-message-bubble">{{ $message->body }}</div>@endif
                                        @foreach ($message->attachments as $attachment)
                                            <a class="chat-attachment-link" href="{{ route('chat.attachments.download', [$selected, $message, $attachment]) }}" download>
                                                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M7 10.5 11.8 5.7a2.5 2.5 0 0 1 3.5 3.5l-6.8 6.9a4 4 0 0 1-5.7-5.7l7-7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                                <span>{{ $attachment->original_name }}<small>{{ number_format($attachment->size / 1024, 1) }} KB</small></span>
                                            </a>
                                        @endforeach
                                        <time datetime="{{ $message->created_at?->toIso8601String() }}">{{ $message->created_at?->format('M j, g:i A') }}</time>
                                        @if ($isOwnMessage)<span class="chat-message-read-status" data-read-status>{{ $message->is_read ? 'Read' : 'Unread' }}</span>@endif
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                    <div class="chat-attachment-selection" data-chat-attachment-selection hidden><span data-chat-attachment-names></span><button type="button" data-chat-attachment-clear>Remove files</button></div>
                    <form class="chat-composer" method="POST" action="{{ route('chat.messages.store', $selected) }}" enctype="multipart/form-data" data-chat-composer>
                        @csrf
                        <label class="chat-visually-hidden" for="chat-message-body">Write a message</label>
                        <input class="chat-visually-hidden" type="file" name="attachments[]" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt" multiple data-chat-attachments>
                        <button class="chat-attachment-trigger" type="button" data-chat-attachment-trigger aria-label="Attach files" title="Attach files">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M7 10.5 11.8 5.7a2.5 2.5 0 0 1 3.5 3.5l-6.8 6.9a4 4 0 0 1-5.7-5.7l7-7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </button>
                        <textarea id="chat-message-body" name="body" rows="1" maxlength="5000" placeholder="Write a message…" data-chat-input></textarea>
                        <span class="chat-composer-hint">Enter to send · Shift + Enter for a new line · 5 files max, 10 MB each</span>
                        <button type="submit" data-chat-send aria-label="Send message"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m4 4 16 8-16 8 3.5-8L4 4Zm3.5 8H20" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                    </form>
                    <div class="chat-composer-error" data-chat-error role="alert" hidden></div>
                @endif
            </section>
        </section>
    </div>
@endsection
