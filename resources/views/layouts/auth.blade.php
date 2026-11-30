<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administrator Login') — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-shell">
    <div class="auth-card">
        <aside class="auth-showcase">
            <a class="brand brand-light" href="{{ route('login') }}">
                <span class="brand-mark">P</span>
                <span class="brand-copy">
                    <strong>{{ config('app.name', 'Pickleball Inventory') }}</strong>
                    <small>Equipment Management</small>
                </span>
            </a>

            <div class="showcase-copy">
                <span class="eyebrow">Admin workspace</span>
                <h1>Every paddle, ball, net and accessory in one place.</h1>
                <p>Manage inventory records, check availability, and generate filtered reports for the equipment you actually stock.</p>
            </div>

            <ul class="showcase-list">
                <li>Secure email or username login</li>
                <li>Complete equipment CRUD with validation</li>
                <li>Filtered reports with PDF &amp; Excel export</li>
            </ul>

            <p class="showcase-note">Inventory records only — no rentals, sales, court bookings, or player transactions.</p>
        </aside>

        <section class="auth-panel">
            @if (session('status'))
                <div class="alert alert-info" role="status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </section>
    </div>
</body>
</html>
