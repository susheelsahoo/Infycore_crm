@php
    $value = fn (string $key, mixed $default = ''): mixed => is_array($paymentMethod)
        ? ($paymentMethod[$key] ?? $default)
        : ($paymentMethod?->{$key} ?? $default);
@endphp
<fieldset class="address-row payment-method-row" data-payment-method-row>
    <div class="address-row-heading"><strong>Reference <span data-payment-method-number>{{ $methodNumber }}</span></strong><button class="address-remove-button" type="button" data-remove-payment-method>Remove</button></div>
    @if ($value('id'))<input type="hidden" name="payment_methods[{{ $index }}][id]" value="{{ $value('id') }}">@endif
    <div class="customer-address-grid">
        <label class="customer-field"><span>Method</span><select name="payment_methods[{{ $index }}][type]" required>@foreach (['card' => 'Card', 'bank' => 'Bank', 'wallet' => 'Wallet', 'other' => 'Other'] as $type => $label)<option value="{{ $type }}" @selected($value('type', 'card') === $type)>{{ $label }}</option>@endforeach</select></label>
        <label class="customer-field"><span>Brand / provider</span><input name="payment_methods[{{ $index }}][brand]" value="{{ $value('brand') }}" maxlength="50" placeholder="Visa, bank name, wallet"></label>
        <label class="customer-field"><span>Last four digits</span><input name="payment_methods[{{ $index }}][last_four]" value="{{ $value('last_four') }}" maxlength="4" inputmode="numeric" pattern="[0-9]{4}" autocomplete="off" placeholder="••••"></label>
        <label class="customer-field"><span>External provider reference</span><input name="payment_methods[{{ $index }}][provider_reference]" value="{{ $value('provider_reference') }}" maxlength="255" autocomplete="off"></label>
    </div>
</fieldset>
