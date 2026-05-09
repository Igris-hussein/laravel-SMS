<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Management System')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('head')
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">
            <a href="{{ route('home') }}" style="color: inherit; text-decoration: none;">SMS Platform</a>
        </div>
        <div class="nav-links">
            <button type="button" id="theme-toggle" class="btn" style="background:transparent; border:none; font-size:1.5rem; padding:0; cursor:pointer;">🌙</button>
            <a href="{{ route('home') }}" class="nav-link">Home</a>
            @auth
                <span style="color: var(--text-muted); font-weight: 500;">Welcome, {{ auth()->user()->first_name }}{{ auth()->user()->isAdmin() ? ' (Admin)' : '' }}</span>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                @else
                    <a href="{{ route('profile') }}" class="nav-link">Profile</a>
                @endif
                <form action="{{ route('logout') }}" method="POST" style="display: inline; margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-outline" style="padding: 0.4rem 1rem;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
            @endauth
        </div>
    </nav>

    @if(session('success'))
        <div class="container" style="margin-top: 1rem;">
            <div style="background: #D1FAE5; color: #065F46; padding: 0.75rem 1rem; border-radius: var(--radius);">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="container" style="margin-top: 1rem;">
            <div style="background: #FEE2E2; color: #B91C1C; padding: 0.75rem 1rem; border-radius: var(--radius);">{{ session('error') }}</div>
        </div>
    @endif

    @yield('content')

    @hasSection('footer')
        @yield('footer')
    @else
        <footer>
            <p>&copy; {{ date('Y') }} Student Management System. All rights reserved.</p>
        </footer>
    @endif

    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>
</html>
