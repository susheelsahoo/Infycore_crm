<form class="user-form-card" method="POST" action="{{ $mode === 'create' ? route('users.store') : route('users.update', $user) }}">
    @csrf
    @if ($mode === 'edit') @method('PUT') @endif
    <div class="user-form-heading"><span class="form-section-icon"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.7"/><path d="M3.5 19c.4-3.1 2.3-4.8 5.5-4.8s5.1 1.7 5.5 4.8M17 8v6m-3-3h6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span><div><h2>Account details</h2><p>All fields marked with an asterisk are required.</p></div></div>
    <div class="user-form-grid">
        <div class="user-form-field">
            <label for="name">Full name <span>*</span></label>
            <input id="name" name="name" value="{{ old('name', $user?->name) }}" maxlength="255" autocomplete="name" required @if ($errors->has('name')) aria-invalid="true" @endif>
            @error('name')<small class="user-field-error">{{ $message }}</small>@enderror
        </div>
        <div class="user-form-field">
            <label for="email">Work email <span>*</span></label>
            <input id="email" name="email" type="email" value="{{ old('email', $user?->email) }}" maxlength="255" autocomplete="email" required @if ($errors->has('email')) aria-invalid="true" @endif>
            @error('email')<small class="user-field-error">{{ $message }}</small>@enderror
        </div>
        <div class="user-form-field">
            <label for="role">Role <span>*</span></label>
            @if ($mode === 'edit' && auth()->id() === $user->id)
                <input type="hidden" name="role" value="{{ $user->role }}">
                <div class="read-only-field">{{ ucfirst($user->role) }} <span class="read-only-hint">Your own admin role is protected</span></div>
            @else
                <select id="role" name="role" data-role-select required>
                    @foreach (['admin' => 'Admin', 'manager' => 'Manager', 'executive' => 'Executive'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', $user?->role ?? 'executive') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            @endif
            @error('role')<small class="user-field-error">{{ $message }}</small>@enderror
        </div>
        <div class="user-form-field" data-manager-field @if (old('role', $user?->role ?? 'executive') !== 'executive') hidden @endif>
            <label for="manager_id">Manager</label>
            <select id="manager_id" name="manager_id" data-manager-select>
                <option value="">No manager assigned</option>
                @foreach ($managers as $manager)
                    <option value="{{ $manager->id }}" @selected((string) old('manager_id', $user?->manager_id) === (string) $manager->id)>{{ $manager->name }}</option>
                @endforeach
            </select>
            @error('manager_id')<small class="user-field-error">{{ $message }}</small>@enderror
        </div>
        @if ($mode === 'edit')
            <div class="user-form-field">
                <label for="is_active">Account status <span>*</span></label>
                @if (auth()->id() === $user->id)
                    <input type="hidden" name="is_active" value="1">
                    <div class="read-only-field">Active <span class="read-only-hint">You cannot deactivate your own account</span></div>
                @else
                    <select id="is_active" name="is_active" required>
                        <option value="1" @selected((string) old('is_active', $user->is_active ? '1' : '0') === '1')>Active</option>
                        <option value="0" @selected((string) old('is_active', $user->is_active ? '1' : '0') === '0')>Inactive</option>
                    </select>
                @endif
                @error('is_active')<small class="user-field-error">{{ $message }}</small>@enderror
            </div>
        @endif
        <div class="user-form-field form-field-full">
            <label for="reason">Reason for {{ $mode === 'create' ? 'account creation' : 'change' }} <span>*</span></label>
            <textarea id="reason" name="reason" rows="3" maxlength="1000" placeholder="Add a short note for the audit history" required>{{ old('reason') }}</textarea>
            @error('reason')<small class="user-field-error">{{ $message }}</small>@enderror
        </div>
        @if ($errors->has('is_active') || $errors->has('role'))
            <div class="form-field-full"><div class="module-alert module-alert-error" role="alert">{{ $errors->first('is_active') ?: $errors->first('role') }}</div></div>
        @endif
    </div>
    <div class="user-form-footer">
        <p>{{ $mode === 'create' ? 'A random temporary credential is generated. The user will receive a password setup link.' : 'Changes are recorded in the audit history. User accounts are not deleted.' }}</p>
        <div><a class="button-secondary" href="{{ route('users.index') }}">Cancel</a><button class="button-primary" type="submit">{{ $mode === 'create' ? 'Create account' : 'Save changes' }}</button></div>
    </div>
</form>
