@extends('layouts.auth')

@section('title', 'Verifikasi Email WorkerPro')

@section('content')
<main class="auth-page">
    <section class="auth-card">
        <div class="auth-logo">
            <i data-lucide="mail-check"></i>
        </div>

        <h1>Verifikasi Email</h1>

        <p>
            Kami sudah mengirim link aktivasi akun ke email Gmail Anda.
            Silakan buka email tersebut lalu klik link verifikasi.
        </p>

        @if(session('email'))
            <div style="background:#f1f5f9;border:1px solid #dbe3ef;border-radius:12px;padding:12px;margin:14px 0;text-align:center;color:#334155;font-size:14px">
                {{ session('email') }}
            </div>
        @endif

        <form method="POST" action="{{ route('verification.resend') }}">
            @csrf

            <input 
                type="email" 
                name="email" 
                value="{{ old('email', session('email')) }}"
                placeholder="Masukkan Email Gmail"
                required
            >

            <button class="full-btn blue" type="submit">
                Kirim Ulang Link Verifikasi
            </button>
        </form>

        <div class="auth-actions">
            <a href="{{ route('login') }}">
                Kembali ke login
            </a>

            <a href="{{ route('register') }}">
                Buat akun baru
            </a>
        </div>
    </section>
</main>
@endsection