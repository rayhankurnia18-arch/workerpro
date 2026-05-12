@extends('layouts.auth')
@section('title', 'Registrasi WorkerPro')
@section('content')
<main class="auth-page">
    <section class="auth-card">
        <div class="auth-logo">🎓</div>
        <h1>Buat Akun</h1>
        <p>Daftar untuk mulai belajar dan melamar pekerjaan.</p>
        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required>
            <input type="text" name="contact" value="{{ old('contact') }}" placeholder="Email atau nomor HP" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="password_confirmation" placeholder="Konfirmasi password" required>
            <button class="full-btn blue" type="submit">Daftar</button>
        </form>
        <div class="auth-actions"><a href="{{ route('login') }}">Sudah punya akun? Login</a></div>
    </section>
</main>
@endsection
