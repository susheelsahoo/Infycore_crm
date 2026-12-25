<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#123b30">
    <title>Sign in · {{ config('app.name', 'Infycore Solutions CRM') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<main class="auth-page">
    <section class="story-panel" aria-label="Infycore Solutions CRM overview">
        <div class="story-top">
            <a class="brand" href="{{ route('login') }}" aria-label="Infycore Solutions CRM home">
                <span class="brand-mark"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 17.5 10.2 6.5l3.1 6.1 2-3.8L19 17.5" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 20h16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                {{ config('app.name', 'Infycore Solutions CRM') }}
            </a>
        </div>
        <div class="story-content">
            <div class="eyebrow">Your business, in sync</div>
            <h1>Every relationship.<br><span>Moving forward.</span></h1>
            <p class="story-copy">A clearer view of your customers, your team and the work that brings them together.</p>
            <div class="insight-card" aria-hidden="true">
                <div class="insight-header"><span>Team performance</span><span class="live-pill">Live overview</span></div>
                <div class="insight-metric"><strong>Growing together</strong><span class="trend">↗ &nbsp;On track</span></div>
                <div class="chart"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
            </div>
        </div>
        <div class="story-foot">
            <span>One place for your customer journey</span>
            <span class="foot-trust"><span class="shield-icon"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2.5 16 5v4.4c0 3.7-2.5 6.5-6 8.1-3.5-1.6-6-4.4-6-8.1V5l6-2.5Z" stroke="currentColor" stroke-width="1.5"/><path d="m7.5 9.9 1.6 1.6 3.5-3.7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span> Secure workspace</span>
        </div>
    </section>

    <section class="form-panel">
        <div class="form-inner">
            <a class="brand mobile-brand" href="{{ route('login') }}">
                <span class="brand-mark"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 17.5 10.2 6.5l3.1 6.1 2-3.8L19 17.5" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 20h16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                {{ config('app.name', 'Infycore Solutions CRM') }}
            </a>
            <header class="form-heading">
                <h2>Welcome back</h2>
                <p>Sign in to your workspace to pick up where you left off.</p>
            </header>

            @if (session('status'))
                <div class="auth-alert success" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="auth-alert" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Work email</label>
                    <input class="form-input" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@company.com" autocomplete="username" required autofocus @if ($errors->has('email')) aria-invalid="true" @endif>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <input class="form-input password-input" id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required>
                        <button class="toggle-password" type="button" data-toggle-password="password" aria-label="Show password" aria-pressed="false">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2.5 12s3.4-6.3 9.5-6.3 9.5 6.3 9.5 6.3-3.4 6.3-9.5 6.3S2.5 12 2.5 12Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="2.7" stroke="currentColor" stroke-width="1.7"/></svg>
                        </button>
                    </div>
                </div>
                <div class="form-options">
                    <label class="remember"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
                    <a class="text-link" href="{{ route('password.request') }}">Forgot password?</a>
                </div>
                <button class="primary-button" type="submit">Sign in <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 10h11m-4-4 4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            </form>
            <p class="form-note"><svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><rect x="4.5" y="8.5" width="11" height="8" rx="1.7" stroke="currentColor" stroke-width="1.4"/><path d="M7 8.5V6a3 3 0 0 1 6 0v2.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg> Your information is protected with secure encryption</p>
        </div>
    </section>
</main>
</body>
</html>
