@php
    $value = fn (string $key, mixed $default = ''): mixed => is_array($address)
        ? ($address[$key] ?? $default)
        : ($address?->{$key} ?? $default);
@endphp
<fieldset class="address-row" data-address-row>
    <div class="address-row-heading"><strong>Address <span data-address-number>{{ $addressNumber }}</span></strong><button class="address-remove-button" type="button" data-remove-address>Remove</button></div>
    @if ($value('id'))<input type="hidden" name="addresses[{{ $index }}][id]" value="{{ $value('id') }}">@endif
    <div class="customer-address-grid">
        <label class="customer-field"><span>Address type</span><select name="addresses[{{ $index }}][type]" required>@foreach (['billing' => 'Billing', 'shipping' => 'Shipping', 'other' => 'Other'] as $type => $label)<option value="{{ $type }}" @selected($value('type', 'other') === $type)>{{ $label }}</option>@endforeach</select></label>
        <label class="customer-field"><span>Address line 1 <b>*</b></span><input name="addresses[{{ $index }}][line1]" value="{{ $value('line1') }}" maxlength="255" required></label>
        <label class="customer-field"><span>Address line 2</span><input name="addresses[{{ $index }}][line2]" value="{{ $value('line2') }}" maxlength="255"></label>
        <label class="customer-field"><span>City <b>*</b></span><input name="addresses[{{ $index }}][city]" value="{{ $value('city') }}" maxlength="100" required></label>
        <label class="customer-field"><span>State / province</span><input name="addresses[{{ $index }}][state]" value="{{ $value('state') }}" maxlength="100"></label>
        <label class="customer-field"><span>Postal code</span><input name="addresses[{{ $index }}][postal_code]" value="{{ $value('postal_code') }}" maxlength="32"></label>
        <label class="customer-field"><span>Country <b>*</b></span><input name="addresses[{{ $index }}][country]" value="{{ $value('country') }}" maxlength="100" required></label>
        <label class="address-default-check"><input type="checkbox" name="addresses[{{ $index }}][is_default]" value="1" data-default-address @checked((bool) $value('is_default'))> Default address</label>
    </div>
    @if ($errors->has("addresses.$index.*"))<div class="user-field-error">{{ $errors->first("addresses.$index.*") }}</div>@endif
</fieldset>
