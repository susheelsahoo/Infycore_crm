<aside class="app-sidebar" id="app-sidebar" aria-label="Main navigation">
    <div class="sidebar-brand-wrap">
        <a class="sidebar-brand" href="{{ route('dashboard') }}">
            <span class="sidebar-brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 17.5 10.2 6.5l3.1 6.1 2-3.8L19 17.5M4 20h16" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <span>{{ config('app.name', 'Infycore Solutions CRM') }}<small>WORKSPACE</small></span>
        </a>
        <button class="sidebar-close" type="button" data-sidebar-close aria-label="Close navigation">
            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
        </button>
    </div>

    <div class="sidebar-section-label">WORKSPACE</div>
    <nav class="sidebar-nav">
        <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.4" stroke="currentColor" stroke-width="1.7"/><rect x="13.5" y="3.5" width="7" height="5" rx="1.4" stroke="currentColor" stroke-width="1.7"/><rect x="13.5" y="11.5" width="7" height="9" rx="1.4" stroke="currentColor" stroke-width="1.7"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.4" stroke="currentColor" stroke-width="1.7"/></svg>
            <span>Dashboard</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('customers.*') ? 'is-active' : '' }}" href="{{ route('customers.index') }}" @if (request()->routeIs('customers.*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3.2" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 19c.4-3.1 2.3-4.8 5.5-4.8s5.1 1.7 5.5 4.8M16 5.4a3.1 3.1 0 0 1 0 5.9m1 2.9c2.1.5 3.3 2.1 3.5 4.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            <span>Customers</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('chat.*') ? 'is-active' : '' }}" href="{{ route('chat.index') }}" data-sidebar-chat-link data-chat-user-channel="chat.user.{{ auth()->id() }}" @if (request()->routeIs('chat.*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H7l-3.5 2V11.5A7.5 7.5 0 0 1 11 4h1.5A7.5 7.5 0 0 1 20 11.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8 11h7M8 14h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
            <span>Chat</span>@if (($unreadChatCount ?? 0) > 0)<span class="sidebar-unread-badge" data-sidebar-unread aria-label="{{ number_format($unreadChatCount) }} unread messages" title="{{ number_format($unreadChatCount) }} unread messages">{{ number_format($unreadChatCount) }}</span>@endif
        </a>
        @if (auth()->user()->role === 'admin')
            <a class="sidebar-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}" href="{{ route('users.index') }}" @if (request()->routeIs('users.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 19c.4-3.1 2.3-4.8 5.5-4.8s5.1 1.7 5.5 4.8M17 8v6m-3-3h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <span>Users</span>
            </a>
        @endif
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-help-card">
            <span class="help-icon" aria-hidden="true">?</span>
            <div><strong>Need a hand?</strong><span>Ask your administrator</span></div>
        </div>
        <div class="sidebar-version">INFYCORE SOLUTIONS CRM</div>
    </div>
</aside>
