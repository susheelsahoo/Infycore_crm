@extends('layouts.app')

@section('title', $customer->name)
@section('page-title', 'Customer')

@section('content')
    <div class="page-heading-row customer-detail-heading">
        <div><div class="page-eyebrow">RELATIONSHIPS / CUSTOMERS</div><div class="customer-title-line"><h1>{{ $customer->name }}</h1><span class="customer-status {{ $customer->status === 'active' ? 'customer-status-active' : 'customer-status-archived' }}"><span></span>{{ ucfirst($customer->status) }}</span></div><p>Customer record created {{ $customer->created_at?->format('M j, Y') }}.</p></div>
        <div class="customer-detail-actions"><a class="button-secondary" href="{{ route('customers.index') }}"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M15 10H5m4 4-4-4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> Back</a>@if (in_array(auth()->user()->role, ['admin', 'manager'], true))<a class="button-primary" href="{{ route('customers.edit', $customer) }}"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m13.8 4.2 2 2M4 16l3.6-.8L16.1 6.7a1.5 1.5 0 0 0-2.1-2.1L5.5 13.1 4 16Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg> Edit customer</a>@endif</div>
    </div>

    @if (session('status'))<div class="module-alert" role="status"><span class="alert-check" aria-hidden="true">✓</span>{{ session('status') }}</div>@endif

    <div class="customer-detail-grid">
        <section class="customer-detail-card customer-overview-card">
            <div class="customer-card-title"><div><h2>Customer overview</h2><p>Primary contact information</p></div><span class="customer-overview-avatar" aria-hidden="true">{{ strtoupper(substr($customer->name, 0, 1)) }}</span></div>
            <dl class="customer-detail-list">
                <div><dt>Customer name</dt><dd>{{ $customer->name }}</dd></div>
                @if ($customer->email)<div><dt>Email address</dt><dd><a href="mailto:{{ $customer->email }}">{{ $customer->email }}</a></dd></div>@endif
                @if ($customer->phone)<div><dt>Phone number</dt><dd><a href="tel:{{ $customer->phone }}">{{ $customer->phone }}</a></dd></div>@endif
                @if ($customer->country)<div><dt>Country</dt><dd>{{ $customer->country }}</dd></div>@endif
                @if (auth()->user()->role !== 'executive')<div><dt>Created by</dt><dd>{{ $customer->createdBy?->name ?? 'Unavailable' }}</dd></div>@endif
            </dl>
        </section>

        @if (auth()->user()->role !== 'executive')
            <section class="customer-detail-card assignment-detail-card">
                <div class="customer-card-title"><div><h2>Executive assignments</h2><p>Active account access for this customer</p></div><span class="detail-count">{{ $customer->activeAssignments->count() }}</span></div>
                @if ($customer->activeAssignments->isEmpty())
                    <div class="assignment-empty-state"><span class="pending-note-icon">i</span><span>Awaiting an executive assignment</span></div>
                @else
                    <div class="assignment-detail-list">
                        @foreach ($customer->activeAssignments as $assignment)
                            <div class="assignment-detail-row"><span class="assignment-choice-avatar">{{ strtoupper(substr($assignment->executive?->name ?? '?', 0, 1)) }}</span><div><strong>{{ $assignment->executive?->name ?? 'Unavailable executive' }}</strong><small>{{ $assignment->executive?->email }}</small></div><span class="user-status-chip status-active"><span></span>Active</span></div>
                        @endforeach
                    </div>
                @endif
                @if (auth()->user()->role === 'admin')
                    <div class="assignment-history">
                        <h3>Assignment history</h3>
                        @forelse ($customer->assignments->sortByDesc('started_at') as $assignment)
                            <div class="assignment-history-row"><span>{{ $assignment->executive?->name ?? 'Unavailable executive' }}</span><small>{{ $assignment->started_at?->format('M j, Y') }}{{ $assignment->ended_at ? ' – '.$assignment->ended_at->format('M j, Y') : ' – Current' }}</small></div>
                        @empty
                            <p>No assignment history yet.</p>
                        @endforelse
                    </div>
                @endif
            </section>
        @endif

        <section class="customer-detail-card customer-address-card">
            <div class="customer-card-title"><div><h2>Addresses</h2><p>@if (auth()->user()->role !== 'executive'){{ $customer->addresses->count() }} {{ $customer->addresses->count() === 1 ? 'address' : 'addresses' }}@else Add an address for this customer.@endif</p></div><span class="address-card-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="9" r="2.4" stroke="currentColor" stroke-width="1.6"/></svg></span></div>
            <form class="customer-address-add-form" method="POST" action="{{ route('customers.addresses.store', $customer) }}">
                @csrf
                <label class="customer-field"><span>Address type</span><select name="type" required><option value="other" @selected(old('type', 'other') === 'other')>Other</option><option value="billing" @selected(old('type') === 'billing')>Billing</option><option value="shipping" @selected(old('type') === 'shipping')>Shipping</option></select></label>
                <label class="customer-field"><span>Address line 1 <b>*</b></span><input name="line1" value="{{ old('line1') }}" maxlength="255" required></label>
                <label class="customer-field"><span>Address line 2</span><input name="line2" value="{{ old('line2') }}" maxlength="255"></label>
                <label class="customer-field"><span>City <b>*</b></span><input name="city" value="{{ old('city') }}" maxlength="100" required></label>
                <label class="customer-field"><span>State / province</span><input name="state" value="{{ old('state') }}" maxlength="100"></label>
                <label class="customer-field"><span>Postal code</span><input name="postal_code" value="{{ old('postal_code') }}" maxlength="32"></label>
                <label class="customer-field"><span>Country <b>*</b></span><select name="country" required><option value="">Select a country</option>@foreach (config('countries', []) as $country)<option value="{{ $country }}" @selected(old('country') === $country)>{{ $country }}</option>@endforeach</select></label>
                <label class="address-default-check"><input type="checkbox" name="is_default" value="1" @checked(old('is_default'))> Set as default address</label>
                <button class="button-primary customer-address-add-button" type="submit">Add address</button>
                @foreach (['type', 'line1', 'line2', 'city', 'state', 'postal_code', 'country', 'is_default'] as $addressField)
                    @error($addressField)<small class="user-field-error">{{ $message }}</small>@enderror
                @endforeach
            </form>
            @if (auth()->user()->role !== 'executive')
                @forelse ($customer->addresses as $address)
                    <article class="customer-address-item"><div class="address-item-heading"><strong>{{ ucfirst($address->type) }} address</strong>@if ($address->is_default)<span class="default-address-pill">Default</span>@endif</div><address>{{ $address->line1 }}@if ($address->line2), {{ $address->line2 }}@endif<br>{{ $address->city }}@if ($address->state), {{ $address->state }}@endif @if ($address->postal_code){{ $address->postal_code }}@endif<br>{{ $address->country }}</address></article>
                @empty
                    <div class="assignment-empty-state"><span>No addresses have been added.</span></div>
                @endforelse
            @else
                <p class="customer-address-privacy-note">Address details are visible to admins and managers.</p>
            @endif
        </section>

        @if (auth()->user()->role !== 'executive')
            <section class="customer-detail-card customer-payment-card">
                <div class="customer-card-title"><div><h2>Payment references</h2><p>Masked details supplied by the payment provider</p></div><span class="detail-count">{{ $customer->paymentMethods->count() }}</span></div>
                @forelse ($customer->paymentMethods as $method)
                    <article class="payment-reference-item"><span class="payment-reference-icon" aria-hidden="true">{{ strtoupper(substr($method->brand ?: $method->type, 0, 1)) }}</span><div><strong>{{ $method->brand ?: ucfirst($method->type) }}@if ($method->last_four) ···· {{ $method->last_four }}@endif</strong><small>{{ ucfirst($method->type) }}@if ($method->provider_reference) · Ref {{ $method->provider_reference }}@endif</small></div></article>
                @empty
                    <div class="assignment-empty-state"><span>No payment references have been added.</span></div>
                @endforelse
            </section>
        @endif

        @if (auth()->user()->role === 'admin')
            <section class="customer-detail-card customer-archive-card">
                <div class="customer-card-title"><div><h2>{{ $customer->status === 'active' ? 'Archive customer' : 'Restore customer' }}</h2><p>{{ $customer->status === 'active' ? 'Archiving hides this record from active customer work.' : 'Restoring makes this record active again.' }}</p></div></div>
                @if ($customer->status === 'active')
                    <form method="POST" action="{{ route('customers.archive', $customer) }}" class="archive-customer-form" data-confirm="Archive this customer?">
                        @csrf
                        <label class="customer-field"><span>Reason <b>*</b></span><input name="reason" maxlength="1000" required placeholder="Why is this customer being archived?"></label>
                        <button class="archive-button" type="submit">Archive customer</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('customers.restore', $customer) }}" class="archive-customer-form">
                        @csrf
                        <label class="customer-field"><span>Reason <b>*</b></span><input name="reason" maxlength="1000" required placeholder="Why is this customer being restored?"></label>
                        <button class="button-primary" type="submit">Restore customer</button>
                    </form>
                @endif
            </section>
        @endif
    </div>
@endsection
