@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="dashboard-heading page-heading-row">
        <div>
            <div class="page-eyebrow">YOUR WORKSPACE</div>
            <h1>{{ $greeting }}, {{ auth()->user()->name }}</h1>
            <p>{{ $roleIntro }}</p>
        </div>
        <span class="date-chip"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><rect x="3.2" y="4.5" width="13.6" height="12" rx="2" stroke="currentColor" stroke-width="1.4"/><path d="M6.5 2.8v3.4M13.5 2.8v3.4M3.5 8h13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>{{ now()->format('D, M j, Y') }}</span>
    </div>

    <section class="dashboard-hero">
        <div class="dashboard-hero-copy">
            <span class="dashboard-role-chip"><span></span>{{ ucfirst(auth()->user()->role) }} overview</span>
            <h2>Make today<br>count.</h2>
            <p>Customer relationships move forward one thoughtful interaction at a time.</p>
            <a class="dashboard-primary-action" href="{{ route('customers.create') }}"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg> Add a customer</a>
        </div>
        <div class="dashboard-hero-art" aria-hidden="true">
            <div class="dashboard-art-glow"></div><div class="dashboard-art-ring dashboard-art-ring-one"></div><div class="dashboard-art-ring dashboard-art-ring-two"></div>
            <div class="dashboard-art-card dashboard-art-card-back"><span class="dashboard-art-avatar art-avatar-lilac">M</span><i></i><i></i></div>
            <div class="dashboard-art-card dashboard-art-card-front"><span class="dashboard-art-avatar art-avatar-mint">C</span><div><strong>Customer care</strong><small>Relationship updated</small></div><span class="dashboard-art-check">✓</span></div>
            <span class="dashboard-art-spark dashboard-art-spark-one">✦</span><span class="dashboard-art-spark dashboard-art-spark-two">✧</span>
        </div>
        <div class="dashboard-hero-corner">CRM <span>WORKSPACE</span></div>
    </section>

    <section class="dashboard-metrics" aria-label="Customer overview">
        @foreach ($metrics as $metric)
            <article class="dashboard-metric-card">
                <span class="dashboard-metric-icon metric-tone-{{ $metric['tone'] }}">
                    @if ($metric['icon'] === 'people')<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3.2" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 19c.4-3.1 2.3-4.8 5.5-4.8s5.1 1.7 5.5 4.8M16 5.4a3.1 3.1 0 0 1 0 5.9m1 2.9c2.1.5 3.3 2.1 3.5 4.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                    @elseif ($metric['icon'] === 'check')<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.7"/><path d="m8 12 2.7 2.7L16.5 9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    @elseif ($metric['icon'] === 'clock')<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3.2 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    @elseif ($metric['icon'] === 'team')<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 19c.4-3.1 2.3-4.8 5.5-4.8s5.1 1.7 5.5 4.8M17 8v6m-3-3h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                    @else<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m13 2-8 12h6l-1 8 9-13h-6l1-7Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>@endif
                </span>
                <div class="dashboard-metric-copy"><span>{{ $metric['label'] }}</span><strong>{{ number_format($metric['value']) }}</strong><small>{{ $metric['hint'] }}</small></div>
            </article>
        @endforeach
    </section>

    <div class="dashboard-lower-grid">
        <section class="dashboard-panel dashboard-activity-panel">
            <div class="dashboard-panel-heading"><div><span class="dashboard-panel-eyebrow">CUSTOMER ACTIVITY</span><h2>New customers</h2><p>Records created over the past six months</p></div><a class="dashboard-panel-link" href="{{ route('customers.index') }}">View customers <span aria-hidden="true">→</span></a></div>
            <div class="dashboard-chart" role="img" aria-label="New customers by month over the last six months">
                @foreach ($customerActivity as $month)
                    <div class="dashboard-chart-column"><span class="dashboard-chart-value">{{ $month['count'] }}</span><div class="dashboard-chart-track"><i style="height: {{ $month['height'] }}%"></i></div><span class="dashboard-chart-label">{{ $month['label'] }}</span></div>
                @endforeach
            </div>
        </section>

        <section class="dashboard-panel dashboard-focus-panel">
            <div class="dashboard-panel-heading"><div><span class="dashboard-panel-eyebrow">YOUR FOCUS</span><h2>Next steps</h2><p>Keep your customer work moving.</p></div><span class="dashboard-focus-mark" aria-hidden="true">✦</span></div>
            @if (auth()->user()->role === 'executive')
                <div class="dashboard-focus-item"><span class="focus-item-icon focus-icon-amber"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3.2 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span><span><strong>{{ number_format($unassignedCustomersCount) }} waiting for assignment</strong><small>They’ll appear here after an admin or manager assigns them.</small></span></div>
            @else
                <a class="dashboard-focus-item" href="{{ route('customers.index', ['status' => 'active']) }}"><span class="focus-item-icon focus-icon-amber"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3.2 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span><span><strong>{{ number_format($unassignedCustomersCount) }} waiting for assignment</strong><small>Active customers without an executive</small></span><span class="focus-chevron" aria-hidden="true">›</span></a>
            @endif
            @if ($teamCount !== null)
                <div class="dashboard-team-summary"><div class="team-summary-icon">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><div><strong>{{ number_format($teamCount) }}</strong><small>{{ $teamCaption }}</small></div><span class="team-summary-label">{{ auth()->user()->role === 'admin' ? 'WORKSPACE' : 'YOUR TEAM' }}</span></div>
            @else
                <a class="dashboard-focus-item" href="{{ route('customers.create') }}"><span class="focus-item-icon focus-icon-blue"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span><span><strong>Add a customer</strong><small>Start a new customer record</small></span><span class="focus-chevron" aria-hidden="true">›</span></a>
            @endif
        </section>

        <section class="dashboard-panel dashboard-recent-panel">
            <div class="dashboard-panel-heading"><div><span class="dashboard-panel-eyebrow">RECENTLY UPDATED</span><h2>Customer activity</h2><p>Your latest active customer records</p></div><a class="dashboard-panel-link" href="{{ route('customers.index') }}">Open directory <span aria-hidden="true">→</span></a></div>
            @if ($recentCustomers->isEmpty())
                <div class="dashboard-empty-state"><span class="dashboard-empty-icon">＋</span><strong>Your customer list starts here</strong><p>Create a customer record to see recent activity.</p><a href="{{ route('customers.create') }}">Add your first customer</a></div>
            @else
                <div class="dashboard-recent-list">
                    @foreach ($recentCustomers as $customer)
                        <a class="dashboard-recent-row" href="{{ route('customers.show', $customer) }}"><span class="dashboard-recent-avatar customer-tone-{{ ($loop->index % 3) + 1 }}">{{ strtoupper(substr($customer->name, 0, 1)) }}</span><span class="dashboard-recent-info"><strong>{{ $customer->name }}</strong><small>{{ $customer->email ?: ($customer->phone ?: 'No contact details added') }}</small></span><span class="dashboard-recent-meta"><small>{{ $customer->updated_at->diffForHumans() }}</small><span>{{ auth()->user()->role === 'executive' ? 'Assigned to you' : $customer->active_assignments_count.' '.($customer->active_assignments_count === 1 ? 'executive' : 'executives') }}</span></span><span class="dashboard-recent-chevron" aria-hidden="true">↗</span></a>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
