<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Auth Playground')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, sans-serif; background: #f4f5f7; color: #222; }
        nav { background: #2d3748; padding: 12px 24px; display: flex; gap: 16px; align-items: center; }
        nav a, nav span { color: #fff; text-decoration: none; }
        nav .brand { font-weight: bold; margin-right: auto; }
        nav form { margin: 0; }
        nav button { background: none; border: 1px solid #fff; color: #fff; padding: 4px 10px; border-radius: 4px; cursor: pointer; }
        main { max-width: 480px; margin: 40px auto; background: #fff; padding: 24px 32px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,.1); }
        label { display: block; margin-top: 14px; font-weight: 600; }
        input { width: 100%; padding: 8px; margin-top: 4px; border: 1px solid #ccc; border-radius: 4px; }
        input.invalid { border-color: #c53030; }
        .error { color: #c53030; font-size: .9em; margin-top: 4px; }
        .status { background: #e6fffa; border: 1px solid #38b2ac; padding: 10px; border-radius: 4px; margin-bottom: 16px; }
        main:has(table) { max-width: 760px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #e2e8f0; }
        td form { margin: 0; }
        button.small { padding: 4px 10px; border: 1px solid #2b6cb0; background: #fff; color: #2b6cb0; border-radius: 4px; cursor: pointer; }
        .badge { padding: 2px 8px; border-radius: 10px; background: #e2e8f0; font-size: .85em; }
        .badge-admin { background: #fed7d7; color: #9b2c2c; }
        h2 { font-size: 1.1em; margin-top: 24px; }
        .muted { color: #555; font-size: .95em; }
        code { background: #edf2f7; padding: 1px 4px; border-radius: 3px; }
        button.primary { margin-top: 20px; width: 100%; padding: 10px; background: #2b6cb0; color: #fff; border: 0; border-radius: 4px; cursor: pointer; font-size: 1em; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ url('/') }}" class="brand">Auth Playground</a>

        {{-- @guest / @auth are Blade shortcuts for "is anyone logged in?" (like sec:authorize="isAnonymous()" in Thymeleaf) --}}
        @guest
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endguest

        @auth
            <a href="{{ route('home') }}">Home</a>
            <span>{{ auth()->user()->name }}</span>
            {{-- Uses the Gate: the link only shows if 'access-admin' says yes (like sec:authorize="hasRole('ADMIN')") --}}
            @can('access-admin')
                <a href="{{ route('admin') }}">Admin</a>
            @endcan
            {{-- Logout is a POST form (with CSRF), so a link on another site can't log you out --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
    </nav>

    <main>
        {{-- One-time "flash" message stored in the session by a redirect()->with('status', ...) --}}
        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
