@extends('layouts.auth')

@section('title', 'Login WorkerPro')

@section('content')
<main class="auth-page">
    <section class="auth-card">
        <div class="auth-logo">🎓</div>

        <h1>WorkerPro</h1>

        <p>
            Masuk untuk melanjutkan pelatihan AI, pekerjaan, dan sertifikat.
        </p>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <input 
                type="email" 
                name="login" 
                value="{{ old('login') }}" 
                placeholder="Email Gmail"
                required
            >

            <input 
                type="password" 
                name="password" 
                placeholder="Password"
                required
            >

            <button class="full-btn blue" type="submit">
                Masuk
            </button>
        </form>

        <a href="{{ url('/auth/google') }}" class="full-btn google-login-btn">
            <span class="google-icon">G</span>
            Masuk dengan Google
        </a>

        <div class="auth-actions">
            <a href="{{ route('register') }}">
                Buat akun
            </a>

            <a href="{{ route('forgot') }}">
                Lupa password?
            </a>
        </div>
    </section>
</main>
@endsection