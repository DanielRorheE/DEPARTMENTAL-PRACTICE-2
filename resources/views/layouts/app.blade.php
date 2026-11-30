<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pickleball Inventory') — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="app-shell">
    <header class="topbar">
        <a class="brand" href="{{ route('equipment.index') }}">
            <span class="brand-mark">P</span>
            <span class="brand-copy">
                <strong>{{ config('app.name', 'Pickleball Inventory') }}</strong>
                <small>Equipment Management</small>
            </span>
        </a>

        <nav class="main-nav" aria-label="Main navigation">
            <a href="{{ route('equipment.index') }}" class="nav-link {{ request()->routeIs('equipment.*') ? 'active' : '' }}">Equipment</a>
            <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">Reports</a>
        </nav>

        <div class="topbar-user">
            <span class="user-chip" title="Signed-in administrator">
                <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="user-details">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Administrator</small>
                </span>
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm">Log out</button>
            </form>
        </div>
    </header>

    <main class="page-wrap">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('status'))
            <div class="alert alert-info" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <strong>Please check the highlighted fields.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        <span>Pickleball Equipment Inventory Management System</span>
        <span>MVC · Laravel · {{ date('Y') }}</span>
    </footer>
</body>
</html>
