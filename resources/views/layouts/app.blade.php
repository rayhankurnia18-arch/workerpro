<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'WorkerPro')</title>

    <!-- CSS WorkerPro sudah termasuk animasi -->
    <link rel="stylesheet" href="{{ asset('css/workerpro.css') }}?v=wp-v57-final-navbar-profile-ai-20260529">
    @stack('head')
    
    <script id="wp-mobile-no-white-blink-prep-v22">
        document.documentElement.classList.add('wp-mobile-anim-prep');
    </script>

    <style id="wp-mobile-no-white-blink-critical-v22">
        html,body{background:#f6f7f9!important;}
        body.wp-auth-page,body:has(.wp-login-page),body:has(.wp-auth-modern-page){background:#f7f1ff!important;}
        .wp-magic-loader,.wp-premium-loader,.wp-loader-overlay,.wp-page-transition,.wp-final-page-transition,.wp-v2-page-transition,.wp-projectuas-transition{display:none!important;opacity:0!important;visibility:hidden!important;pointer-events:none!important;}
        body.wp-alive-page{animation:none!important;opacity:1!important;transform:none!important;filter:none!important;}

        @media(max-width:768px){
            html,body{overflow-x:hidden!important;transform:none!important;filter:none!important;}

            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .top-blue,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .wp-login-page,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .wp-login-shell,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .wp-login-hero,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .auth-page,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page main,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .page{
                opacity:1!important;
                visibility:visible!important;
                transform:none!important;
                filter:none!important;
            }

            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .hero-card,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .stat,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .feature-card,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .why-card,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .module-card,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .job-card,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .benefit-card,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .card,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .wp-login-card,
            html.wp-mobile-anim-prep:not(.wp-mobile-anim-ready) body.wp-alive-page .auth-card{
                opacity:0!important;
                transform:translate3d(0,10px,0)!important;
                filter:none!important;
            }
        }
    </style>
</head>

<body class="wp-page wp-alive-page">

    @if(session('success'))
        <div class="flash success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="flash error">{{ session('error') }}</div>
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
                <i data-lucide="home"></i>
            </span>
            <span>Beranda</span>
        </a>

        <a 
            href="{{ route('courses.assessment') }}" 
            class="nav-item {{ request()->routeIs('courses.*') ? 'active' : '' }}"
        >
            <span class="nav-icon">
                <i data-lucide="graduation-cap"></i>
            </span>
            <span>Pelatihan</span>
        </a>

        <a 
            href="{{ route('jobs.index') }}" 
            class="nav-item {{ request()->routeIs('jobs.*') ? 'active' : '' }}"
        >
            <span class="nav-icon">
                <i data-lucide="briefcase"></i>
            </span>
            <span>Kerja</span>
        </a>

        <a 
            href="{{ route('benefits.index') }}" 
            class="nav-item {{ request()->routeIs('benefits.*') || request()->routeIs('jaminan.*') ? 'active' : '' }}"
        >
            <span class="nav-icon">
                <i data-lucide="shield"></i>
            </span>
            <span>Jaminan</span>
        </a>

        <a 
            href="{{ route('profile.show') }}" 
            class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}"
        >
            <span class="nav-icon">
                <i data-lucide="user"></i>
            </span>
            <span>Profil</span>
        </a>

        <a 
            href="{{ route('ai.chat') }}" 
            class="nav-item {{ request()->routeIs('ai.*') ? 'active' : '' }}"
        >
            <span class="nav-icon">
                <i data-lucide="bot"></i>
            </span>
            <span>AI</span>
        </a>
    </nav>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>

    <!-- JS WorkerPro animasi sudah ditambahkan tanpa mengubah script lama -->
    <script src="{{ asset('js/workerpro.js') }}?v=wp-v57-final-navbar-profile-ai-20260529"></script>
</body>
</html>