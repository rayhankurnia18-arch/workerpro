@extends('layouts.auth')

@section('title', 'Reset Password WorkerPro')

@section('content')
<main class="auth-page">
    <section class="auth-card">
        <div class="auth-logo">🔐</div>

        <h1>Reset Password</h1>

        <p>
            Masukkan email Gmail akun Anda. Link reset password akan dikirim ke email tersebut.
        </p>

        <form method="POST" action="{{ route('forgot.post') }}">
            @csrf

            <input 
                type="email" 
                name="contact" 
                value="{{ old('contact') }}"
                placeholder="Email Gmail"
                required
            >

            <button class="full-btn blue" type="submit">
                Kirim Link Reset
            </button>
        </form>

        <div class="auth-actions">
            <a href="{{ route('login') }}">
                Kembali ke login
            </a>
        </div>
    </section>
</main>
@endsection