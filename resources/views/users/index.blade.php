@extends('layouts.app')

@section('title', 'Users')
@section('page-title', 'Users')

@section('content')
    <div class="page-heading-row users-page-heading">
        <div><div class="page-eyebrow">ADMINISTRATION</div><h1>Users</h1><p>Manage workspace accounts, roles and access.</p></div>
        <a class="button-primary" href="{{ route('users.create') }}"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg> Add user</a>
    </div>

    @if (session('status'))
        <div class="module-alert" role="status"><span class="alert-check" aria-hidden="true">✓</span>{{ session('status') }}</div>
    @endif

    <section class="user-stat-grid" aria-label="User account summary">
        <article class="user-stat-card"><span class="user-stat-icon stat-blue"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3.2" stroke="currentColor" stroke-width="1.6"/><path d="M3.5 19c.4-3.1 2.3-4.8 5.5-4.8s5.1 1.7 5.5 4.8M16 5.4a3.1 3.1 0 0 1 0 5.9m1 2.9c2.1.5 3.3 2.1 3.5 4.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span><span><small>Total users</small><strong>{{ number_format($counts['total']) }}</strong></span></article>
        <article class="user-stat-card"><span class="user-stat-icon stat-green"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12 4.2 4.2L19 6.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span><small>Active accounts</small><strong>{{ number_format($counts['active']) }}</strong></span></article>
        <article class="user-stat-card"><span class="user-stat-icon stat-violet"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m12 3 2.2 4.5 5 .7-3.6 3.5.9 5-4.5-2.4-4.5 2.4.9-5-3.6-3.5 5-.7L12 3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg></span><span><small>Active admins</small><strong>{{ number_format($counts['admins']) }}</strong></span></article>
    </section>

    <section class="user-directory-card">
        <form class="user-filter-form" method="GET" action="{{ route('users.index') }}">
            <label class="user-search-field">
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="8.8" cy="8.8" r="5.5" stroke="currentColor" stroke-width="1.5"/><path d="m13 13 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <span class="sr-only">Search users</span>
                <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search by name or email">
            </label>
            <label class="filter-select-wrap"><span class="sr-only">Filter by role</span><select name="role"><option value="">All roles</option>@foreach (['admin' => 'Admin', 'manager' => 'Manager', 'executive' => 'Executive'] as $value => $label)<option value="{{ $value }}" @selected(($filters['role'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></label>
            <label class="filter-select-wrap"><span class="sr-only">Filter by account status</span><select name="status"><option value="">All statuses</option><option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option><option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactive</option></select></label>
            <button class="button-secondary filter-submit" type="submit">Filter</button>
            @if (count(array_filter($filters)) > 0)<a class="clear-filter-link" href="{{ route('users.index') }}">Clear</a>@endif
        </form>

        <div class="user-directory-heading"><div><h2>All users</h2><p>{{ $users->total() }} {{ $users->total() === 1 ? 'account' : 'accounts' }}</p></div><span class="directory-security"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2.5 16 5v4.4c0 3.7-2.5 6.5-6 8.1-3.5-1.6-6-4.4-6-8.1V5l6-2.5Z" stroke="currentColor" stroke-width="1.4"/><path d="m7.5 9.9 1.6 1.6 3.5-3.7" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg> Admin-managed access</span></div>

        @if ($users->isEmpty())
            <div class="users-empty-state"><span class="empty-state-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 19c.4-3.1 2.3-4.8 5.5-4.8s5.1 1.7 5.5 4.8M17 8v6m-3-3h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span><h3>No users match these filters</h3><p>Try another search, role or account status.</p></div>
        @else
            <div class="user-list" role="list">
                @foreach ($users as $user)
                    <article class="user-row" role="listitem">
                        <div class="user-row-person">
                            <span class="user-row-avatar avatar-tone-{{ $loop->index % 4 }}" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            <div class="user-row-identity"><div class="user-row-name">{{ $user->name }} @if (auth()->id() === $user->id)<span class="you-pill">You</span>@endif</div><div class="user-row-email">{{ $user->email }}</div></div>
                        </div>
                        <span class="user-role-chip role-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                        <span class="user-status-chip {{ $user->is_active ? 'status-active' : 'status-inactive' }}"><span></span>{{ $user->is_active ? 'Active' : 'Inactive' }}</span>
                        <div class="user-row-meta"><small>Joined</small><span>{{ $user->created_at?->format('M j, Y') ?? '—' }}</span></div>
                        <div class="user-row-actions">
                            <a class="button-secondary button-small" href="{{ route('users.edit', $user) }}">Edit</a>
                            <form method="POST" action="{{ route('users.password-link', $user) }}">
                                @csrf
                                <button class="text-action" type="submit" title="Request a password setup link">Send setup link</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
            @if ($users->hasPages())<div class="user-pagination">{{ $users->links() }}</div>@endif
        @endif
    </section>
    <p class="user-data-note">Accounts are deactivated instead of deleted so records and audit history remain intact.</p>
@endsection
