<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Workspace · {{ config('app.name', 'Northstar CRM') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-shell">
    <nav class="dashboard-nav">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 17.5 10.2 6.5l3.1 6.1 2-3.8L19 17.5" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 20h16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>{{ config('app.name', 'Northstar') }}</a>
        <div class="user-actions"><span class="avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span><span>{{ auth()->user()->name }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Sign out</button></form></div>
    </nav>
    <main class="dashboard-main">
        <div class="eyebrow">{{ ucfirst(auth()->user()->role) }} workspace</div>
        <h1>Welcome back, {{ auth()->user()->name }}.</h1>
        <p>Your workspace is ready. Your CRM tools will appear here as modules are added.</p>
        <section class="welcome-card"><strong>You're signed in securely.</strong><p>Next up: customer records, team activity and payment workflows.</p></section>
    </main>
</body>
</html>
