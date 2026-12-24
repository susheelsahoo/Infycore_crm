<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4f6fa">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Workspace') · {{ config('app.name', 'International Support CRM') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-shell">
    @include('layouts.partials.sidebar')
    <button class="sidebar-backdrop" type="button" data-sidebar-close aria-label="Close navigation"></button>

    <div class="app-main">
        @include('layouts.partials.header')
        <main class="page-content">
            @yield('content')
        </main>
    </div>
</body>
</html>
