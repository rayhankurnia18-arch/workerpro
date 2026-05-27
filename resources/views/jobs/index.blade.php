@extends('layouts.app')

@section('title', 'Cari Pekerjaan')

@section('content')
@php
    $selectedSkillsLower = collect($skills ?? [])->map(fn($item) => strtolower(trim($item)))->toArray();
    $skillCount = collect($skills ?? [])->count();
    $visibleSuggestionCount = collect($suggestions ?? [])->reject(fn($item) => in_array(strtolower(trim($item)), $selectedSkillsLower))->count();
    $jobCount = isset($jobs) ? collect($jobs)->count() : 0;
@endphp

<style>
/* =========================================================
   WORKERPRO JOBS MODERN UI
   Scoped untuk halaman Cari Pekerjaan, Lamaran Saya, dan Form Lamaran
   ========================================================= */
html,body{overflow-x:hidden!important;}
.wp-jobs-page,.wp-jobs-page *{box-sizing:border-box;}
.wp-jobs-page{min-height:100vh;padding-bottom:96px;background:radial-gradient(circle at 10% 0%,rgba(124,58,237,.13),transparent 30%),radial-gradient(circle at 92% 8%,rgba(37,99,235,.10),transparent 30%),linear-gradient(180deg,#f5f3ff 0%,#f8fafc 330px,#f6f7fb 100%);color:#0f172a;font-family:Inter,Arial,sans-serif;}
.wp-jobs-shell{width:min(1440px,calc(100vw - 48px));margin:0 auto;}
.wp-jobs-header{position:sticky;top:0;z-index:40;background:rgba(255,255,255,.82);backdrop-filter:blur(16px);border-bottom:1px solid rgba(226,232,240,.88);}
.wp-jobs-header-inner{width:min(1440px,calc(100vw - 48px));height:76px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:18px;}
.wp-jobs-head-left{display:flex;align-items:center;gap:14px;min-width:0;}
.wp-jobs-back{width:42px;height:42px;border-radius:14px;display:grid;place-items:center;background:#fff;border:1px solid #e6e9f2;color:#111827;font-size:28px;font-weight:800;box-shadow:0 10px 24px rgba(15,23,42,.06);transition:.2s ease;}
.wp-jobs-back:hover{transform:translateY(-1px);color:#7c3aed;border-color:#ddd6fe;}
.wp-jobs-header h1{margin:0;font-size:24px;line-height:1;font-weight:950;letter-spacing:-.035em;}
.wp-jobs-header p{margin:5px 0 0;color:#64748b;font-size:13px;font-weight:650;}
.wp-jobs-header-badge{display:inline-flex;align-items:center;gap:8px;min-height:38px;padding:0 14px;border-radius:999px;background:#f3e8ff;color:#7c3aed;border:1px solid #e9d5ff;font-size:13px;font-weight:900;white-space:nowrap;}
.wp-jobs-header-badge svg,.wp-jobs-header-badge [data-lucide]{width:17px!important;height:17px!important;stroke:#7c3aed!important;}
.wp-jobs-hero{position:relative;overflow:hidden;margin:28px 0 20px;padding:30px;border-radius:34px;color:#fff;background:linear-gradient(135deg,#2563eb 0%,#5b21b6 48%,#a21caf 100%);box-shadow:0 28px 80px rgba(79,70,229,.22);isolation:isolate;}
.wp-jobs-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.07) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.07) 1px,transparent 1px);background-size:52px 52px;opacity:.55;pointer-events:none;}
.wp-jobs-hero::after{content:"";position:absolute;width:260px;height:260px;border-radius:999px;right:-90px;bottom:-110px;background:rgba(255,255,255,.18);pointer-events:none;}
.wp-jobs-hero-content{position:relative;z-index:2;display:grid;grid-template-columns:minmax(0,1fr) minmax(320px,410px);gap:24px;align-items:center;}
.wp-jobs-kicker{display:inline-flex;align-items:center;gap:8px;width:max-content;min-height:36px;padding:0 13px;border-radius:999px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.22);font-size:13px;font-weight:900;}
.wp-jobs-kicker svg,.wp-jobs-kicker [data-lucide]{width:17px!important;height:17px!important;stroke:#fff!important;}
.wp-jobs-hero h2{margin:18px 0 12px;font-size:clamp(38px,5vw,68px);line-height:.98;letter-spacing:-.065em;font-weight:950;max-width:850px;}
.wp-jobs-hero p{margin:0;color:rgba(255,255,255,.86);font-size:16px;line-height:1.65;max-width:700px;}
.wp-jobs-hero-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:24px;}
.wp-jobs-btn{min-height:52px;padding:0 20px;border:0;border-radius:16px;display:inline-flex;align-items:center;justify-content:center;gap:9px;font-weight:950;font-size:15px;cursor:pointer;text-decoration:none;transition:.2s ease;}
.wp-jobs-btn-primary{background:#fff;color:#6d28d9;box-shadow:0 18px 40px rgba(15,23,42,.18);}
.wp-jobs-btn-ghost{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.24);color:#fff;}
.wp-jobs-btn-blue{background:linear-gradient(90deg,#2563eb,#7c3aed);color:#fff;box-shadow:0 16px 36px rgba(37,99,235,.22);}
.wp-jobs-btn svg,.wp-jobs-btn [data-lucide]{width:18px!important;height:18px!important;}
.wp-jobs-btn-primary svg,.wp-jobs-btn-primary [data-lucide]{stroke:#6d28d9!important;}
.wp-jobs-hero-card{position:relative;z-index:2;border-radius:28px;padding:24px;background:rgba(255,255,255,.95);color:#0f172a;box-shadow:0 22px 55px rgba(15,23,42,.18);border:1px solid rgba(255,255,255,.55);}
.wp-jobs-hero-icon{width:56px;height:56px;border-radius:18px;display:grid;place-items:center;background:#f3e8ff;color:#7c3aed;margin-bottom:18px;}
.wp-jobs-hero-icon svg,.wp-jobs-hero-icon [data-lucide]{width:27px!important;height:27px!important;stroke:#7c3aed!important;}
.wp-jobs-hero-card h3{margin:0 0 8px;font-size:22px;letter-spacing:-.03em;font-weight:950;}
.wp-jobs-hero-card p{color:#64748b;font-size:14px;line-height:1.55;}
.wp-jobs-mini-stats{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-top:18px;}
.wp-jobs-mini-stat{border-radius:18px;background:#f8fafc;border:1px solid #e6e9f2;padding:14px;}
.wp-jobs-mini-stat b{display:block;color:#111827;font-size:20px;font-weight:950;}
.wp-jobs-mini-stat span{display:block;margin-top:4px;color:#64748b;font-size:12px;font-weight:800;}
.wp-jobs-tabs{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin:0 0 16px;}
.wp-jobs-tabs a{min-height:54px;border-radius:18px;display:flex;align-items:center;justify-content:center;gap:8px;background:#fff;border:1px solid #e6e9f2;color:#64748b;font-weight:900;text-decoration:none;box-shadow:0 12px 32px rgba(15,23,42,.05);transition:.2s ease;}
.wp-jobs-tabs a.active{background:linear-gradient(90deg,#2563eb,#7c3aed);color:#fff;border-color:transparent;box-shadow:0 18px 42px rgba(37,99,235,.20);}
.wp-jobs-tabs svg,.wp-jobs-tabs [data-lucide]{width:18px!important;height:18px!important;}
.wp-jobs-tabs a.active svg,.wp-jobs-tabs a.active [data-lucide]{stroke:#fff!important;}
.wp-jobs-panel{border-radius:28px;background:rgba(255,255,255,.92);border:1px solid #e6e9f2;box-shadow:0 18px 48px rgba(15,23,42,.07);padding:24px;margin-bottom:18px;}
.wp-jobs-panel-head{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;margin-bottom:18px;}
.wp-jobs-panel-head h3{margin:0;color:#111827;font-size:22px;letter-spacing:-.03em;font-weight:950;}
.wp-jobs-panel-head p{margin:6px 0 0;color:#64748b;line-height:1.55;font-size:14px;}
.wp-jobs-skill-form{display:flex;gap:10px;margin-bottom:16px;}
.wp-jobs-input,.wp-jobs-textarea,.wp-jobs-file{width:100%;min-height:54px;border:1px solid #d8e0ea;border-radius:16px;background:#fff;padding:0 16px;color:#0f172a;font-size:14px;outline:none;transition:.18s ease;}
.wp-jobs-textarea{min-height:126px;padding:14px 16px;resize:vertical;line-height:1.55;}
.wp-jobs-input:focus,.wp-jobs-textarea:focus,.wp-jobs-file:focus{border-color:#a78bfa;box-shadow:0 0 0 4px rgba(124,58,237,.12);}
.wp-jobs-add-btn{width:54px;height:54px;border:0;border-radius:16px;display:grid;place-items:center;background:#2563eb;color:#fff;flex:0 0 54px;cursor:pointer;box-shadow:0 12px 28px rgba(37,99,235,.22);}
.wp-jobs-add-btn svg,.wp-jobs-add-btn [data-lucide]{width:22px!important;height:22px!important;stroke:#fff!important;}
.wp-jobs-chip-title{margin:10px 0 10px;color:#64748b;font-size:13px;font-weight:850;}
.wp-jobs-chip-wrap{display:flex;align-items:center;flex-wrap:wrap;gap:9px;}
.wp-jobs-chip-form{display:inline-flex;margin:0;padding:0;}
.wp-jobs-chip,.wp-jobs-chip-btn{min-height:36px;border-radius:999px;display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:0 13px;border:1px solid #dbe3ee;background:#fff;color:#334155;font-size:13px;font-weight:850;cursor:pointer;transition:.18s ease;}
.wp-jobs-chip-btn:hover,.wp-jobs-chip:hover{transform:translateY(-1px);border-color:#c4b5fd;background:#faf5ff;color:#6d28d9;}
.wp-jobs-chip-active{background:#f3e8ff!important;border-color:#e9d5ff!important;color:#6d28d9!important;}
.wp-jobs-search-submit{width:100%;margin-top:14px;}
.wp-jobs-results-head{display:flex;justify-content:space-between;align-items:flex-end;gap:14px;margin:24px 0 14px;}
.wp-jobs-results-head h3{margin:0;font-size:26px;letter-spacing:-.04em;font-weight:950;}
.wp-jobs-results-head p{margin:5px 0 0;color:#64748b;}
.wp-jobs-results-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;}
.wp-jobs-card{position:relative;overflow:hidden;border-radius:26px;padding:22px;background:#fff;border:1px solid #e6e9f2;box-shadow:0 16px 42px rgba(15,23,42,.07);transition:.22s ease;}
.wp-jobs-card::before{content:"";position:absolute;right:-50px;top:-50px;width:160px;height:160px;border-radius:999px;background:#f3e8ff;opacity:.9;pointer-events:none;}
.wp-jobs-card-top{position:relative;z-index:1;display:flex;justify-content:space-between;gap:14px;align-items:flex-start;margin-bottom:16px;}
.wp-jobs-card-icon{width:52px;height:52px;border-radius:18px;background:linear-gradient(135deg,#2563eb,#7c3aed);display:grid;place-items:center;color:#fff;box-shadow:0 12px 28px rgba(37,99,235,.22);flex:0 0 52px;}
.wp-jobs-card-icon svg,.wp-jobs-card-icon [data-lucide]{width:24px!important;height:24px!important;stroke:#fff!important;}
.wp-jobs-card h3{position:relative;z-index:1;margin:0 0 8px;color:#111827;font-size:20px;line-height:1.2;letter-spacing:-.025em;font-weight:950;}
.wp-jobs-meta{position:relative;z-index:1;display:flex;flex-wrap:wrap;gap:8px 12px;margin:0 0 12px;color:#64748b;font-size:14px;}
.wp-jobs-meta span{display:inline-flex;align-items:center;gap:6px;}
.wp-jobs-meta svg,.wp-jobs-meta [data-lucide]{width:15px!important;height:15px!important;stroke:#64748b!important;}
.wp-jobs-salary{position:relative;z-index:1;margin:0 0 14px;color:#15803d;font-size:17px;font-weight:950;}
.wp-jobs-tag-wrap{position:relative;z-index:1;display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px;}
.wp-jobs-tag{display:inline-flex;align-items:center;min-height:30px;padding:0 10px;border-radius:999px;background:#f8fafc;border:1px solid #e6e9f2;color:#475569;font-size:12px;font-weight:850;}
.wp-jobs-card form{position:relative;z-index:1;margin-top:12px;}
.wp-jobs-empty{border-radius:30px;min-height:260px;display:grid;place-items:center;text-align:center;background:linear-gradient(135deg,#eff6ff,#faf5ff);border:1px solid #bfdbfe;box-shadow:0 16px 42px rgba(37,99,235,.08);padding:34px;margin-top:18px;}
.wp-jobs-empty-icon{width:72px;height:72px;border-radius:24px;display:grid;place-items:center;margin:0 auto 18px;background:#fff;color:#2563eb;box-shadow:0 12px 30px rgba(37,99,235,.13);}
.wp-jobs-empty-icon svg,.wp-jobs-empty-icon [data-lucide]{width:34px!important;height:34px!important;stroke:#2563eb!important;}
.wp-jobs-empty h3{margin:0 0 8px;font-size:24px;letter-spacing:-.03em;}
.wp-jobs-empty p{margin:0;color:#64748b;line-height:1.6;}
.wp-jobs-app-card{border-radius:24px;padding:20px;background:#fff;border:1px solid #e6e9f2;box-shadow:0 15px 38px rgba(15,23,42,.06);margin-bottom:14px;}
.wp-jobs-app-main{display:flex;justify-content:space-between;gap:18px;align-items:flex-start;}
.wp-jobs-status{min-height:34px;border-radius:999px;padding:0 12px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:950;white-space:nowrap;}
.wp-jobs-status-diproses{background:#fff7ed;color:#f97316;border:1px solid #fed7aa;}
.wp-jobs-status-diterima{background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;}
.wp-jobs-status-ditolak{background:#fef2f2;color:#dc2626;border:1px solid #fecaca;}
.wp-jobs-apply-grid{display:grid;grid-template-columns:minmax(320px,.72fr) minmax(0,1.28fr);gap:18px;align-items:start;}
.wp-jobs-summary-card{position:sticky;top:96px;border-radius:30px;padding:24px;background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;box-shadow:0 24px 70px rgba(79,70,229,.22);overflow:hidden;}
.wp-jobs-summary-card::after{content:"";position:absolute;right:-55px;bottom:-70px;width:180px;height:180px;border-radius:999px;background:rgba(255,255,255,.18);}
.wp-jobs-summary-card > *{position:relative;z-index:1;}
.wp-jobs-summary-card h2{margin:0 0 10px;font-size:28px;line-height:1.08;letter-spacing:-.04em;}
.wp-jobs-summary-card p{margin:0 0 10px;color:rgba(255,255,255,.84);}
.wp-jobs-summary-card b{font-size:17px;}
.wp-jobs-form-card{border-radius:30px;background:#fff;border:1px solid #e6e9f2;box-shadow:0 18px 48px rgba(15,23,42,.07);padding:24px;}
.wp-jobs-form-title{display:flex;align-items:center;gap:12px;margin-bottom:20px;}
.wp-jobs-form-title div{width:50px;height:50px;border-radius:18px;display:grid;place-items:center;background:#f3e8ff;color:#7c3aed;}
.wp-jobs-form-title svg,.wp-jobs-form-title [data-lucide]{width:24px!important;height:24px!important;stroke:#7c3aed!important;}
.wp-jobs-form-title h3{margin:0;font-size:23px;font-weight:950;letter-spacing:-.03em;}
.wp-jobs-form-title p{margin:4px 0 0;color:#64748b;font-size:13px;}
.wp-jobs-field{margin-bottom:14px;}
.wp-jobs-field label{display:block;margin:0 0 7px;color:#0f172a;font-size:13px;font-weight:900;}
.wp-jobs-help{margin:8px 0 0;color:#64748b;font-size:12px;line-height:1.5;}
@media(hover:hover){.wp-jobs-btn:hover,.wp-jobs-tabs a:hover,.wp-jobs-card:hover,.wp-jobs-app-card:hover{transform:translateY(-3px)}.wp-jobs-card:hover,.wp-jobs-app-card:hover{box-shadow:0 24px 62px rgba(15,23,42,.10);border-color:#ddd6fe;}}
@media(max-width:1180px){.wp-jobs-hero-content,.wp-jobs-apply-grid{grid-template-columns:1fr}.wp-jobs-summary-card{position:relative;top:auto}.wp-jobs-results-grid{grid-template-columns:1fr}.wp-jobs-hero-card{max-width:none}.wp-jobs-feature-grid{grid-template-columns:1fr 1fr}}
@media(max-width:760px){.wp-jobs-page{padding-bottom:88px}.wp-jobs-shell,.wp-jobs-header-inner{width:min(100%,calc(100vw - 24px))}.wp-jobs-header-inner{height:70px}.wp-jobs-header h1{font-size:20px}.wp-jobs-header-badge{display:none}.wp-jobs-back{width:38px;height:38px;border-radius:13px}.wp-jobs-hero{margin:16px 0 14px;padding:22px;border-radius:28px}.wp-jobs-hero h2{font-size:clamp(34px,11vw,46px);line-height:1.03}.wp-jobs-hero p{font-size:14px}.wp-jobs-hero-actions{display:grid;grid-template-columns:1fr}.wp-jobs-btn{width:100%}.wp-jobs-mini-stats{grid-template-columns:1fr}.wp-jobs-tabs{grid-template-columns:1fr;gap:9px}.wp-jobs-panel{padding:18px;border-radius:24px}.wp-jobs-panel-head{flex-direction:column}.wp-jobs-skill-form{align-items:stretch}.wp-jobs-results-head{align-items:flex-start;flex-direction:column}.wp-jobs-app-main{flex-direction:column}.wp-jobs-status{align-self:flex-start}.wp-jobs-empty{min-height:220px;padding:24px}.wp-jobs-card{padding:18px;border-radius:22px}.wp-jobs-summary-card,.wp-jobs-form-card{padding:20px;border-radius:24px}}
@media(max-width:390px){.wp-jobs-hero,.wp-jobs-panel,.wp-jobs-form-card,.wp-jobs-summary-card{padding:18px}.wp-jobs-chip,.wp-jobs-chip-btn{font-size:12px;padding:0 10px}.wp-jobs-card h3{font-size:18px}}

</style>

<main class="page wp-jobs-page">
    <header class="wp-jobs-header">
        <div class="wp-jobs-header-inner">
            <div class="wp-jobs-head-left">
                <a class="wp-jobs-back" href="{{ route('dashboard') }}">‹</a>
                <div>
                    <h1>Cari Pekerjaan</h1>
                    <p>Temukan pekerjaan impian Anda</p>
                </div>
            </div>
            <span class="wp-jobs-header-badge"><i data-lucide="briefcase-business"></i> WorkerPro Jobs</span>
        </div>
    </header>

    <section class="wp-jobs-shell">
        <div class="wp-jobs-hero">
            <div class="wp-jobs-hero-content">
                <div>
                    <span class="wp-jobs-kicker"><i data-lucide="sparkles"></i> Pusat Lowongan Karier</span>
                    <h2>Temukan pekerjaan yang cocok dengan skill Anda.</h2>
                    <p>Tambahkan keterampilan, cari rekomendasi lowongan, dan lamar pekerjaan langsung dari dashboard WorkerPro.</p>
                    <div class="wp-jobs-hero-actions">
                        <a href="#wp-job-search-panel" class="wp-jobs-btn wp-jobs-btn-primary">Mulai Pencarian <i data-lucide="arrow-down"></i></a>
                        <a href="{{ route('jobs.applications') }}" class="wp-jobs-btn wp-jobs-btn-ghost">Lihat Lamaran</a>
                    </div>
                </div>

                <aside class="wp-jobs-hero-card">
                    <div class="wp-jobs-hero-icon"><i data-lucide="target"></i></div>
                    <h3>Ringkasan Pencarian</h3>
                    <p>Skill yang Anda tambahkan akan membantu sistem menampilkan lowongan yang lebih relevan.</p>
                    <div class="wp-jobs-mini-stats">
                        <div class="wp-jobs-mini-stat"><b>{{ $skillCount }}</b><span>Skill aktif</span></div>
                        <div class="wp-jobs-mini-stat"><b>{{ $searched ? $jobCount : $visibleSuggestionCount }}</b><span>{{ $searched ? 'Lowongan ditemukan' : 'Saran skill' }}</span></div>
                    </div>
                </aside>
            </div>
        </div>

        <nav class="wp-jobs-tabs">
            <a class="active" href="{{ route('jobs.index') }}"><i data-lucide="search"></i> Cari Lowongan</a>
            <a href="{{ route('jobs.applications') }}"><i data-lucide="clipboard-list"></i> Lamaran Saya</a>
        </nav>

        <section id="wp-job-search-panel" class="wp-jobs-panel">
            <div class="wp-jobs-panel-head">
                <div>
                    <h3>Skill & Filter Lowongan</h3>
                    <p>Masukkan skill yang Anda miliki agar hasil pencarian lebih sesuai.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('jobs.skill.add') }}" class="wp-jobs-skill-form">
                @csrf
                <input class="wp-jobs-input" name="skill" placeholder="Tambah skill, contoh: Microsoft Office, Komunikasi, Analisis Data...">
                <button class="wp-jobs-add-btn" type="submit" aria-label="Tambah skill"><i data-lucide="plus"></i></button>
            </form>

            <p class="wp-jobs-chip-title">Saran skill:</p>
            <div class="wp-jobs-chip-wrap">
                @foreach($suggestions as $skill)
                    @if(!in_array(strtolower(trim($skill)), $selectedSkillsLower))
                        <form method="POST" action="{{ route('jobs.skill.add') }}" class="wp-jobs-chip-form">
                            @csrf
                            <input type="hidden" name="skill" value="{{ $skill }}">
                            <button type="submit" class="wp-jobs-chip-btn">+ {{ $skill }}</button>
                        </form>
                    @endif
                @endforeach

                @foreach($skills as $skill)
                    <span class="wp-jobs-chip wp-jobs-chip-active">{{ $skill }}</span>
                @endforeach
            </div>

            <a href="{{ route('jobs.index', ['search' => 1]) }}" class="wp-jobs-btn wp-jobs-btn-blue wp-jobs-search-submit">
                <i data-lucide="search"></i> Cari Lowongan
            </a>
        </section>

        @if($searched)
            <div class="wp-jobs-results-head">
                <div>
                    <h3>Rekomendasi Lowongan</h3>
                    <p>{{ $jobCount }} lowongan ditemukan berdasarkan skill Anda.</p>
                </div>
            </div>

            @forelse($jobs as $job)
                @if($loop->first)<div class="wp-jobs-results-grid">@endif
                    <article class="wp-jobs-card">
                        <div class="wp-jobs-card-top">
                            <div class="wp-jobs-card-icon"><i data-lucide="briefcase"></i></div>
                        </div>
                        <h3>{{ $job['title'] }}</h3>
                        <div class="wp-jobs-meta">
                            <span><i data-lucide="building-2"></i>{{ $job['company'] }}</span>
                            <span><i data-lucide="map-pin"></i>{{ $job['location'] }}</span>
                        </div>
                        <p class="wp-jobs-salary">{{ $job['salary'] }}</p>
                        <div class="wp-jobs-tag-wrap">
                            @foreach($job['tags'] as $tag)
                                <span class="wp-jobs-tag">{{ $tag }}</span>
                            @endforeach
                        </div>
                        <form method="GET" action="{{ route('jobs.apply.form') }}">
                            <input type="hidden" name="job_title" value="{{ $job['title'] }}">
                            <input type="hidden" name="company" value="{{ $job['company'] }}">
                            <input type="hidden" name="location" value="{{ $job['location'] }}">
                            <input type="hidden" name="salary" value="{{ $job['salary'] }}">
                            <button class="wp-jobs-btn wp-jobs-btn-blue" style="width:100%" type="submit">Lamar Sekarang <i data-lucide="send"></i></button>
                        </form>
                    </article>
                @if($loop->last)</div>@endif
            @empty
                <section class="wp-jobs-empty">
                    <div>
                        <div class="wp-jobs-empty-icon"><i data-lucide="search-x"></i></div>
                        <h3>Lowongan Tidak Ditemukan</h3>
                        <p>Coba tambahkan skill lain atau hapus filter skill yang terlalu spesifik.</p>
                    </div>
                </section>
            @endforelse
        @else
            <section class="wp-jobs-empty">
                <div>
                    <div class="wp-jobs-empty-icon"><i data-lucide="search"></i></div>
                    <h3>Mulai Pencarian</h3>
                    <p>Tambahkan keterampilan Anda untuk menemukan lowongan yang cocok.</p>
                </div>
            </section>
        @endif
    </section>
</main>
@endsection
