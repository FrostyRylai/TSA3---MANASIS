<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tasks for Today') | TSA3</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>

    <div class="page-shell">
        <header class="site-header">
            <h1>Tasks for Today Management System</h1>
        </header>

        <nav class="site-nav" aria-label="Main navigation">
            <a href="{{ route('welcome') }}" @if(request()->routeIs('welcome')) aria-current="page" @endif>Today's Tasks</a>
            <a href="{{ route('tasks.index') }}" @if(request()->routeIs('tasks.index')) aria-current="page" @endif>All Tasks</a>
            <a href="{{ route('profile') }}" @if(request()->routeIs('profile')) aria-current="page" @endif>Profile</a>
            <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About</a>
        </nav>

        <main id="main-content">
            @yield('content')
        </main>
    </div>
</body>
</html>
