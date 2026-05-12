@extends('layouts.auth')

@section('title', 'Buat Password Baru')

@section('content')
<div class="auth-card">
    <div class="auth-logo">🔐</div>

    <h1>Password Baru</h1>

    <p>
        Buat password baru untuk akun WorkerPro Anda.
    </p>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="email" value="{{ $email }}">
        <input type="hidden" name="token" value="{{ $token }}">

        <input 
            type="password" 
            name="password" 
            placeholder="Password baru"
            required
        >

        <input 
            type="password" 
            name="password_confirmation" 
            placeholder="Konfirmasi password baru"
            required
        >

        <button class="full-btn blue" type="submit">
            Simpan Password Baru
        </button>
    </form>

    <div class="auth-actions">
        <a href="{{ route('login') }}">Kembali ke login</a>
    </div>
</div>
@endsection