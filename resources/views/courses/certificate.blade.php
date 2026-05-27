@extends('layouts.app')
@section('title', 'Sertifikat - WorkerPro')
@section('content')
@once
<style>
html,body{margin:0!important;overflow-x:hidden!important;}body{background:#f6f7fb!important;}.wp-course-page,.wp-course-page *{box-sizing:border-box;}.wp-course-page{min-height:100vh;padding:0 0 104px;background:radial-gradient(circle at 10% -10%,rgba(124,58,237,.16),transparent 26%),radial-gradient(circle at 94% 2%,rgba(37,99,235,.12),transparent 24%),linear-gradient(180deg,#f5f3ff 0,#f8fafc 300px,#f6f7fb 100%);font-family:Inter,Arial,sans-serif;color:#0f172a;}.wp-course-page a{text-decoration:none;color:inherit;}.wp-course-topbar{position:sticky;top:0;z-index:40;background:rgba(255,255,255,.92);border-bottom:1px solid rgba(226,232,240,.92);backdrop-filter:blur(14px);}.wp-course-topbar-inner{width:min(1440px,calc(100vw - 48px));margin:0 auto;min-height:84px;display:flex;align-items:center;justify-content:space-between;gap:16px;}.wp-course-title-wrap{display:flex;align-items:center;gap:14px;min-width:0;}.wp-course-back{width:44px;height:44px;border-radius:15px;display:grid;place-items:center;background:#fff;border:1px solid #e6e9f2;color:#111827;font-size:30px;line-height:1;box-shadow:0 10px 26px rgba(15,23,42,.06);}.wp-course-title-wrap h1{margin:0;color:#0f172a;font-size:25px;font-weight:950;letter-spacing:-.04em;line-height:1;}.wp-course-title-wrap p{margin:6px 0 0;color:#64748b;font-size:13px;font-weight:650;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:60vw;}.wp-course-top-chip{display:inline-flex;align-items:center;gap:8px;min-height:38px;padding:0 13px;border-radius:999px;background:#f3e8ff;color:#7c3aed;border:1px solid #e9d5ff;font-size:13px;font-weight:900;white-space:nowrap;}.wp-course-top-chip svg,.wp-course-top-chip [data-lucide]{width:17px!important;height:17px!important;stroke:#7c3aed!important;}.wp-course-steps-wrap{background:rgba(255,255,255,.74);border-bottom:1px solid #e8ebf3;backdrop-filter:blur(14px);}.wp-course-steps{width:min(1440px,calc(100vw - 48px));margin:0 auto;padding:20px 0;display:grid;grid-template-columns:repeat(4,1fr);gap:12px;}.wp-course-step{position:relative;min-height:68px;padding:12px 14px;border-radius:20px;background:#fff;border:1px solid #e6e9f2;display:flex;align-items:center;gap:12px;color:#64748b;box-shadow:0 10px 28px rgba(15,23,42,.04);overflow:hidden;}.wp-course-step:after{content:"";position:absolute;left:0;right:0;bottom:0;height:3px;background:#e5e7eb;}.wp-course-step.is-active{border-color:#c4b5fd;background:linear-gradient(135deg,#ffffff,#f7f2ff);color:#6d28d9;box-shadow:0 18px 40px rgba(124,58,237,.11);}.wp-course-step.is-done{border-color:#bbf7d0;background:linear-gradient(135deg,#ffffff,#f0fdf4);color:#15803d;}.wp-course-step.is-active:after{background:linear-gradient(90deg,#2563eb,#9333ea);}.wp-course-step.is-done:after{background:#22c55e;}.wp-course-step-num{width:38px;height:38px;border-radius:13px;display:grid;place-items:center;flex:0 0 38px;background:#eef2ff;color:#4f46e5;font-weight:950;}.wp-course-step.is-active .wp-course-step-num{background:linear-gradient(135deg,#2563eb,#9333ea);color:#fff;box-shadow:0 10px 24px rgba(124,58,237,.24);}.wp-course-step.is-done .wp-course-step-num{background:#dcfce7;color:#16a34a;}.wp-course-step b{display:block;font-size:13px;font-weight:950;color:inherit;}.wp-course-step span:not(.wp-course-step-num){display:block;margin-top:3px;font-size:12px;color:#94a3b8;}.wp-course-main{width:min(1440px,calc(100vw - 48px));margin:0 auto;padding:30px 0 42px;}.wp-course-hero{position:relative;overflow:hidden;border-radius:34px;padding:30px;background:linear-gradient(135deg,#2563eb,#6d28d9 55%,#b01df7);color:#fff;box-shadow:0 24px 70px rgba(88,28,135,.20);isolation:isolate;margin-bottom:20px;}.wp-course-hero:before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.08) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.08) 1px,transparent 1px);background-size:54px 54px;opacity:.42;pointer-events:none;}.wp-course-hero:after{content:"";position:absolute;right:-80px;bottom:-90px;width:260px;height:260px;border-radius:999px;background:rgba(255,255,255,.18);z-index:-1;}.wp-course-hero-inner{position:relative;display:flex;justify-content:space-between;align-items:center;gap:24px;}.wp-course-hero-kicker{display:inline-flex;align-items:center;gap:9px;min-height:36px;padding:0 13px;border-radius:999px;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.22);font-size:12px;font-weight:950;margin-bottom:18px;}.wp-course-hero h2{margin:0;color:#fff;font-size:clamp(32px,4.6vw,56px);line-height:1.02;letter-spacing:-.055em;font-weight:950;max-width:830px;}.wp-course-hero p{margin:14px 0 0;color:rgba(255,255,255,.86);line-height:1.65;font-size:15px;max-width:780px;}.wp-course-hero-icon{width:76px;height:76px;border-radius:26px;display:grid;place-items:center;background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.24);box-shadow:inset 0 1px 0 rgba(255,255,255,.22);flex:0 0 76px;}.wp-course-hero-icon svg,.wp-course-hero-icon [data-lucide]{width:36px!important;height:36px!important;stroke:#fff!important;}.wp-course-card{background:rgba(255,255,255,.92);border:1px solid #e6e9f2;border-radius:28px;padding:24px;box-shadow:0 16px 42px rgba(15,23,42,.06);}.wp-progress-card-modern{display:flex;align-items:center;gap:16px;padding:20px;border-radius:26px;background:linear-gradient(135deg,#fff,#f7f2ff);border:1px solid #e9d5ff;box-shadow:0 14px 36px rgba(88,28,135,.08);}.wp-progress-ring{width:82px;height:82px;flex:0 0 82px;border-radius:50%;display:grid;place-items:center;background:radial-gradient(circle at center,#fff 57%,transparent 59%),conic-gradient(#7c3aed 0 var(--course-progress,0%),#ede9fe var(--course-progress,0%) 100%);box-shadow:0 12px 26px rgba(124,58,237,.14);color:#6d28d9;font-size:19px;font-weight:950;}.wp-progress-info{flex:1;min-width:0;}.wp-progress-info b{display:flex;justify-content:space-between;gap:10px;color:#111827;font-size:16px;margin-bottom:10px;}.wp-progress-info span{color:#64748b;font-size:13px;}.wp-progress-line-modern{height:10px;background:#ede9fe;border-radius:999px;overflow:hidden;margin-top:12px;}.wp-progress-line-modern i{display:block;height:100%;width:var(--course-progress,0%);border-radius:999px;background:linear-gradient(90deg,#2563eb,#9333ea,#a855f7);}.wp-question-card{background:#fff;border:1px solid #e6e9f2;border-radius:28px;padding:22px;margin:16px 0;box-shadow:0 14px 34px rgba(15,23,42,.05);}.wp-question-head{display:flex;align-items:flex-start;gap:13px;margin-bottom:16px;}.wp-question-num{width:36px;height:36px;border-radius:13px;display:grid;place-items:center;flex:0 0 36px;background:#f3e8ff;color:#7c3aed;font-weight:950;}.wp-question-head h3,.wp-question-head b{margin:0;color:#111827;font-size:18px;line-height:1.35;}.wp-option-list{display:grid;gap:10px;}.wp-option-card{position:relative;min-height:56px;display:flex!important;align-items:center;gap:12px;padding:12px 14px;border-radius:18px;background:#f8fafc;border:1px solid #e5e7eb;cursor:pointer;font-weight:850;color:#334155;transition:.18s ease;}.wp-option-card input{width:18px;height:18px;accent-color:#7c3aed;flex:0 0 18px;}.wp-option-card:hover{background:#f5f3ff;border-color:#c4b5fd;transform:translateY(-1px);}.wp-option-card:has(input:checked){background:#f3e8ff;border-color:#a78bfa;color:#5b21b6;box-shadow:0 10px 24px rgba(124,58,237,.10);}.wp-course-btn{width:100%;min-height:56px;border:0;border-radius:18px;display:inline-flex;align-items:center;justify-content:center;gap:9px;background:linear-gradient(90deg,#2563eb,#9333ea);color:#fff!important;font-size:15px;font-weight:950;box-shadow:0 18px 42px rgba(88,28,135,.18);cursor:pointer;text-decoration:none;}.wp-course-btn.is-green{background:linear-gradient(90deg,#10b981,#22c55e);box-shadow:0 18px 42px rgba(16,185,129,.16);}.wp-course-btn.is-light{background:#fff;color:#6d28d9!important;border:1px solid #e9d5ff;box-shadow:0 12px 28px rgba(88,28,135,.08);}.wp-course-btn:disabled{background:#cbd5e1!important;box-shadow:none!important;cursor:not-allowed;color:#fff!important;}.wp-course-btn svg,.wp-course-btn [data-lucide]{width:19px!important;height:19px!important;stroke:currentColor!important;}.wp-module-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;}.wp-module-card{position:relative;overflow:hidden;min-height:255px;border-radius:28px;background:#fff;border:1px solid #e6e9f2;padding:22px;box-shadow:0 16px 42px rgba(15,23,42,.06);display:flex;flex-direction:column;}.wp-module-card:after{content:"";position:absolute;right:-55px;bottom:-60px;width:180px;height:180px;border-radius:999px;background:var(--glow,#dbeafe);filter:blur(22px);opacity:.85;}.wp-module-icon{width:58px;height:58px;border-radius:19px;display:grid;place-items:center;background:var(--color,#2563eb);color:#fff;box-shadow:0 14px 30px var(--shadow-color,rgba(37,99,235,.22));position:relative;z-index:1;}.wp-module-icon svg,.wp-module-icon [data-lucide]{width:28px!important;height:28px!important;stroke:#fff!important;}.wp-module-card h3{position:relative;z-index:1;margin:20px 0 10px;color:#111827;font-size:20px;letter-spacing:-.025em;}.wp-course-badges{position:relative;z-index:1;display:flex;gap:8px;flex-wrap:wrap;margin:0 0 18px;}.wp-course-badge{display:inline-flex;align-items:center;gap:6px;min-height:30px;padding:0 10px;border-radius:999px;background:#f8fafc;border:1px solid #e6e9f2;color:#64748b;font-size:12px;font-weight:850;}.wp-module-card .wp-course-btn{margin-top:auto;position:relative;z-index:1;}.wp-color-blue{--color:#2563eb;--glow:#dbeafe;--shadow-color:rgba(37,99,235,.24)}.wp-color-purple{--color:#8b5cf6;--glow:#ede9fe;--shadow-color:rgba(139,92,246,.24)}.wp-color-green{--color:#10b981;--glow:#d1fae5;--shadow-color:rgba(16,185,129,.24)}.wp-color-orange{--color:#f97316;--glow:#ffedd5;--shadow-color:rgba(249,115,22,.24)}.wp-video-layout{display:grid;grid-template-columns:minmax(0,1fr) minmax(320px,380px);gap:18px;align-items:start;}.wp-video-card{overflow:hidden;padding:0;background:#fff;border-radius:30px;border:1px solid #e6e9f2;box-shadow:0 16px 42px rgba(15,23,42,.06);}.wp-video-head{display:flex;align-items:center;gap:14px;padding:22px 22px 0;}.wp-video-icon{width:50px;height:50px;border-radius:17px;background:#fee2e2;color:#ef4444;display:grid;place-items:center;}.wp-video-frame{margin:18px;border-radius:24px;overflow:hidden;min-height:430px;background:linear-gradient(135deg,#111827,#312e81);display:grid;place-items:center;}.wp-video-frame iframe{width:100%;height:430px;border:0;display:block;}.wp-lesson-content{margin:18px;padding:22px;border-radius:24px;background:#f8fafc;border:1px solid #e6e9f2;line-height:1.65;color:#334155;}.wp-completion-card{margin:18px;padding:20px;border-radius:24px;background:linear-gradient(135deg,#fff,#f8fafc);border:1px solid #e6e9f2;}.wp-completion-row{display:flex;align-items:flex-start;gap:14px;margin-bottom:16px;}.wp-completion-icon{width:50px;height:50px;border-radius:17px;display:grid;place-items:center;background:#fff7ed;color:#f97316;flex:0 0 50px;}.wp-completion-icon.done{background:#dcfce7;color:#16a34a;}.wp-moodle-check{display:flex;align-items:center;gap:12px;padding:14px;border-radius:18px;background:#fff;border:1px solid #e6e9f2;font-weight:850;color:#334155;margin-bottom:12px;}.wp-moodle-check input{width:18px;height:18px;accent-color:#16a34a;}.wp-lesson-list{display:grid;gap:10px;}.wp-lesson-row{display:flex;align-items:center;gap:13px;padding:14px;border-radius:20px;background:#fff;border:1px solid #e6e9f2;color:#334155;transition:.18s ease;}.wp-lesson-row.active{border-color:#a78bfa;background:#f5f3ff;}.wp-lesson-row.done{border-color:#bbf7d0;background:#f0fdf4;}.wp-lesson-row.locked{opacity:.72;background:#f8fafc;cursor:not-allowed;}.wp-lesson-num{width:34px;height:34px;border-radius:12px;display:grid;place-items:center;background:#eef2ff;color:#4f46e5;font-weight:950;flex:0 0 34px;}.wp-lesson-row.done .wp-lesson-num{background:#dcfce7;color:#16a34a;}.wp-lesson-status{margin-left:auto;display:inline-flex;align-items:center;gap:6px;color:#64748b;font-size:13px;font-weight:850;white-space:nowrap;}.wp-result-hero{border-radius:34px;padding:34px;background:linear-gradient(135deg,#16a34a,#2563eb);color:#fff;box-shadow:0 24px 70px rgba(15,23,42,.14);text-align:center;margin-bottom:22px;}.wp-result-hero.failed{background:linear-gradient(135deg,#ef4444,#f97316);}.wp-result-hero h2{margin:0;color:#fff;font-size:34px;letter-spacing:-.035em;}.wp-result-score{font-size:72px;line-height:1;font-weight:950;margin:16px 0;letter-spacing:-.06em;}.wp-review-card.correct{background:#f0fdf4;border-color:#bbf7d0;}.wp-review-card.wrong{background:#fff7f7;border-color:#fecaca;}.wp-review-status{display:inline-flex;align-items:center;justify-content:center;min-height:28px;padding:0 11px;border-radius:999px;font-size:12px;font-weight:950;}.wp-review-status.correct{background:#dcfce7;color:#15803d;}.wp-review-status.wrong{background:#fee2e2;color:#dc2626;}.wp-answer-box{border-radius:18px;padding:14px 16px;margin-top:12px;line-height:1.55;}.wp-answer-box.user.correct{background:#dcfce7;color:#166534;}.wp-answer-box.user.wrong{background:#fee2e2;color:#991b1b;}.wp-answer-box.correct-answer{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;}.wp-cert-wrap{max-width:1080px;margin:0 auto;}.certificate-modern{margin:0 auto 24px!important;}.certificate-actions{display:flex;gap:12px;justify-content:center;align-items:center;margin-bottom:34px;}@media(hover:hover){.wp-course-back:hover,.wp-course-btn:hover,.wp-module-card:hover,.wp-lesson-row:not(.locked):hover{transform:translateY(-2px)}.wp-module-card:hover,.wp-question-card:hover,.wp-course-card:hover,.wp-video-card:hover{box-shadow:0 24px 60px rgba(15,23,42,.10);border-color:#ddd6fe;}}@media(max-width:1120px){.wp-video-layout{grid-template-columns:1fr}.wp-module-grid{grid-template-columns:1fr}.wp-course-hero-inner{align-items:flex-start}.wp-course-hero-icon{display:none}}@media(max-width:760px){.wp-course-topbar-inner,.wp-course-steps,.wp-course-main{width:min(100%,calc(100vw - 24px));}.wp-course-topbar-inner{min-height:74px}.wp-course-title-wrap h1{font-size:21px}.wp-course-title-wrap p{max-width:54vw}.wp-course-top-chip{display:none}.wp-course-steps{display:flex;overflow-x:auto;gap:10px;padding:14px 0;scroll-snap-type:x mandatory}.wp-course-step{min-width:170px;scroll-snap-align:start}.wp-course-main{padding:20px 0 34px}.wp-course-hero{border-radius:26px;padding:22px;margin-bottom:16px}.wp-course-hero h2{font-size:34px;line-height:1.04}.wp-course-hero p{font-size:14px}.wp-course-card,.wp-question-card{border-radius:24px;padding:18px}.wp-progress-card-modern{align-items:flex-start;flex-direction:column}.wp-video-frame{min-height:230px;margin:14px;border-radius:20px}.wp-video-frame iframe{height:230px}.wp-lesson-content,.wp-completion-card{margin:14px;padding:16px}.wp-lesson-row{align-items:flex-start;flex-wrap:wrap}.wp-lesson-status{margin-left:47px}.wp-result-score{font-size:52px}.wp-result-hero h2{font-size:27px}.certificate-actions{flex-direction:column}.certificate-actions .wp-course-btn{width:100%!important;max-width:none!important}}@media(max-width:420px){.wp-course-back{width:40px;height:40px}.wp-course-hero h2{font-size:30px}.wp-question-head h3,.wp-question-head b{font-size:16px}.wp-course-btn{font-size:14px}}


/* =========================================================
   PRINT ONLY CERTIFICATE FIX
   Saat klik Cetak Sertifikat, hanya area sertifikat yang dicetak.
   Header, step progress, hero, tombol, dan bottom nav tidak ikut tercetak.
   ========================================================= */
@media print{
  @page{
    size:A4 landscape;
    margin:0;
  }

  html,
  body{
    width:297mm !important;
    min-width:297mm !important;
    height:210mm !important;
    min-height:210mm !important;
    margin:0 !important;
    padding:0 !important;
    background:#ffffff !important;
    overflow:hidden !important;
  }

  body{
    padding-bottom:0 !important;
    -webkit-print-color-adjust:exact !important;
    print-color-adjust:exact !important;
  }

  body *{
    visibility:hidden !important;
  }

  .certificate-modern,
  .certificate-modern *{
    visibility:visible !important;
  }

  .wp-course-topbar,
  .wp-course-steps-wrap,
  .wp-course-hero,
  .certificate-actions,
  .bottom-nav,
  .floating-logo,
  .flash,
  .print-hide{
    display:none !important;
    visibility:hidden !important;
  }

  .wp-course-page,
  .wp-course-main,
  .wp-cert-wrap{
    display:block !important;
    width:297mm !important;
    max-width:297mm !important;
    height:210mm !important;
    min-height:210mm !important;
    margin:0 !important;
    padding:0 !important;
    background:#ffffff !important;
    overflow:hidden !important;
    box-shadow:none !important;
  }

  .certificate-modern{
    position:fixed !important;
    inset:0 !important;
    display:block !important;
    width:297mm !important;
    max-width:297mm !important;
    height:210mm !important;
    min-height:210mm !important;
    margin:0 !important;
    padding:0 !important;
    background:#ffffff !important;
    page-break-before:avoid !important;
    page-break-after:avoid !important;
    page-break-inside:avoid !important;
    break-inside:avoid !important;
    overflow:hidden !important;
  }

  .certificate-frame{
    position:relative !important;
    width:297mm !important;
    max-width:297mm !important;
    height:210mm !important;
    min-height:210mm !important;
    margin:0 !important;
    padding:15mm 18mm !important;
    border:7px solid #e7c15d !important;
    border-radius:0 !important;
    box-shadow:none !important;
    overflow:hidden !important;
    page-break-before:avoid !important;
    page-break-after:avoid !important;
    page-break-inside:avoid !important;
    break-inside:avoid !important;
  }

  .certificate-frame::before{
    inset:10mm !important;
  }

  .certificate-corner{
    width:28mm !important;
    height:28mm !important;
  }

  .certificate-corner.top-left{top:10mm !important;left:10mm !important;}
  .certificate-corner.top-right{top:10mm !important;right:10mm !important;}
  .certificate-corner.bottom-left{bottom:10mm !important;left:10mm !important;}
  .certificate-corner.bottom-right{bottom:10mm !important;right:10mm !important;}

  .certificate-badge{
    margin-bottom:6mm !important;
    padding:7px 14px !important;
    font-size:13px !important;
  }

  .certificate-label{
    margin:0 0 4mm !important;
    font-size:11px !important;
    letter-spacing:.35em !important;
  }

  .certificate-title{
    font-size:34px !important;
    margin:0 !important;
  }

  .certificate-subtitle{
    margin:6mm 0 2mm !important;
    font-size:14px !important;
  }

  .certificate-name{
    font-size:40px !important;
    line-height:1.05 !important;
    margin:0 !important;
  }

  .certificate-desc{
    margin:6mm 0 2mm !important;
    font-size:14px !important;
  }

  .certificate-course{
    margin:0 0 6mm !important;
    font-size:24px !important;
  }

  .certificate-info-grid{
    margin:4mm auto 0 !important;
    gap:8px !important;
  }

  .certificate-info{
    padding:10px 12px !important;
    border-radius:14px !important;
  }

  .certificate-info-icon{
    width:34px !important;
    height:34px !important;
    border-radius:10px !important;
    margin-bottom:6px !important;
  }

  .certificate-info span{
    font-size:10px !important;
    margin-bottom:4px !important;
  }

  .certificate-info b{
    font-size:13px !important;
  }

  .certificate-divider{
    margin:8mm auto 7mm !important;
  }

  .certificate-footer{
    gap:16px !important;
  }

  .certificate-seal{
    width:84px !important;
    height:84px !important;
  }

  .certificate-seal svg{
    width:22px !important;
    height:22px !important;
  }

  .certificate-seal b{
    font-size:13px !important;
  }

  .signature-line{
    width:130px !important;
  }

  .certificate-sign b{
    font-size:13px !important;
  }

  .certificate-sign span,
  .certificate-note{
    font-size:10px !important;
  }

  .certificate-note{
    margin:5mm auto 0 !important;
    max-width:190mm !important;
    line-height:1.4 !important;
  }
}

</style>
@endonce

@php $score=$attempt ? $attempt->score : 0; $totalQuestions=$attempt ? $attempt->total_questions : 10; $certificateNumber='WKP-AI-'.now()->format('Ymd').'-'.str_pad(auth()->id() ?? 1,4,'0',STR_PAD_LEFT); $step1='is-done'; $step2='is-done'; $step3='is-done'; $step4='is-active'; @endphp
<main class="wp-course-page">
<header class="wp-course-topbar"><div class="wp-course-topbar-inner"><div class="wp-course-title-wrap"><a class="wp-course-back" href="{{ route('courses.quiz') }}">‹</a><div><h1>Pelatihan AI</h1><p>Sertifikat</p></div></div><div class="wp-course-top-chip"><i data-lucide="award"></i>Langkah 4 dari 4</div></div></header>
<section class="wp-course-steps-wrap">
    <div class="wp-course-steps">
        <div class="wp-course-step {{ $step1 ?? '' }}"><span class="wp-course-step-num">{!! ($step1 ?? '') === 'is-done' ? '<i data-lucide="check"></i>' : '1' !!}</span><div><b>Assessment</b><span>Rekomendasi awal</span></div></div>
        <div class="wp-course-step {{ $step2 ?? '' }}"><span class="wp-course-step-num">{!! ($step2 ?? '') === 'is-done' ? '<i data-lucide="check"></i>' : '2' !!}</span><div><b>Modul</b><span>Materi belajar</span></div></div>
        <div class="wp-course-step {{ $step3 ?? '' }}"><span class="wp-course-step-num">{!! ($step3 ?? '') === 'is-done' ? '<i data-lucide="check"></i>' : '3' !!}</span><div><b>Kuis</b><span>Uji pemahaman</span></div></div>
        <div class="wp-course-step {{ $step4 ?? '' }}"><span class="wp-course-step-num">{!! ($step4 ?? '') === 'is-done' ? '<i data-lucide="check"></i>' : '4' !!}</span><div><b>Sertifikat</b><span>Bukti selesai</span></div></div>
    </div>
</section>
<section class="wp-course-main wp-cert-wrap"><div class="wp-course-hero"><div class="wp-course-hero-inner"><div><div class="wp-course-hero-kicker"><i data-lucide="award"></i> Sertifikat Digital</div><h2>Selamat, sertifikatmu sudah siap.</h2><p>Cetak atau simpan sertifikat WorkerPro sebagai bukti penyelesaian pelatihan.</p></div><div class="wp-course-hero-icon"><i data-lucide="badge-check"></i></div></div></div>
<section class="certificate-modern"><div class="certificate-frame"><div class="certificate-corner top-left"></div><div class="certificate-corner top-right"></div><div class="certificate-corner bottom-left"></div><div class="certificate-corner bottom-right"></div><div class="certificate-badge"><i data-lucide="award"></i><span>Sertifikat Resmi</span></div><p class="certificate-label">CERTIFICATE OF COMPLETION</p><h1 class="certificate-title">Sertifikat Digital</h1><p class="certificate-subtitle">Diberikan kepada</p><h2 class="certificate-name">{{ auth()->user()->name }}</h2><p class="certificate-desc">Telah menyelesaikan program pelatihan</p><h3 class="certificate-course">Pelatihan WorkerPro</h3><div class="certificate-info-grid"><div class="certificate-info"><div class="certificate-info-icon"><i data-lucide="clipboard-check"></i></div><span>Nilai Kuis</span><b>{{ $score }}/{{ $totalQuestions }}</b></div><div class="certificate-info"><div class="certificate-info-icon"><i data-lucide="calendar-days"></i></div><span>Tanggal Terbit</span><b>{{ now()->translatedFormat('d M Y') }}</b></div><div class="certificate-info"><div class="certificate-info-icon"><i data-lucide="badge-check"></i></div><span>No. Sertifikat</span><b>{{ $certificateNumber }}</b></div></div><div class="certificate-divider"></div><div class="certificate-footer"><div class="certificate-sign"><div class="signature-line"></div><b>WorkerPro Academy</b><span>Penyelenggara Pelatihan</span></div><div class="certificate-seal"><div><i data-lucide="shield-check"></i><b>VALID</b><span>WorkerPro</span></div></div><div class="certificate-sign"><div class="signature-line"></div><b>Digital Verification</b><span>Terverifikasi Sistem</span></div></div><p class="certificate-note">Sertifikat ini diterbitkan secara digital oleh WorkerPro Platform Pengembangan Karir.</p></div></section>
<div class="certificate-actions print-hide"><button onclick="window.print()" class="wp-course-btn" style="max-width:260px"><i data-lucide="printer"></i>Cetak Sertifikat</button><a href="{{ route('dashboard') }}" class="wp-course-btn is-light" style="max-width:260px"><i data-lucide="home"></i>Kembali ke Beranda</a></div>
</section></main>@endsection
