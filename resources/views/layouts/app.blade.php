<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'WorkerPro')</title>
    <link rel="stylesheet" href="{{ asset('css/workerpro.css') }}">
</head>
<body>
    @if(session('success'))
        <div class="flash success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="flash error">{{ $errors->first() }}</div>
    @endif

    @yield('content')

    <nav class="bottom-nav">
        <a 
            href="{{ route('dashboard') }}" 
            class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"
        >
            <span class="nav-icon">
                <span class="icon icon-home current-line"></span>
            </span>
            <span>Beranda</span>
        </a>

        <a 
            href="{{ route('courses.assessment') }}" 
            class="nav-item {{ request()->routeIs('courses.*') ? 'active' : '' }}"
        >
            <span class="nav-icon">
                <span class="icon icon-cap current-line"></span>
            </span>
            <span>Pelatihan</span>
        </a>

        <a 
            href="{{ route('jobs.index') }}" 
            class="nav-item {{ request()->routeIs('jobs.*') ? 'active' : '' }}"
        >
            <span class="nav-icon">
                <span class="icon icon-briefcase current-line"></span>
            </span>
            <span>Kerja</span>
        </a>

        <a 
            href="{{ route('benefits.index') }}" 
            class="nav-item {{ request()->routeIs('benefits.*') ? 'active' : '' }}"
        >
            <span class="nav-icon">
                <span class="icon icon-shield current-line"></span>
            </span>
            <span>Jaminan</span>
        </a>

        <a 
            href="{{ route('profile.show') }}" 
            class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}"
        >
            <span class="nav-icon">
                <span class="icon icon-user current-line"></span>
            </span>
            <span>Profil</span>
        </a>
    </nav>

    <div class="floating-logo">
        Created with Laravel
    </div>

    <script src="{{ asset('js/workerpro.js') }}"></script>
</body>
</html>