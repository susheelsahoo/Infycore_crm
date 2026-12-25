<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset password · {{ config('app.name', 'Infycore Solutions CRM') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<main class="auth-page">
    <section class="story-panel"><div class="story-top"><a class="brand" href="{{ route('login') }}"><span class="brand-mark">✦</span>{{ config('app.name', 'Infycore Solutions CRM') }}</a></div><div class="story-content"><div class="eyebrow">Here when you need us</div><h1>A secure way<br><span>back in.</span></h1><p class="story-copy">We’ll send a password reset link to the email address connected to your workspace account.</p></div><div class="story-foot"><span>One place for your customer journey</span><span class="foot-trust">Secure workspace</span></div></section>
    <section class="form-panel"><div class="form-inner">
        <a class="brand mobile-brand" href="{{ route('login') }}"><span class="brand-mark">✦</span>{{ config('app.name', 'Infycore Solutions CRM') }}</a>
        <a class="back-link" href="{{ route('login') }}"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M15 10H5m4 4-4-4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg> Back to sign in</a>
        <header class="form-heading"><h2>Reset your password</h2><p>Enter your work email and we’ll send you a link to choose a new password.</p></header>
        @if (session('status'))<div class="auth-alert success" role="status">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="auth-alert" role="alert">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="form-group"><label class="form-label" for="email">Work email</label><input class="form-input" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@company.com" autocomplete="email" required autofocus></div>
            <button class="primary-button" type="submit">Send reset link <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        </form>
        <p class="form-note">If the address matches an account, a reset link will be sent.</p>
    </div></section>
</main>
</body>
</html>
