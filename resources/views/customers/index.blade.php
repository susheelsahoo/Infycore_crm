@extends('layouts.app')

@section('title', 'Customers')
@section('page-title', 'Customers')

@section('content')
    <div class="page-heading-row">
        <div><div class="page-eyebrow">RELATIONSHIPS</div><h1>Customers</h1><p>Manage customer records and executive assignments.</p></div>
        <a class="button-primary" href="{{ route('customers.create') }}"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg> Add customer</a>
    </div>

    @if (session('status'))<div class="module-alert" role="status"><span class="alert-check" aria-hidden="true">✓</span>{{ session('status') }}</div>@endif

    <section class="customer-stat-grid" aria-label="Customer summary">
        <article class="customer-stat-card"><span class="stat-blue"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3.2" stroke="currentColor" stroke-width="1.6"/><path d="M3.5 19c.4-3.1 2.3-4.8 5.5-4.8s5.1 1.7 5.5 4.8M16 5.4a3.1 3.1 0 0 1 0 5.9m1 2.9c2.1.5 3.3 2.1 3.5 4.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span><div><small>Active customers</small><strong>{{ number_format($counts['active']) }}</strong></div></article>
        <article class="customer-stat-card"><span class="stat-amber"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.6"/><path d="M12 7v5l3.2 2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span><div><small>Archived</small><strong>{{ number_format($counts['archived']) }}</strong></div></article>
    </section>

    <section class="customer-directory-card">
        <form class="customer-filter-form" method="GET" action="{{ route('customers.index') }}">
            <label class="customer-search-field"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="8.8" cy="8.8" r="5.5" stroke="currentColor" stroke-width="1.5"/><path d="m13 13 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg><span class="sr-only">Search customers</span><input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search name, email or phone"></label>
            <label class="filter-select-wrap"><span class="sr-only">Filter by status</span><select name="status"><option value="">All statuses</option><option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option><option value="archived" @selected(($filters['status'] ?? '') === 'archived')>Archived</option></select></label>
            <button class="button-secondary filter-submit" type="submit">Filter</button>
            @if (count(array_filter($filters)) > 0)<a class="clear-filter-link" href="{{ route('customers.index') }}">Clear</a>@endif
        </form>

        <div class="customer-directory-heading"><div><h2>Customer records</h2><p>{{ $customers->total() }} {{ $customers->total() === 1 ? 'record' : 'records' }}</p></div><span class="directory-security"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2.5 16 5v4.4c0 3.7-2.5 6.5-6 8.1-3.5-1.6-6-4.4-6-8.1V5l6-2.5Z" stroke="currentColor" stroke-width="1.4"/><path d="m7.5 9.9 1.6 1.6 3.5-3.7" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg> {{ ucfirst(auth()->user()->role) }} access</span></div>

        @if ($customers->isEmpty())
            <div class="users-empty-state"><span class="empty-state-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3.2" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 19c.4-3.1 2.3-4.8 5.5-4.8s5.1 1.7 5.5 4.8M16 5.4a3.1 3.1 0 0 1 0 5.9m1 2.9c2.1.5 3.3 2.1 3.5 4.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span><h3>No customers found</h3><p>Try another search or add a customer to your workspace.</p></div>
        @else
            <div class="customer-list" role="list">
                @foreach ($customers as $customer)
                    <article class="customer-row" role="listitem">
                        <div class="customer-row-person"><span class="customer-avatar customer-tone-{{ $loop->index % 4 }}" aria-hidden="true">{{ strtoupper(substr($customer->name, 0, 1)) }}</span><div class="customer-identity"><a class="customer-name" href="{{ route('customers.show', $customer) }}">{{ $customer->name }}</a><span class="customer-contact">{{ $customer->email ?: ($customer->phone ?: 'No email or phone') }}</span></div></div>
                        <div class="customer-country"><small>Country</small><span>{{ $customer->country ?: '—' }}</span></div>
                        <div class="customer-assignees"><small>Executive{{ $customer->activeAssignments->count() === 1 ? '' : 's' }}</small>
                            @forelse ($customer->activeAssignments as $assignment)
                                <span class="customer-exec-name">{{ $assignment->executive?->name ?? 'Unavailable' }}</span>
                            @empty
                                <span class="assignment-pending">Awaiting assignment</span>
                            @endforelse
                        </div>
                        <span class="customer-status {{ $customer->status === 'active' ? 'customer-status-active' : 'customer-status-archived' }}"><span></span>{{ ucfirst($customer->status) }}</span>
                        <div class="customer-row-actions"><a class="button-secondary button-small" href="{{ route('customers.show', $customer) }}">View</a>@if (in_array(auth()->user()->role, ['admin', 'manager'], true))<a class="text-action" href="{{ route('customers.edit', $customer) }}">Edit</a>@endif</div>
                    </article>
                @endforeach
            </div>
            @if ($customers->hasPages())<div class="user-pagination">{{ $customers->links() }}</div>@endif
        @endif
    </section>
@endsection
