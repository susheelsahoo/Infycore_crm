<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Choose a new password · {{ config('app.name', 'Infycore Solutions CRM') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<main class="auth-page">
    <section class="story-panel"><div class="story-top"><a class="brand" href="{{ route('login') }}"><span class="brand-mark">✦</span>{{ config('app.name', 'Infycore Solutions CRM') }}</a></div><div class="story-content"><div class="eyebrow">Account security</div><h1>Make it yours.<br><span>Keep it safe.</span></h1><p class="story-copy">Choose a strong password that you haven’t used for another account.</p></div><div class="story-foot"><span>One place for your customer journey</span><span class="foot-trust">Secure workspace</span></div></section>
    <section class="form-panel"><div class="form-inner">
        <a class="brand mobile-brand" href="{{ route('login') }}"><span class="brand-mark">✦</span>{{ config('app.name', 'Infycore Solutions CRM') }}</a>
        <a class="back-link" href="{{ route('login') }}"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M15 10H5m4 4-4-4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> Back to sign in</a>
        <header class="form-heading"><h2>Choose a new password</h2><p>Use at least 12 characters, including uppercase, lowercase and a number.</p></header>
        @if ($errors->any())<div class="auth-alert" role="alert">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="form-group"><label class="form-label" for="email">Work email</label><input class="form-input" id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required autofocus></div>
            <div class="form-group"><label class="form-label" for="password">New password</label><input class="form-input" id="password" name="password" type="password" autocomplete="new-password" required></div>
            <div class="form-group"><label class="form-label" for="password_confirmation">Confirm new password</label><input class="form-input" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
            <button class="primary-button" type="submit">Update password <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        </form>
    </div></section>
</main>
</body>
</html>
