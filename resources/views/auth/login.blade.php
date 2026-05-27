@extends('layouts.auth')

@section('title', 'Login WorkerPro')

@section('content')
<style>
/* =========================================================
   WORKERPRO LOGIN RESPONSIVE FIX - STYLE GAMBAR 2
   Style ini sengaja ada di login.blade.php agar tetap kebaca
   walaupun cache CSS hosting belum refresh.
   ========================================================= */
body:has(.wp-login-page){
    padding-bottom:0 !important;
    overflow-x:hidden !important;
    background:#f7f1ff !important;
}

.wp-login-page,
.wp-login-page *{
    box-sizing:border-box;
}

.wp-login-page{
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
    padding:clamp(20px,4vw,56px) 18px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:22px;
    color:var(--wp-ink);
    background:
        radial-gradient(circle at 8% 16%, rgba(124,46,232,.16), transparent 28%),
        radial-gradient(circle at 92% 84%, rgba(139,53,255,.20), transparent 26%),
        linear-gradient(135deg,#fbf8ff 0%,#f1e7ff 100%);
    position:relative;
    overflow:hidden;
}

.wp-login-page::before{
    content:"";
    position:absolute;
    inset:0;
    background-image:radial-gradient(rgba(124,46,232,.13) 1px, transparent 1px);
    background-size:18px 18px;
    pointer-events:none;
    opacity:.55;
}

.wp-login-shell{
    position:relative;
    z-index:1;
    width:min(1180px,100%);
    min-height:min(760px,calc(100vh - 120px));
    display:grid;
    grid-template-columns:minmax(0,1.18fr) minmax(390px,.82fr);
    background:var(--wp-white);
    border:1px solid rgba(124,46,232,.10);
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 28px 90px rgba(68,20,129,.16);
}

.wp-login-hero{
    min-width:0;
    min-height:680px;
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

.wp-login-hero::before{
    content:"";
    position:absolute;
    left:-8%;
    right:-8%;
    bottom:-95px;
    height:170px;
    background:#f7f1ff;
    border-radius:50% 50% 0 0 / 58% 58% 0 0;
    transform:rotate(-2deg);
    opacity:1;
}

.wp-login-hero::after{
    content:"";
    position:absolute;
    inset:auto -70px 82px auto;
    width:520px;
    height:520px;
    border:1px solid rgba(255,255,255,.08);
    border-radius:50%;
    box-shadow:0 0 0 80px rgba(255,255,255,.028), 0 0 0 170px rgba(255,255,255,.022);
    pointer-events:none;
}

.wp-hero-top,
.wp-hero-main,
.wp-hero-stats{
    position:relative;
    z-index:2;
}

.wp-hero-top{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:16px;
}

.wp-brand{
    display:flex;
    align-items:center;
    gap:12px;
}

.wp-brand-mark{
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

.wp-brand-name{
    display:block;
    font-size:19px;
    font-weight:900;
    line-height:1.1;
}

.wp-brand-sub{
    display:block;
    margin-top:3px;
    font-size:12px;
    color:rgba(255,255,255,.76);
}

.wp-register-pill{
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

.wp-register-pill:hover{
    transform:translateY(-2px);
    background:rgba(255,255,255,.18);
}

.wp-hero-main{
    margin-top:56px;
}

.wp-badge{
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

.wp-hero-title{
    margin:30px 0 18px;
    max-width:660px;
    font-size:clamp(42px,5.4vw,68px);
    line-height:.98;
    letter-spacing:-.055em;
    font-weight:950;
}

.wp-hero-title span{
    color:#d8c3ff;
}

.wp-hero-copy{
    max-width:620px;
    margin:0;
    font-size:16px;
    line-height:1.75;
    color:rgba(255,255,255,.88);
}

.wp-hero-stats{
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

.wp-stat-card{
    min-width:0;
    display:grid;
    grid-template-columns:44px 1fr;
    align-items:center;
    gap:12px;
    padding:18px 15px;
    border-radius:16px;
    background:rgba(255,255,255,.10);
}

.wp-stat-icon{
    width:44px;
    height:44px;
    border-radius:50%;
    display:grid;
    place-items:center;
    background:linear-gradient(135deg,#a855f7,#7c2ee8);
    color:#fff;
    flex:0 0 auto;
}

.wp-stat-icon svg,
.wp-stat-icon [data-lucide]{
    width:21px !important;
    height:21px !important;
}

.wp-stat-label{
    display:block;
    font-size:11px;
    color:rgba(255,255,255,.74);
    font-weight:700;
}

.wp-stat-value{
    display:block;
    margin-top:5px;
    font-size:24px;
    line-height:1;
    font-weight:950;
    color:#fff;
}

.wp-stat-note{
    display:block;
    margin-top:6px;
    font-size:11px;
    line-height:1.25;
    color:rgba(255,255,255,.70);
}

.wp-login-card{
    min-width:0;
    padding:clamp(34px,4vw,62px) clamp(28px,4.2vw,58px);
    display:flex;
    flex-direction:column;
    justify-content:center;
    background:#fff;
}

.wp-secure-badge{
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

.wp-secure-badge svg,
.wp-secure-badge [data-lucide]{
    width:16px !important;
    height:16px !important;
}

.wp-login-card h1{
    margin:28px 0 12px;
    font-size:clamp(34px,4vw,44px);
    line-height:1.05;
    letter-spacing:-.04em;
    color:#111827;
    font-weight:950;
}

.wp-login-intro{
    max-width:390px;
    margin:0 0 30px;
    color:#6b7280;
    font-size:16px;
    line-height:1.65;
}

.wp-field{
    margin-bottom:18px;
}

.wp-field label{
    display:block;
    margin-bottom:9px;
    color:#111827;
    font-size:14px;
    font-weight:900;
}

.wp-input-wrap{
    position:relative;
    display:flex;
    align-items:center;
}

.wp-input-wrap > i,
.wp-input-wrap > svg{
    position:absolute;
    left:18px;
    width:20px !important;
    height:20px !important;
    color:#9ca3af;
    z-index:2;
}

.wp-input-wrap input{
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

.wp-input-wrap input::placeholder{
    color:#9ca3af;
    font-weight:800;
}

.wp-input-wrap input:focus{
    border-color:#8b35ff;
    box-shadow:0 0 0 5px rgba(139,53,255,.12);
}

.wp-password-toggle{
    position:absolute;
    right:15px;
    width:34px;
    height:34px;
    border:0;
    border-radius:10px;
    background:transparent;
    color:#6b7280;
    display:grid;
    place-items:center;
    cursor:pointer;
    z-index:3;
}

.wp-password-toggle svg,
.wp-password-toggle [data-lucide]{
    width:20px !important;
    height:20px !important;
}

.wp-form-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    margin:2px 0 22px;
    font-size:14px;
}

.wp-check{
    display:inline-flex;
    align-items:center;
    gap:9px;
    color:#6b7280;
    font-weight:800;
}

.wp-check input{
    width:18px;
    height:18px;
    accent-color:#8b35ff;
}

.wp-forgot{
    color:#7c2ee8;
    font-weight:900;
    white-space:nowrap;
}

.wp-submit{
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

.wp-submit:hover{
    transform:translateY(-2px);
    box-shadow:0 22px 50px rgba(124,46,232,.34);
}

.wp-divider{
    display:flex;
    align-items:center;
    gap:16px;
    margin:30px 0 24px;
    color:#9ca3af;
    font-size:12px;
    font-weight:950;
    letter-spacing:.08em;
}

.wp-divider::before,
.wp-divider::after{
    content:"";
    height:1px;
    flex:1;
    background:#eadffc;
}

.wp-google{
    width:100%;
    height:58px;
    border-radius:16px;
    border:1.5px solid #ded0fb;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:12px;
    color:#111827;
    background:#fff;
    font-size:15px;
    font-weight:950;
    transition:.18s ease;
}

.wp-google:hover{
    transform:translateY(-2px);
    border-color:#c7a6ff;
    box-shadow:0 16px 32px rgba(124,46,232,.10);
}

.wp-google-mark{
    width:22px;
    height:22px;
    border-radius:50%;
    display:grid;
    place-items:center;
    color:#ea4335;
    background:#fff;
    border:1px solid #eef0f4;
    font-weight:950;
    line-height:1;
}

.wp-register-text{
    margin:26px 0 0;
    text-align:center;
    color:#7b8191;
    font-size:15px;
    font-weight:700;
}

.wp-register-text a{
    color:#7c2ee8;
    font-weight:950;
}

.wp-login-trust{
    position:relative;
    z-index:2;
    width:min(760px,100%);
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    align-items:center;
    justify-content:center;
    gap:28px;
    color:#6b6477;
    margin-top:-4px;
}

.wp-trust-item{
    min-width:0;
    display:grid;
    grid-template-columns:46px 1fr;
    align-items:center;
    gap:12px;
}

.wp-trust-icon{
    width:46px;
    height:46px;
    border-radius:50%;
    display:grid;
    place-items:center;
    color:#8b35ff;
    background:rgba(255,255,255,.74);
    border:1px solid rgba(124,46,232,.08);
    box-shadow:0 8px 22px rgba(124,46,232,.08);
}

.wp-trust-title{
    display:block;
    color:#5b5870;
    font-size:14px;
    font-weight:950;
}

.wp-trust-copy{
    display:block;
    margin-top:2px;
    color:#8a8499;
    font-size:12px;
}

@media(max-width:1100px){
    .wp-login-shell{
        grid-template-columns:minmax(0,1fr) minmax(360px,.86fr);
    }

    .wp-login-hero{
        padding-left:30px;
        padding-right:30px;
    }

    .wp-hero-title{
        font-size:52px;
    }

    .wp-stat-card{
        grid-template-columns:1fr;
        text-align:center;
        justify-items:center;
    }
}

@media(max-width:860px){
    body:has(.wp-login-page){
        min-width:0 !important;
    }

    .wp-login-page{
        justify-content:flex-start;
        padding:14px;
        gap:14px;
        overflow-x:hidden;
    }

    .wp-login-shell{
        width:min(100%,520px);
        min-height:0;
        display:flex;
        flex-direction:column;
        border-radius:26px;
        overflow:hidden;
    }

    .wp-login-hero{
        min-height:auto;
        padding:26px 22px 42px;
        border-radius:0;
    }

    .wp-login-hero::before{
        height:92px;
        bottom:-58px;
    }

    .wp-login-hero::after{
        width:280px;
        height:280px;
        right:-110px;
        bottom:44px;
    }

    .wp-hero-top{
        align-items:center;
    }

    .wp-brand-mark{
        width:42px;
        height:42px;
        border-radius:14px;
    }

    .wp-register-pill{
        min-width:78px;
        min-height:38px;
        font-size:13px;
    }

    .wp-hero-main{
        margin-top:38px;
    }

    .wp-badge{
        padding:9px 14px;
        font-size:12px;
    }

    .wp-hero-title{
        margin-top:24px;
        font-size:clamp(38px,12vw,54px);
        line-height:1.02;
        max-width:420px;
    }

    .wp-hero-copy{
        max-width:430px;
        font-size:15px;
        line-height:1.65;
    }

    .wp-hero-stats{
        grid-template-columns:1fr;
        margin-top:28px;
        padding:10px;
    }

    .wp-stat-card{
        grid-template-columns:44px 1fr;
        justify-items:stretch;
        text-align:left;
        padding:14px;
    }

    .wp-stat-value{
        font-size:22px;
    }

    .wp-login-card{
        padding:34px 22px 30px;
    }

    .wp-login-card h1{
        margin-top:22px;
        font-size:34px;
    }

    .wp-login-intro{
        font-size:14px;
        margin-bottom:24px;
    }

    .wp-form-row{
        align-items:flex-start;
        flex-direction:column;
        gap:10px;
    }

    .wp-forgot{
        white-space:normal;
    }

    .wp-login-trust{
        width:min(100%,520px);
        grid-template-columns:1fr;
        gap:10px;
        margin:0;
        padding:6px 8px 12px;
    }

    .wp-trust-item{
        grid-template-columns:40px 1fr;
        padding:10px 12px;
        border-radius:18px;
        background:rgba(255,255,255,.72);
    }

    .wp-trust-icon{
        width:40px;
        height:40px;
    }
}

@media(max-width:420px){
    .wp-login-page{
        padding:10px;
    }

    .wp-login-shell{
        border-radius:22px;
    }

    .wp-login-hero{
        padding:22px 16px 36px;
    }

    .wp-brand-name{
        font-size:17px;
    }

    .wp-brand-sub{
        font-size:11px;
    }

    .wp-hero-title{
        font-size:38px;
        letter-spacing:-.045em;
    }

    .wp-login-card{
        padding:30px 16px 26px;
    }

    .wp-input-wrap input{
        height:54px;
        border-radius:14px;
    }

    .wp-submit,
    .wp-google{
        height:56px;
        border-radius:14px;
    }
}


/* =========================================================
   WORKERPRO LOGIN FULL ANIMATION PATCH
   Tambahan animasi saja. Struktur, route, teks, dan logic form tidak diubah.
   ========================================================= */

@keyframes wpLoginPageIn{
    0%{opacity:0;transform:translateY(18px) scale(.985);filter:blur(8px);}
    65%{opacity:1;filter:blur(0);}
    100%{opacity:1;transform:translateY(0) scale(1);filter:blur(0);}
}

@keyframes wpLoginHeroIn{
    0%{opacity:0;transform:translateX(-34px) scale(.985);filter:blur(6px);}
    100%{opacity:1;transform:translateX(0) scale(1);filter:blur(0);}
}

@keyframes wpLoginCardIn{
    0%{opacity:0;transform:translateX(34px) scale(.985);filter:blur(6px);}
    100%{opacity:1;transform:translateX(0) scale(1);filter:blur(0);}
}

@keyframes wpLoginFadeUp{
    0%{opacity:0;transform:translateY(22px) scale(.985);filter:blur(4px);}
    100%{opacity:1;transform:translateY(0) scale(1);filter:blur(0);}
}

@keyframes wpLoginFloat{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-7px);}
}

@keyframes wpLoginPatternMove{
    0%{background-position:0 0;}
    100%{background-position:80px 80px;}
}

@keyframes wpLoginOrbMove{
    0%,100%{transform:translate3d(0,0,0) scale(1);opacity:.75;}
    50%{transform:translate3d(28px,-24px,0) scale(1.08);opacity:1;}
}

@keyframes wpLoginRingPulse{
    0%,100%{transform:scale(1);opacity:.82;}
    50%{transform:scale(1.045);opacity:1;}
}

@keyframes wpLoginShimmer{
    0%{transform:translateX(-130%) skewX(-18deg);}
    100%{transform:translateX(230%) skewX(-18deg);}
}

@keyframes wpLoginPulse{
    0%,100%{box-shadow:0 0 0 0 rgba(139,53,255,.28);}
    50%{box-shadow:0 0 0 12px rgba(139,53,255,0);}
}

@keyframes wpLoginSpin{
    to{transform:rotate(360deg);}
}

.wp-login-page{
    animation:wpLoginPageIn .7s cubic-bezier(.22,1,.36,1) both;
}

.wp-login-page::before{
    animation:wpLoginPatternMove 18s linear infinite;
}

.wp-login-page::after{
    content:"";
    position:absolute;
    width:460px;
    height:460px;
    right:-180px;
    top:-160px;
    border-radius:50%;
    background:
        radial-gradient(circle,rgba(139,53,255,.22),transparent 62%),
        radial-gradient(circle at 30% 70%,rgba(255,255,255,.28),transparent 46%);
    filter:blur(12px);
    pointer-events:none;
    animation:wpLoginOrbMove 9s ease-in-out infinite;
}

.wp-login-shell{
    animation:wpLoginPageIn .72s cubic-bezier(.22,1,.36,1) both;
    transform-origin:center;
}

.wp-login-hero{
    animation:wpLoginHeroIn .78s cubic-bezier(.22,1,.36,1) both;
}

.wp-login-card{
    animation:wpLoginCardIn .78s cubic-bezier(.22,1,.36,1) both;
}

.wp-login-hero::after{
    animation:wpLoginRingPulse 5.8s ease-in-out infinite;
}

.wp-brand,
.wp-register-pill,
.wp-badge,
.wp-hero-title,
.wp-hero-copy,
.wp-hero-stats,
.wp-stat-card,
.wp-secure-badge,
.wp-login-card h1,
.wp-login-intro,
.wp-field,
.wp-form-row,
.wp-submit,
.wp-divider,
.wp-google,
.wp-register-text,
.wp-trust-item{
    opacity:0;
    animation:wpLoginFadeUp .64s cubic-bezier(.22,1,.36,1) both;
    animation-delay:var(--wp-login-delay,0ms);
}

.wp-brand{--wp-login-delay:70ms;}
.wp-register-pill{--wp-login-delay:120ms;}
.wp-badge{--wp-login-delay:170ms;}
.wp-hero-title{--wp-login-delay:230ms;}
.wp-hero-copy{--wp-login-delay:290ms;}
.wp-hero-stats{--wp-login-delay:350ms;}
.wp-stat-card:nth-child(1){--wp-login-delay:420ms;}
.wp-stat-card:nth-child(2){--wp-login-delay:500ms;}
.wp-stat-card:nth-child(3){--wp-login-delay:580ms;}
.wp-secure-badge{--wp-login-delay:220ms;}
.wp-login-card h1{--wp-login-delay:280ms;}
.wp-login-intro{--wp-login-delay:340ms;}
.wp-field:nth-of-type(1){--wp-login-delay:410ms;}
.wp-field:nth-of-type(2){--wp-login-delay:480ms;}
.wp-form-row{--wp-login-delay:540ms;}
.wp-submit{--wp-login-delay:600ms;}
.wp-divider{--wp-login-delay:660ms;}
.wp-google{--wp-login-delay:720ms;}
.wp-register-text{--wp-login-delay:780ms;}
.wp-trust-item:nth-child(1){--wp-login-delay:760ms;}
.wp-trust-item:nth-child(2){--wp-login-delay:830ms;}
.wp-trust-item:nth-child(3){--wp-login-delay:900ms;}

.wp-brand-mark,
.wp-stat-icon,
.wp-trust-icon,
.wp-secure-badge svg{
    animation:wpLoginFloat 3.6s ease-in-out infinite;
}

.wp-stat-card,
.wp-trust-item,
.wp-input-wrap input,
.wp-submit,
.wp-google,
.wp-register-pill,
.wp-password-toggle{
    transition:
        transform .22s cubic-bezier(.22,1,.36,1),
        box-shadow .22s cubic-bezier(.22,1,.36,1),
        border-color .22s ease,
        background .22s ease,
        opacity .22s ease;
}

.wp-submit,
.wp-google,
.wp-register-pill{
    position:relative;
    overflow:hidden;
}

.wp-submit::before,
.wp-google::before,
.wp-register-pill::before{
    content:"";
    position:absolute;
    top:-20%;
    left:-85%;
    width:48%;
    height:140%;
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.34),transparent);
    transform:skewX(-18deg);
    pointer-events:none;
}

.wp-submit:hover::before,
.wp-google:hover::before,
.wp-register-pill:hover::before{
    animation:wpLoginShimmer .85s ease both;
}

@media(hover:hover){
    .wp-stat-card:hover,
    .wp-trust-item:hover{
        transform:translateY(-5px);
        box-shadow:0 18px 42px rgba(68,20,129,.16);
    }

    .wp-input-wrap:hover input{
        border-color:#c7a6ff;
    }

    .wp-password-toggle:hover{
        background:#f3e8ff;
        color:#7c2ee8;
        transform:scale(1.04);
    }

    .wp-brand-mark:hover,
    .wp-stat-icon:hover,
    .wp-trust-icon:hover{
        animation-play-state:paused;
        transform:translateY(-4px) scale(1.06);
    }
}

.wp-input-wrap input:focus{
    animation:wpLoginPulse 1.5s ease-in-out infinite;
}

.wp-submit.wp-btn-loading,
.wp-submit.wp-v2-loading{
    pointer-events:none;
    opacity:.82;
}

.wp-submit.wp-btn-loading::after,
.wp-submit.wp-v2-loading::after{
    content:"";
    width:18px;
    height:18px;
    border-radius:50%;
    border:2px solid rgba(255,255,255,.55);
    border-top-color:#fff;
    animation:wpLoginSpin .7s linear infinite;
}

body.wp-login-leaving .wp-login-shell{
    opacity:.62;
    transform:scale(.985);
    transition:opacity .22s ease, transform .22s ease;
}

@media(max-width:860px){
    .wp-login-hero,
    .wp-login-card{
        animation:wpLoginFadeUp .62s cubic-bezier(.22,1,.36,1) both;
    }

    .wp-login-page::after{
        width:280px;
        height:280px;
        right:-130px;
        top:-120px;
    }

    .wp-brand-mark,
    .wp-stat-icon,
    .wp-trust-icon{
        animation-duration:4.4s;
    }
}

@media(prefers-reduced-motion:reduce){
    .wp-login-page,
    .wp-login-page::before,
    .wp-login-page::after,
    .wp-login-shell,
    .wp-login-hero,
    .wp-login-card,
    .wp-brand,
    .wp-register-pill,
    .wp-badge,
    .wp-hero-title,
    .wp-hero-copy,
    .wp-hero-stats,
    .wp-stat-card,
    .wp-secure-badge,
    .wp-login-card h1,
    .wp-login-intro,
    .wp-field,
    .wp-form-row,
    .wp-submit,
    .wp-divider,
    .wp-google,
    .wp-register-text,
    .wp-trust-item,
    .wp-brand-mark,
    .wp-stat-icon,
    .wp-trust-icon,
    .wp-secure-badge svg{
        animation:none !important;
        opacity:1 !important;
        transform:none !important;
        filter:none !important;
    }
}

</style>

<main class="wp-login-page">
    <div class="wp-login-shell">
        <section class="wp-login-hero" aria-label="WorkerPro career platform">
            <div class="wp-hero-top">
                <div class="wp-brand" aria-label="WorkerPro">
                    <span class="wp-brand-mark">W</span>
                    <span>
                        <span class="wp-brand-name">WorkerPro</span>
                        <span class="wp-brand-sub">Karier &amp; Pelatihan</span>
                    </span>
                </div>

                <a href="{{ route('register') }}" class="wp-register-pill">Daftar</a>
            </div>

            <div class="wp-hero-main">
                <span class="wp-badge">WORKERPRO INDONESIA</span>
                <h1 class="wp-hero-title">Bangun karier, masa depan lebih <span>produktif.</span></h1>
                <p class="wp-hero-copy">Akses pelatihan, cari lowongan, lacak sertifikat, dan kelola perlindungan kerja dalam satu platform modern.</p>
            </div>

            <div class="wp-hero-stats">
                <div class="wp-stat-card">
                    <span class="wp-stat-icon"><i data-lucide="users"></i></span>
                    <span>
                        <span class="wp-stat-label">Pengguna Aktif</span>
                        <span class="wp-stat-value">+12.4K</span>
                        <span class="wp-stat-note">Bergabung bulan ini</span>
                    </span>
                </div>

                <div class="wp-stat-card">
                    <span class="wp-stat-icon"><i data-lucide="briefcase"></i></span>
                    <span>
                        <span class="wp-stat-label">Lowongan Aktif</span>
                        <span class="wp-stat-value">850+</span>
                        <span class="wp-stat-note">Kesempatan kerja</span>
                    </span>
                </div>

                <div class="wp-stat-card">
                    <span class="wp-stat-icon"><i data-lucide="shield-check"></i></span>
                    <span>
                        <span class="wp-stat-label">Sertifikat</span>
                        <span class="wp-stat-value">Real-time</span>
                        <span class="wp-stat-note">Terverifikasi</span>
                    </span>
                </div>
            </div>
        </section>

        <section class="wp-login-card" aria-label="Login WorkerPro">
            <span class="wp-secure-badge"><i data-lucide="shield-check"></i> Akses Aman</span>

            <h1>Masuk ke WorkerPro</h1>
            <p class="wp-login-intro">Lanjutkan proses belajar, lamar pekerjaan, dan pantau status akun Anda.</p>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="wp-field">
                    <label for="login">Email</label>
                    <div class="wp-input-wrap">
                        <i data-lucide="mail"></i>
                        <input id="login" type="email" name="login" value="{{ old('login') }}" placeholder="nama@gmail.com" required>
                    </div>
                </div>

                <div class="wp-field">
                    <label for="password">Password</label>
                    <div class="wp-input-wrap">
                        <i data-lucide="lock"></i>
                        <input id="password" type="password" name="password" placeholder="Masukkan password" required>
                        <button class="wp-password-toggle" type="button" aria-label="Tampilkan password" data-password-toggle>
                            <i data-lucide="eye"></i>
                        </button>
                    </div>
                </div>

                <div class="wp-form-row">
                    <label class="wp-check" for="remember">
                        <input id="remember" type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>
                    <a class="wp-forgot" href="{{ route('forgot') }}">Lupa password?</a>
                </div>

                <button class="wp-submit" type="submit">Masuk Sekarang <i data-lucide="arrow-right"></i></button>
            </form>

            <div class="wp-divider">ATAU MASUK CEPAT</div>

            <a href="{{ url('/auth/google') }}" class="wp-google">
                <span class="wp-google-mark">G</span>
                <span>Masuk dengan Google</span>
            </a>

            <p class="wp-register-text">Belum punya akun? <a href="{{ route('register') }}">Buat akun gratis</a></p>
        </section>
    </div>

    <section class="wp-login-trust" aria-label="Keunggulan WorkerPro">
        <div class="wp-trust-item">
            <span class="wp-trust-icon"><i data-lucide="shield-check"></i></span>
            <span><span class="wp-trust-title">100% Aman</span><span class="wp-trust-copy">Data Anda terlindungi</span></span>
        </div>
        <div class="wp-trust-item">
            <span class="wp-trust-icon"><i data-lucide="briefcase-business"></i></span>
            <span><span class="wp-trust-title">Terpercaya</span><span class="wp-trust-copy">50K+ pengguna aktif</span></span>
        </div>
        <div class="wp-trust-item">
            <span class="wp-trust-icon"><i data-lucide="headphones"></i></span>
            <span><span class="wp-trust-title">Support 24/7</span><span class="wp-trust-copy">Kami siap membantu</span></span>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.documentElement.classList.add('wp-v2-anim');
    document.body.classList.add('wp-v2-ready', 'wp-login-ready');

    var page = document.querySelector('.wp-login-page');
    if (page) {
        page.classList.add('wp-login-ready');

        var animatedItems = page.querySelectorAll(
            '.wp-brand, .wp-register-pill, .wp-badge, .wp-hero-title, .wp-hero-copy, .wp-hero-stats, .wp-stat-card, .wp-secure-badge, .wp-login-card h1, .wp-login-intro, .wp-field, .wp-form-row, .wp-submit, .wp-divider, .wp-google, .wp-register-text, .wp-trust-item'
        );

        animatedItems.forEach(function (item, index) {
            item.style.setProperty('--wp-login-delay', Math.min(80 + index * 55, 920) + 'ms');
        });
    }

    var toggle = document.querySelector('[data-password-toggle]');
    var input = document.getElementById('password');

    if (toggle && input) {
        toggle.addEventListener('click', function () {
            var isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            toggle.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');

            var icon = toggle.querySelector('[data-lucide]');
            if (icon) {
                icon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');

                if (window.lucide && typeof window.lucide.createIcons === 'function') {
                    window.lucide.createIcons();
                }
            }
        });
    }

    document.querySelectorAll('.wp-login-page a[href]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            var href = link.getAttribute('href');

            if (
                event.defaultPrevented ||
                event.metaKey ||
                event.ctrlKey ||
                event.shiftKey ||
                event.altKey ||
                !href ||
                href.charAt(0) === '#' ||
                href.indexOf('javascript:') === 0 ||
                link.target === '_blank'
            ) {
                return;
            }

            document.body.classList.add('wp-login-leaving');
        });
    });

    document.querySelectorAll('.wp-login-page form').forEach(function (form) {
        form.addEventListener('submit', function () {
            var button = form.querySelector('button[type="submit"]');
            if (button) {
                button.classList.add('wp-btn-loading');
                button.setAttribute('aria-busy', 'true');
            }
        });
    });
});
</script>
@endsection
