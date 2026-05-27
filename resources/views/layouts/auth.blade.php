<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'WorkerPro Auth')</title>

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=4">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=4">
    <link rel="apple-touch-icon" href="{{ asset('workerpro-favicon-192.png') }}?v=4">
    <!-- WorkerPro mobile anti white flash v26: hanya mobile, desktop login tidak diubah -->
    <style id="workerpro-mobile-anti-white-flash-v26">
        @media (max-width: 768px) {
            html,
            body {
                margin: 0;
                min-height: 100%;
                background: #f7f1ff !important;
                background-color: #f7f1ff !important;
            }

            .auth-page,
            .wp-login-page,
            .wp-auth-modern-page {
                min-height: 100vh;
                background: #f7f1ff !important;
                background-color: #f7f1ff !important;
            }
        }
    </style>

<link rel="stylesheet" href="{{ asset('css/workerpro.css') }}?v=wp-v45-toast-visible-fix-20260527">
</head>
<body class="wp-page wp-auth-page wp-alive-page">

    

    <script id="wp-mobile-keyboard-guard-v20">
        (function () {
            var isMobile =
                (window.matchMedia && window.matchMedia('(max-width: 768px)').matches) ||
                ('ontouchstart' in window) ||
                (navigator.maxTouchPoints && navigator.maxTouchPoints > 0);

            if (!isMobile) return;

            window.__wpMobileKeyboardUserInteracted = false;

            function markInteraction() {
                window.__wpMobileKeyboardUserInteracted = true;
            }

            ['touchstart', 'pointerdown', 'mousedown', 'keydown'].forEach(function (eventName) {
                document.addEventListener(eventName, markInteraction, {
                    capture: true,
                    passive: true
                });
            });

            function isTextField(el) {
                if (!el || !el.tagName) return false;
                var tag = el.tagName.toUpperCase();
                if (tag === 'TEXTAREA' || tag === 'SELECT') return true;
                if (tag !== 'INPUT') return false;
                var type = (el.getAttribute('type') || 'text').toLowerCase();
                return ['text', 'email', 'password', 'search', 'tel', 'url', 'number'].indexOf(type) !== -1;
            }

            document.addEventListener('focusin', function (event) {
                if (window.__wpMobileKeyboardUserInteracted) return;
                if (!isTextField(event.target)) return;

                setTimeout(function () {
                    if (!window.__wpMobileKeyboardUserInteracted && document.activeElement === event.target) {
                        event.target.blur();
                    }
                }, 0);
            }, true);
        })();
    </script>

@if(session('success'))
        <div class="flash success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="flash error">{{ $errors->first() }}</div>
    @endif

    @yield('content')

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>

    <script src="{{ asset('js/workerpro.js') }}?v=wp-v45-toast-visible-fix-20260527"></script>
</body>
</html>