<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TaskBoard')</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 760px; margin: 2rem auto; padding: 0 1rem; }
        nav { display: flex; gap: 1rem; align-items: center; margin-bottom: 1.5rem; }
        .error { color: #b00020; }
        .status { color: #0a6b2d; }
        li.sub { margin-left: 1.5rem; }
    </style>
</head>
<body>
    <nav>
        <strong>TaskBoard</strong>
        @auth
            <a href="{{ route('projects.index') }}">Projects</a>
            @can('see-admin-report')
                <a href="{{ route('admin.report') }}">Report</a>
            @endcan
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Log out ({{ auth()->user()->name }})</button>
            </form>
        @endauth
    </nav>

    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <ul class="error">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif

    @yield('content')
</body>
</html>
