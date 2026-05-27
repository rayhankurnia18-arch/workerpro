@extends('layouts.auth')
@section('title', 'Registrasi WorkerPro')
@section('content')

<style>
body.workerpro-modern{
    padding-bottom:0 !important;
    overflow-x:hidden !important;
    background:#f7f1ff !important;
}
.wp-auth-modern-page,
.wp-auth-modern-page *{
    box-sizing:border-box;
}
.wp-auth-modern-page{
    --wp-purple-950:#21064b;
    --wp-purple-900:#2d075f;
    --wp-purple-800:#3f1288;
    --wp-purple-700:#5b21b6;
    --wp-purple-600:#7c2ee8;
    --wp-purple-500:#8b35ff;
    --wp-purple-300:#c7a6ff;
    --wp-lavender:#f6efff;
    --wp-ink:#111827;
    --wp-muted:#6b7280;
    --wp-line:#e7dcff;
    --wp-white:#ffffff;
    width:100%;
    min-height:100vh;
    padding:clamp(18px,4vw,54px) 18px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    color:var(--wp-ink);
    background:
        radial-gradient(circle at 8% 16%, rgba(124,46,232,.16), transparent 28%),
        radial-gradient(circle at 92% 84%, rgba(139,53,255,.20), transparent 26%),
        linear-gradient(135deg,#fbf8ff 0%,#f1e7ff 100%);
    position:relative;
    overflow:hidden;
}
.wp-auth-modern-page::before{
    content:"";
    position:absolute;
    inset:0;
    background-image:radial-gradient(rgba(124,46,232,.13) 1px, transparent 1px);
    background-size:18px 18px;
    pointer-events:none;
    opacity:.55;
}
.wp-auth-modern-shell{
    position:relative;
    z-index:1;
    width:min(1180px,100%);
    display:grid;
    grid-template-columns:minmax(0,1.05fr) minmax(390px,.95fr);
    background:#fff;
    border:1px solid rgba(124,46,232,.10);
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 28px 90px rgba(68,20,129,.16);
}
.wp-auth-hero{
    min-height:690px;
    padding:34px clamp(28px,4vw,52px) 56px;
    color:#fff;
    position:relative;
    overflow:hidden;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    background:
        linear-gradient(90deg,rgba(255,255,255,.045) 1px,transparent 1px),
        linear-gradient(180deg,rgba(255,255,255,.035) 1px,transparent 1px),
        radial-gradient(circle at 76% 34%,rgba(199,166,255,.20),transparent 28%),
        linear-gradient(135deg,var(--wp-purple-950) 0%,var(--wp-purple-800) 50%,var(--wp-purple-600) 100%);
    background-size:64px 64px,64px 64px,auto,auto;
}
.wp-auth-hero::before{
    content:"";
    position:absolute;
    left:-8%;
    right:-8%;
    bottom:-95px;
    height:170px;
    background:#f7f1ff;
    border-radius:50% 50% 0 0 / 58% 58% 0 0;
    transform:rotate(-2deg);
}
.wp-auth-top,
.wp-auth-main,
.wp-auth-stats{
    position:relative;
    z-index:2;
}
.wp-auth-top{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:16px;
}
.wp-auth-brand{
    display:flex;
    align-items:center;
    gap:12px;
    user-select:none;
    pointer-events:none;
}
.wp-auth-brand-mark{
    width:46px;
    height:46px;
    border-radius:15px;
    background:linear-gradient(135deg,#a855f7,#6d28d9);
    display:grid;
    place-items:center;
    color:#fff;
    font-size:20px;
    font-weight:900;
    box-shadow:0 12px 28px rgba(0,0,0,.18);
}
.wp-auth-brand-name{
    display:block;
    font-size:19px;
    font-weight:900;
    line-height:1.1;
}
.wp-auth-brand-sub{
    display:block;
    margin-top:3px;
    font-size:12px;
    color:rgba(255,255,255,.76);
}
.wp-auth-pill-link{
    min-width:92px;
    min-height:42px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    border-radius:999px;
    border:1px solid rgba(255,255,255,.28);
    background:rgba(255,255,255,.12);
    color:#fff;
    font-size:14px;
    font-weight:800;
    backdrop-filter:blur(10px);
    transition:.2s ease;
}
.wp-auth-pill-link:hover{
    transform:translateY(-2px);
    background:rgba(255,255,255,.18);
}
.wp-auth-main{
    margin-top:56px;
}
.wp-auth-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:10px 18px;
    border-radius:999px;
    background:rgba(139,53,255,.66);
    border:1px solid rgba(255,255,255,.18);
    color:#fff;
    font-size:13px;
    font-weight:900;
    letter-spacing:.02em;
    box-shadow:0 14px 28px rgba(0,0,0,.10);
}
.wp-auth-title{
    margin:30px 0 18px;
    max-width:640px;
    font-size:clamp(40px,5vw,64px);
    line-height:.99;
    letter-spacing:-.055em;
    font-weight:950;
}
.wp-auth-title span{
    color:#d8c3ff;
}
.wp-auth-copy{
    max-width:600px;
    margin:0;
    font-size:16px;
    line-height:1.75;
    color:rgba(255,255,255,.88);
}
.wp-auth-stats{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:12px;
    margin-top:38px;
    padding:12px;
    border-radius:22px;
    border:1px solid rgba(255,255,255,.18);
    background:rgba(255,255,255,.10);
    backdrop-filter:blur(12px);
}
.wp-auth-stat-card{
    min-width:0;
    display:grid;
    grid-template-columns:44px 1fr;
    align-items:center;
    gap:12px;
    padding:18px 15px;
    border-radius:16px;
    background:rgba(255,255,255,.10);
}
.wp-auth-stat-icon{
    width:44px;
    height:44px;
    border-radius:50%;
    display:grid;
    place-items:center;
    background:linear-gradient(135deg,#a855f7,#7c2ee8);
    color:#fff;
}
.wp-auth-stat-icon svg,
.wp-auth-stat-icon [data-lucide]{
    width:21px !important;
    height:21px !important;
}
.wp-auth-stat-label{
    display:block;
    font-size:11px;
    color:rgba(255,255,255,.74);
    font-weight:700;
}
.wp-auth-stat-value{
    display:block;
    margin-top:5px;
    font-size:24px;
    line-height:1;
    font-weight:950;
    color:#fff;
}
.wp-auth-stat-note{
    display:block;
    margin-top:6px;
    font-size:11px;
    line-height:1.25;
    color:rgba(255,255,255,.70);
}
.wp-auth-card{
    padding:clamp(34px,4vw,62px) clamp(28px,4.2vw,58px);
    display:flex;
    flex-direction:column;
    justify-content:center;
    background:#fff;
}
.wp-auth-secure{
    width:max-content;
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 14px;
    border-radius:999px;
    background:#f3e8ff;
    border:1px solid #e7d4ff;
    color:var(--wp-purple-700);
    font-size:13px;
    font-weight:900;
}
.wp-auth-secure svg,
.wp-auth-secure [data-lucide]{
    width:16px !important;
    height:16px !important;
}
.wp-auth-card h1{
    margin:28px 0 12px;
    font-size:clamp(34px,4vw,44px);
    line-height:1.05;
    letter-spacing:-.04em;
    color:#111827;
    font-weight:950;
}
.wp-auth-intro{
    max-width:390px;
    margin:0 0 30px;
    color:#6b7280;
    font-size:16px;
    line-height:1.65;
}
.wp-auth-field{
    margin-bottom:18px;
}
.wp-auth-field label{
    display:block;
    margin-bottom:9px;
    color:#111827;
    font-size:14px;
    font-weight:900;
}
.wp-auth-input-wrap{
    position:relative;
    display:flex;
    align-items:center;
}
.wp-auth-input-wrap > i,
.wp-auth-input-wrap > svg{
    position:absolute;
    left:18px;
    width:20px !important;
    height:20px !important;
    color:#9ca3af;
    z-index:2;
}
.wp-auth-input-wrap input{
    width:100%;
    height:58px;
    border:1.5px solid #ded0fb;
    border-radius:16px;
    padding:0 52px;
    background:#fff;
    color:#111827;
    font-size:15px;
    font-weight:700;
    outline:none;
    transition:border-color .18s ease, box-shadow .18s ease;
}
.wp-auth-input-wrap input::placeholder{
    color:#9ca3af;
    font-weight:800;
}
.wp-auth-input-wrap input:focus{
    border-color:#8b35ff;
    box-shadow:0 0 0 5px rgba(139,53,255,.12);
}
.wp-auth-submit{
    width:100%;
    height:60px;
    border:0;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    background:linear-gradient(90deg,#7c2ee8,#9b35ff);
    color:#fff;
    font-size:16px;
    font-weight:950;
    cursor:pointer;
    box-shadow:0 18px 42px rgba(124,46,232,.28);
    transition:.2s ease;
}
.wp-auth-submit:hover{
    transform:translateY(-2px);
    box-shadow:0 22px 50px rgba(124,46,232,.34);
}
.wp-auth-bottom-text{
    margin:24px 0 0;
    text-align:center;
    color:#7b8191;
    font-size:15px;
    font-weight:700;
}
.wp-auth-bottom-text a{
    color:#7c2ee8;
    font-weight:950;
}
.wp-auth-help-card{
    margin-top:22px;
    display:grid;
    grid-template-columns:38px 1fr;
    gap:12px;
    align-items:start;
    padding:14px;
    border-radius:16px;
    background:#faf5ff;
    border:1px solid #eadffc;
    color:#6b7280;
    font-size:13px;
    line-height:1.45;
}
.wp-auth-help-card i,
.wp-auth-help-card svg{
    width:38px !important;
    height:38px !important;
    border-radius:12px;
    padding:9px;
    color:#7c2ee8;
    background:#f3e8ff;
}
@media(max-width:1100px){
    .wp-auth-modern-shell{
        grid-template-columns:minmax(0,1fr) minmax(360px,.86fr);
    }
    .wp-auth-hero{
        padding-left:30px;
        padding-right:30px;
    }
    .wp-auth-title{
        font-size:52px;
    }
    .wp-auth-stat-card{
        grid-template-columns:1fr;
        text-align:center;
        justify-items:center;
    }
}
@media(max-width:860px){
    .wp-auth-modern-page{
        justify-content:flex-start;
        padding:14px;
        overflow-x:hidden;
    }
    .wp-auth-modern-shell{
        width:min(100%,520px);
        display:flex;
        flex-direction:column;
        border-radius:26px;
        overflow:hidden;
    }
    .wp-auth-hero{
        min-height:auto;
        padding:26px 22px 42px;
    }
    .wp-auth-hero::before{
        height:92px;
        bottom:-58px;
    }
    .wp-auth-top{
        align-items:center;
    }
    .wp-auth-brand-mark{
        width:42px;
        height:42px;
        border-radius:14px;
    }
    .wp-auth-pill-link{
        min-width:78px;
        min-height:38px;
        font-size:13px;
    }
    .wp-auth-main{
        margin-top:38px;
    }
    .wp-auth-badge{
        padding:9px 14px;
        font-size:12px;
    }
    .wp-auth-title{
        margin-top:24px;
        font-size:clamp(36px,11vw,52px);
        line-height:1.02;
        max-width:420px;
    }
    .wp-auth-copy{
        max-width:430px;
        font-size:15px;
        line-height:1.65;
    }
    .wp-auth-stats{
        grid-template-columns:1fr;
        margin-top:28px;
        padding:10px;
    }
    .wp-auth-stat-card{
        grid-template-columns:44px 1fr;
        justify-items:stretch;
        text-align:left;
        padding:14px;
    }
    .wp-auth-stat-value{
        font-size:22px;
    }
    .wp-auth-card{
        padding:34px 22px 30px;
    }
    .wp-auth-card h1{
        margin-top:22px;
        font-size:34px;
    }
    .wp-auth-intro{
        font-size:14px;
        margin-bottom:24px;
    }
}
@media(max-width:420px){
    .wp-auth-modern-page{
        padding:10px;
    }
    .wp-auth-modern-shell{
        border-radius:22px;
    }
    .wp-auth-hero{
        padding:22px 16px 36px;
    }
    .wp-auth-brand-name{
        font-size:17px;
    }
    .wp-auth-brand-sub{
        font-size:11px;
    }
    .wp-auth-title{
        font-size:37px;
        letter-spacing:-.045em;
    }
    .wp-auth-card{
        padding:30px 16px 26px;
    }
    .wp-auth-input-wrap input{
        height:54px;
        border-radius:14px;
    }
    .wp-auth-submit{
        height:56px;
        border-radius:14px;
    }
}
</style>

<main class="wp-auth-modern-page wp-register-modern-page">
    <div class="wp-auth-modern-shell">

        <section class="wp-auth-hero" aria-label="WorkerPro">
            <div class="wp-auth-top">
                <div class="wp-auth-brand" aria-label="WorkerPro">
                    <span class="wp-auth-brand-mark">W</span>
                    <span>
                        <span class="wp-auth-brand-name">WorkerPro</span>
                        <span class="wp-auth-brand-sub">Karier &amp; Pelatihan</span>
                    </span>
                </div>
                <a href="{{ route('login') }}" class="wp-auth-pill-link">Login</a>
            </div>

            <div class="wp-auth-main">
                <span class="wp-auth-badge">WORKERPRO INDONESIA</span>
                <h1 class="wp-auth-title">Buat akun, mulai karier lebih <span>produktif.</span></h1>
                <p class="wp-auth-copy">Daftar gratis untuk ikut pelatihan digital, melamar pekerjaan, dan melacak perkembangan karier dalam satu platform WorkerPro.</p>
            </div>

            <div class="wp-auth-stats">
                <div class="wp-auth-stat-card">
                    <span class="wp-auth-stat-icon"><i data-lucide="users"></i></span>
                    <span>
                        <span class="wp-auth-stat-label">Pengguna Aktif</span>
                        <span class="wp-auth-stat-value">50K+</span>
                        <span class="wp-auth-stat-note">Bergabung bersama</span>
                    </span>
                </div>
                <div class="wp-auth-stat-card">
                    <span class="wp-auth-stat-icon"><i data-lucide="graduation-cap"></i></span>
                    <span>
                        <span class="wp-auth-stat-label">Pelatihan</span>
                        <span class="wp-auth-stat-value">200+</span>
                        <span class="wp-auth-stat-note">Skill siap kerja</span>
                    </span>
                </div>
                <div class="wp-auth-stat-card">
                    <span class="wp-auth-stat-icon"><i data-lucide="briefcase"></i></span>
                    <span>
                        <span class="wp-auth-stat-label">Lowongan</span>
                        <span class="wp-auth-stat-value">1.5K+</span>
                        <span class="wp-auth-stat-note">Kesempatan karier</span>
                    </span>
                </div>
            </div>
        </section>
        <section class="wp-auth-card" aria-label="Daftar WorkerPro">
            <span class="wp-auth-secure"><i data-lucide="user-plus"></i> Buat Akun Baru</span>
            <h1>Buat Akun</h1>
            <p class="wp-auth-intro">Lengkapi data berikut untuk mulai belajar dan melamar pekerjaan.</p>
            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <div class="wp-auth-field">
                    <label for="name">Nama lengkap</label>
                    <div class="wp-auth-input-wrap"><i data-lucide="user"></i><input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required></div>
                </div>
                <div class="wp-auth-field">
                    <label for="contact">Email atau nomor HP</label>
                    <div class="wp-auth-input-wrap"><i data-lucide="mail"></i><input id="contact" type="text" name="contact" value="{{ old('contact') }}" placeholder="Email atau nomor HP" required></div>
                </div>
                <div class="wp-auth-field">
                    <label for="password">Password</label>
                    <div class="wp-auth-input-wrap"><i data-lucide="lock"></i><input id="password" type="password" name="password" placeholder="Password" required></div>
                </div>
                <div class="wp-auth-field">
                    <label for="password_confirmation">Konfirmasi password</label>
                    <div class="wp-auth-input-wrap"><i data-lucide="shield-check"></i><input id="password_confirmation" type="password" name="password_confirmation" placeholder="Konfirmasi password" required></div>
                </div>
                <button class="wp-auth-submit" type="submit">Daftar Sekarang <i data-lucide="arrow-right"></i></button>
            </form>
            <p class="wp-auth-bottom-text">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        </section>
    </div>
</main>
@endsection
