@php
    $addressValues = old('addresses');
    if (! is_array($addressValues)) {
        $addressValues = $customer?->addresses->map(fn ($address) => $address->toArray())->all() ?? [];
    }
    $nextAddressIndex = $addressValues === [] ? 0 : max(array_keys($addressValues)) + 1;
    $paymentValues = old('payment_methods');
    if (! is_array($paymentValues)) {
        $paymentValues = $customer?->paymentMethods->map(fn ($method) => $method->toArray())->all() ?? [];
    }
    $nextPaymentIndex = $paymentValues === [] ? 0 : max(array_keys($paymentValues)) + 1;
    $selectedExecutiveIds = old('assigned_user_ids', $customer?->activeAssignments->pluck('executive_id')->all() ?? []);
    $countries = config('countries', []);
    $selectedCountry = old('country', $customer?->country);
    if ($selectedCountry && ! in_array($selectedCountry, $countries, true)) {
        $countries = ['saved' => $selectedCountry] + $countries;
    }
@endphp
<form class="customer-form-card" method="POST" action="{{ $mode === 'create' ? route('customers.store') : route('customers.update', $customer) }}">
    @csrf
    @if ($mode === 'edit') @method('PUT') @endif

    <section class="customer-form-section">
        <div class="customer-section-heading"><span class="form-section-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3.2" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 19c.4-3.1 2.3-4.8 5.5-4.8s5.1 1.7 5.5 4.8M16 5.4a3.1 3.1 0 0 1 0 5.9m1 2.9c2.1.5 3.3 2.1 3.5 4.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span><div><h2>Customer details</h2><p>Keep contact information current and accurate.</p></div></div>
        <div class="customer-form-grid">
            <label class="customer-field"><span>Customer name <b>*</b></span><input name="name" value="{{ old('name', $customer?->name) }}" maxlength="255" autocomplete="name" required>@error('name')<small>{{ $message }}</small>@enderror</label>
            <label class="customer-field"><span>Email</span><input type="email" name="email" value="{{ old('email', $customer?->email) }}" maxlength="255" autocomplete="email">@error('email')<small>{{ $message }}</small>@enderror</label>
            <label class="customer-field"><span>Phone</span><input type="tel" name="phone" value="{{ old('phone', $customer?->phone) }}" maxlength="50" autocomplete="tel">@error('phone')<small>{{ $message }}</small>@enderror</label>
            <label class="customer-field"><span>Country</span><select name="country" autocomplete="country-name"><option value="">Select a country</option>@foreach ($countries as $country)<option value="{{ $country }}" @selected($selectedCountry === $country)>{{ $country }}</option>@endforeach</select>@error('country')<small>{{ $message }}</small>@enderror</label>
        </div>
    </section>

    @if (auth()->user()->role !== 'executive')
        <section class="customer-form-section">
            <div class="customer-section-heading"><span class="form-section-icon form-section-icon-green"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 19c.4-3.1 2.3-4.8 5.5-4.8s5.1 1.7 5.5 4.8M17 8v6m-3-3h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span><div><h2>Executive assignment</h2><p>A customer can have more than one active executive.</p></div></div>
            @if ($executives->isEmpty())<p class="assignment-empty-note">No active executives are available to assign.</p>@else
                <div class="assignment-choice-grid">
                    @foreach ($executives as $executive)
                        <label class="assignment-choice"><input type="checkbox" name="assigned_user_ids[]" value="{{ $executive->id }}" @checked(collect($selectedExecutiveIds)->contains(fn ($id) => (int) $id === $executive->id))><span class="assignment-choice-avatar">{{ strtoupper(substr($executive->name, 0, 1)) }}</span><span><strong>{{ $executive->name }}</strong><small>{{ $executive->email }}</small></span></label>
                    @endforeach
                </div>
            @endif
            @error('assigned_user_ids')<small class="user-field-error">{{ $message }}</small>@enderror
            @error('assigned_user_ids.*')<small class="user-field-error">{{ $message }}</small>@enderror
        </section>
    @else
        <div class="customer-assignment-note"><span class="pending-note-icon">i</span><p>This customer will be assigned to you automatically and appear in your customer list after creation.</p></div>
    @endif

    @if (auth()->user()->role !== 'executive')
    <section class="customer-form-section address-form-section">
        <div class="customer-section-heading"><span class="form-section-icon form-section-icon-amber"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="9" r="2.4" stroke="currentColor" stroke-width="1.6"/></svg></span><div><h2>Addresses</h2><p>Add billing, shipping or other customer addresses.</p></div><button class="button-secondary add-address-button" type="button" data-add-address><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg> Add address</button></div>
        <div class="address-list" data-address-list data-next-index="{{ $nextAddressIndex }}">
            @foreach ($addressValues as $index => $address)
                @include('customers.partials.address-fields', ['index' => $index, 'address' => $address, 'addressNumber' => $loop->iteration])
            @endforeach
        </div>
        <template data-address-template>
            @include('customers.partials.address-fields', ['index' => '__INDEX__', 'address' => null, 'addressNumber' => 'New'])
        </template>
        @error('addresses')<small class="user-field-error">{{ $message }}</small>@enderror
        @error('addresses.*')<small class="user-field-error">{{ $message }}</small>@enderror
    </section>

    <section class="customer-form-section payment-method-form-section">
        <div class="customer-section-heading"><span class="form-section-icon form-section-icon-green"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M3 10h18m-14 5h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span><div><h2>Payment references</h2><p>Store masked details and references from your payment provider.</p></div><button class="button-secondary add-address-button" type="button" data-add-payment-method>Add reference</button></div>
        <p class="payment-safety-note">Enter only the last four digits and a provider reference. Never enter a full card number, CVV, PIN or banking password.</p>
        <div class="address-list" data-payment-method-list data-next-index="{{ $nextPaymentIndex }}">
            @foreach ($paymentValues as $index => $paymentMethod)
                @include('customers.partials.payment-method-fields', ['index' => $index, 'paymentMethod' => $paymentMethod, 'methodNumber' => $loop->iteration])
            @endforeach
        </div>
        <template data-payment-method-template>
            @include('customers.partials.payment-method-fields', ['index' => '__INDEX__', 'paymentMethod' => null, 'methodNumber' => 'New'])
        </template>
        @error('payment_methods')<small class="user-field-error">{{ $message }}</small>@enderror
        @error('payment_methods.*')<small class="user-field-error">{{ $message }}</small>@enderror
    </section>
    @endif

    <section class="customer-form-section customer-reason-section">
        <label class="customer-field"><span>Reason for {{ $mode === 'create' ? 'creating this record' : 'updating this record' }} <b>*</b></span><textarea name="reason" rows="3" maxlength="1000" placeholder="Add a short note for the audit history" required>{{ old('reason') }}</textarea>@error('reason')<small>{{ $message }}</small>@enderror</label>
    </section>
    <div class="customer-form-footer"><p>Customer data and assignment changes are recorded in the audit history.</p><div><a class="button-secondary" href="{{ route('customers.index') }}">Cancel</a><button class="button-primary" type="submit">{{ $mode === 'create' ? 'Create customer' : 'Save changes' }}</button></div></div>
</form>
