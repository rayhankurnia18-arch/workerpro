@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
@php
    $skills = $user->skills ?: [];
    $skillLookup = collect($skills)->map(fn($skill) => mb_strtolower(trim($skill)))->toArray();
    $skillCount = count($skills);
    $phoneDisplay = '-';

    if (!empty($user->phone)) {
        $phone = preg_replace('/[^0-9]/', '', $user->phone);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (str_starts_with($phone, '8')) {
            $phone = '62' . $phone;
        }

        if (str_starts_with($phone, '62')) {
            $localNumber = substr($phone, 2);

            if (strlen($localNumber) >= 10) {
                $phoneDisplay = '+62 ' .
                    substr($localNumber, 0, 3) . '-' .
                    substr($localNumber, 3, 4) . '-' .
                    substr($localNumber, 7);
            } else {
                $phoneDisplay = '+62 ' . $localNumber;
            }
        } else {
            $phoneDisplay = $user->phone;
        }
    }

    $profileSkillSuggestions = [
        'Microsoft Office',
        'Komunikasi',
        'Analisis Data',
        'Teamwork',
        'Administrasi',
        'Customer Service'
    ];

    $profileReadySteps = 0;
    if (filled($user->name) && filled($user->email)) $profileReadySteps++;
    if (filled($user->phone) || filled($user->city)) $profileReadySteps++;
    if ($skillCount > 0) $profileReadySteps++;
    $profileReadyPercent = round(($profileReadySteps / 3) * 100);
@endphp

<style>
/* WORKERPRO PROFILE MODERN - INLINE SAFE
   Dipasang langsung di Blade agar tidak polos jika cache CSS hosting belum refresh. */
html,body{overflow-x:hidden !important;background:#f6f7fb !important;}
.wp-profile-page,.wp-profile-page *{box-sizing:border-box;}
.wp-profile-page{min-height:100vh;padding-bottom:96px;background:radial-gradient(circle at 12% 0%,rgba(124,58,237,.13),transparent 30%),radial-gradient(circle at 88% 8%,rgba(37,99,235,.12),transparent 32%),linear-gradient(180deg,#f8f7ff 0%,#f8fafc 360px,#f6f7fb 100%);font-family:Inter,Arial,sans-serif;color:#0f172a;}
.wp-profile-shell{width:min(1440px,calc(100vw - 48px));margin:0 auto;}
.wp-profile-header{position:sticky;top:0;z-index:30;background:rgba(255,255,255,.86);backdrop-filter:blur(16px);border-bottom:1px solid rgba(226,232,240,.9);}
.wp-profile-header-inner{width:min(1440px,calc(100vw - 48px));height:76px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:16px;}
.wp-profile-title-wrap{display:flex;align-items:center;gap:14px;min-width:0;}
.wp-profile-back{width:42px;height:42px;border-radius:14px;display:grid;place-items:center;background:#fff;border:1px solid #e7eaf0;color:#0f172a;text-decoration:none;box-shadow:0 8px 18px rgba(15,23,42,.04);font-size:28px;line-height:1;}
.wp-profile-header h1{margin:0;font-size:22px;line-height:1;font-weight:950;letter-spacing:-.03em;}
.wp-profile-header p{margin:6px 0 0;color:#64748b;font-size:13px;}
.wp-profile-edit-btn{min-height:42px;padding:0 16px;border-radius:14px;display:inline-flex;align-items:center;justify-content:center;gap:8px;background:#fff;border:1px solid #e7eaf0;color:#111827;text-decoration:none;font-weight:850;box-shadow:0 8px 18px rgba(15,23,42,.04);}
.wp-profile-edit-btn svg,.wp-profile-edit-btn [data-lucide]{width:18px !important;height:18px !important;}
.wp-profile-main{padding:28px 0 42px;}
.wp-profile-hero{position:relative;overflow:hidden;border-radius:34px;background:radial-gradient(circle at 14% 10%,rgba(255,255,255,.28),transparent 22%),radial-gradient(circle at 92% 14%,rgba(255,255,255,.14),transparent 24%),linear-gradient(135deg,#2563eb 0%,#5b21b6 48%,#a21caf 100%);color:#fff;padding:32px;box-shadow:0 30px 90px rgba(88,28,135,.22);isolation:isolate;}
.wp-profile-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.075) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.075) 1px,transparent 1px);background-size:52px 52px;opacity:.45;mask-image:linear-gradient(180deg,#000,transparent 92%);pointer-events:none;}
.wp-profile-hero-top{position:relative;z-index:1;display:flex;justify-content:space-between;gap:24px;align-items:flex-start;}
.wp-profile-identity{display:flex;align-items:center;gap:20px;min-width:0;}
.wp-profile-avatar,.wp-profile-avatar-img{width:96px;height:96px;border-radius:30px;flex:0 0 96px;}
.wp-profile-avatar{display:grid;place-items:center;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.22);color:#fff;box-shadow:0 20px 55px rgba(15,23,42,.20);}
.wp-profile-avatar svg,.wp-profile-avatar [data-lucide]{width:42px !important;height:42px !important;stroke:#fff !important;}
.wp-profile-avatar-img{object-fit:cover;border:4px solid rgba(255,255,255,.35);box-shadow:0 20px 55px rgba(15,23,42,.24);background:rgba(255,255,255,.16);}
.wp-profile-name{margin:0 0 8px;font-size:clamp(28px,3.4vw,44px);line-height:1;letter-spacing:-.055em;font-weight:950;}
.wp-profile-bio{max-width:760px;margin:0;color:rgba(255,255,255,.86);font-size:16px;line-height:1.65;}
.wp-profile-ready{width:min(320px,100%);padding:18px;border-radius:24px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.18);backdrop-filter:blur(12px);box-shadow:inset 0 1px 0 rgba(255,255,255,.15);}
.wp-profile-ready small{display:block;color:rgba(255,255,255,.78);font-weight:800;margin-bottom:10px;}
.wp-profile-ready-row{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:10px;}
.wp-profile-ready-row b{font-size:30px;line-height:1;font-weight:950;letter-spacing:-.04em;}
.wp-profile-ready-row span{color:rgba(255,255,255,.78);font-size:12px;font-weight:750;}
.wp-profile-ready-line{height:10px;background:rgba(255,255,255,.20);border-radius:999px;overflow:hidden;}
.wp-profile-ready-line span{display:block;height:100%;width:var(--profile-ready);background:#fff;border-radius:999px;box-shadow:0 0 25px rgba(255,255,255,.60);}
.wp-profile-stats{position:relative;z-index:1;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-top:30px;}
.wp-profile-stat{min-height:118px;border-radius:24px;padding:20px;background:rgba(255,255,255,.13);border:1px solid rgba(255,255,255,.17);display:flex;align-items:center;gap:16px;box-shadow:inset 0 1px 0 rgba(255,255,255,.16);}
.wp-profile-stat-icon{width:52px;height:52px;border-radius:18px;display:grid;place-items:center;background:rgba(255,255,255,.18);color:#fff;flex:0 0 52px;}
.wp-profile-stat-icon svg,.wp-profile-stat-icon [data-lucide]{width:24px !important;height:24px !important;stroke:#fff !important;}
.wp-profile-stat b{display:block;font-size:30px;line-height:1;font-weight:950;letter-spacing:-.04em;}
.wp-profile-stat span{display:block;margin-top:6px;color:rgba(255,255,255,.78);font-size:13px;font-weight:750;}
.wp-profile-grid{display:grid;grid-template-columns:minmax(0,.76fr) minmax(0,1.24fr);gap:18px;margin-top:20px;align-items:start;}
.wp-profile-card{border-radius:28px;background:rgba(255,255,255,.92);border:1px solid #e7eaf0;box-shadow:0 16px 44px rgba(15,23,42,.065);padding:24px;overflow:hidden;}
.wp-profile-card-head{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:18px;}
.wp-profile-card-title{display:flex;align-items:center;gap:12px;}
.wp-profile-card-icon{width:48px;height:48px;border-radius:16px;display:grid;place-items:center;background:linear-gradient(135deg,#2563eb,#9333ea);color:#fff;box-shadow:0 12px 30px rgba(124,58,237,.20);flex:0 0 48px;}
.wp-profile-card-icon svg,.wp-profile-card-icon [data-lucide]{width:22px !important;height:22px !important;stroke:#fff !important;}
.wp-profile-card h3{margin:0;color:#111827;font-size:20px;font-weight:950;letter-spacing:-.025em;}
.wp-profile-card-sub{margin:5px 0 0;color:#64748b;font-size:13px;}
.wp-contact-list{display:grid;gap:12px;}
.wp-contact-item{display:flex;align-items:center;gap:13px;min-height:58px;padding:12px;border-radius:18px;background:#f8fafc;border:1px solid #edf0f6;}
.wp-contact-item span:first-child{width:38px;height:38px;border-radius:14px;display:grid;place-items:center;background:#f3e8ff;color:#7c3aed;flex:0 0 38px;}
.wp-contact-item svg,.wp-contact-item [data-lucide]{width:19px !important;height:19px !important;stroke:currentColor !important;}
.wp-contact-item b{display:block;font-size:12px;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8;margin-bottom:3px;}
.wp-contact-item p{margin:0;color:#111827;font-weight:750;overflow-wrap:anywhere;}
.wp-skill-list,.wp-skill-suggestions{display:flex;flex-wrap:wrap;gap:9px;}
.wp-skill-list{margin-bottom:16px;}
.wp-skill-chip{display:inline-flex;align-items:center;gap:7px;padding:9px 13px;border-radius:999px;background:#eef2ff;color:#4338ca;border:1px solid #c7d2fe;font-size:13px;font-weight:850;}
.wp-skill-chip::before{content:"";width:7px;height:7px;border-radius:999px;background:#6366f1;}
.wp-skill-empty{margin:0 0 14px;color:#64748b;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:18px;padding:16px;}
.wp-skill-saran-title{margin:0 0 10px;color:#64748b;font-size:13px;font-weight:900;}
.wp-skill-form{margin:0;display:inline-flex;}
.wp-skill-suggest-btn{border:1px solid #d8b4fe;background:#faf5ff;color:#6b21a8;border-radius:999px;padding:9px 13px;font-size:13px;font-weight:850;cursor:pointer;transition:.18s ease;}
.wp-skill-input-row{display:grid;grid-template-columns:1fr 54px;gap:10px;margin-top:18px;}
.wp-skill-input-row input{width:100%;height:52px;border:1px solid #d7dde6;border-radius:16px;padding:0 16px;background:#fff;color:#0f172a;}
.wp-skill-input-row button{width:54px;height:52px;border:0;border-radius:16px;background:linear-gradient(135deg,#2563eb,#9333ea);color:#fff;font-size:22px;font-weight:950;cursor:pointer;box-shadow:0 12px 28px rgba(37,99,235,.22);}
.wp-admin-panel{grid-column:1/-1;}
.wp-admin-head{display:flex;align-items:center;gap:14px;margin-bottom:18px;}
.wp-admin-icon{width:54px;height:54px;border-radius:18px;background:linear-gradient(135deg,#2563eb,#9333ea);color:#fff;display:grid;place-items:center;box-shadow:0 12px 28px rgba(124,58,237,.22);}
.wp-admin-icon svg,.wp-admin-icon [data-lucide]{width:24px !important;height:24px !important;stroke:#fff !important;}
.wp-admin-head h3{margin:0 0 5px;font-size:22px;font-weight:950;letter-spacing:-.03em;}
.wp-admin-head p{margin:0;color:#64748b;}
.wp-admin-actions{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;}
.wp-admin-action{min-height:150px;padding:18px;border-radius:22px;background:#fff;border:1px solid #e7eaf0;color:inherit;text-decoration:none;box-shadow:0 10px 26px rgba(15,23,42,.045);transition:.2s ease;}
.wp-admin-action-icon{width:48px;height:48px;border-radius:16px;display:grid;place-items:center;color:#fff;margin-bottom:16px;background:var(--admin-color,#2563eb);box-shadow:0 10px 22px var(--admin-shadow,rgba(37,99,235,.22));}
.wp-admin-action-icon svg,.wp-admin-action-icon [data-lucide]{width:22px !important;height:22px !important;stroke:#fff !important;}
.wp-admin-action h4{margin:0 0 6px;font-size:16px;font-weight:950;color:#111827;}
.wp-admin-action p{margin:0;color:#64748b;font-size:13px;line-height:1.45;}
.wp-admin-summary{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:10px;margin-top:16px;}
.wp-admin-summary div{border-radius:18px;background:#f8fafc;border:1px solid #edf0f6;padding:16px;text-align:center;}
.wp-admin-summary b{display:block;color:#2563eb;font-size:26px;font-weight:950;line-height:1;}
.wp-admin-summary span{display:block;margin-top:7px;color:#64748b;font-size:12px;font-weight:750;}
.wp-history-list{display:grid;gap:12px;}
.wp-history-item{display:flex;align-items:center;gap:14px;padding:16px;border-radius:20px;background:#f0fdf4;border:1px solid #bbf7d0;}
.wp-history-check{width:42px;height:42px;border-radius:999px;background:#16a34a;color:#fff;display:grid;place-items:center;flex:0 0 42px;}
.wp-history-check svg,.wp-history-check [data-lucide]{width:20px !important;height:20px !important;stroke:#fff !important;}
.wp-history-item b{display:block;color:#111827;font-size:15px;}
.wp-history-item p{margin:4px 0 0;color:#64748b;}
.wp-history-badge{margin-left:auto;display:inline-flex;align-items:center;justify-content:center;padding:7px 11px;border-radius:999px;background:#dcfce7;color:#16a34a;font-size:12px;font-weight:900;}
.wp-empty-state{min-height:132px;display:grid;place-items:center;text-align:center;color:#64748b;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:20px;}
.wp-logout-card{grid-column:1/-1;background:linear-gradient(135deg,#fff7f7,#fff);border-color:#fecaca;}
.wp-logout-card h3{color:#991b1b;}
.wp-logout-card p{margin:0 0 16px;color:#64748b;}
.wp-logout-btn{width:100%;height:54px;border:0;border-radius:16px;background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;font-weight:950;font-size:15px;cursor:pointer;box-shadow:0 14px 30px rgba(239,68,68,.18);}
@media(hover:hover){.wp-profile-back:hover,.wp-profile-edit-btn:hover,.wp-skill-suggest-btn:hover,.wp-admin-action:hover,.wp-logout-btn:hover{transform:translateY(-2px)}.wp-admin-action:hover{border-color:#ddd6fe;box-shadow:0 18px 44px rgba(15,23,42,.08)}}
@media(max-width:1180px){.wp-profile-hero-top{flex-direction:column}.wp-profile-ready{width:100%}.wp-profile-grid{grid-template-columns:1fr}.wp-admin-actions{grid-template-columns:repeat(2,minmax(0,1fr))}.wp-admin-summary{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:760px){.wp-profile-shell,.wp-profile-header-inner{width:min(100%,calc(100vw - 24px));}.wp-profile-header-inner{height:68px}.wp-profile-header h1{font-size:19px}.wp-profile-header p{font-size:12px}.wp-profile-edit-btn{padding:0 12px;font-size:13px}.wp-profile-main{padding:18px 0 28px}.wp-profile-hero{padding:22px;border-radius:28px}.wp-profile-identity{align-items:flex-start;gap:14px}.wp-profile-avatar,.wp-profile-avatar-img{width:72px;height:72px;border-radius:22px;flex-basis:72px}.wp-profile-name{font-size:30px}.wp-profile-bio{font-size:14px}.wp-profile-stats{grid-template-columns:1fr;gap:10px;margin-top:20px}.wp-profile-stat{min-height:88px}.wp-profile-card{border-radius:24px;padding:18px}.wp-profile-card-head{align-items:flex-start;flex-direction:column}.wp-skill-input-row{grid-template-columns:1fr 50px}.wp-admin-actions,.wp-admin-summary{grid-template-columns:1fr}.wp-history-item{align-items:flex-start}.wp-history-badge{margin-left:0}.wp-profile-grid{gap:14px}.wp-contact-item{align-items:flex-start}.wp-profile-back{width:38px;height:38px}.wp-profile-title-wrap{gap:10px}}

/* =========================================================
   wp-v51-profile-skill-delete-fix-20260528
   Skill bisa dihapus.
   - Default suggestion akan muncul lagi setelah dihapus.
   - Skill custom yang diketik user hilang dan tidak masuk saran.
   ========================================================= */
.wp-skill-remove-form {
    display: inline-flex;
    margin: 0;
    padding: 0;
}

.wp-skill-remove-chip {
    border: 1px solid #bfdbfe;
    background: #eef4ff;
    color: #4f46e5;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: .18s ease;
}

.wp-skill-remove-chip span:first-child {
    line-height: 1;
}

.wp-skill-remove-x {
    width: 18px;
    height: 18px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(79, 70, 229, .10);
    color: #4f46e5;
    font-size: 15px;
    font-weight: 950;
    line-height: 1;
}

.wp-skill-remove-chip:hover {
    border-color: #fecaca;
    background: #fff1f2;
    color: #dc2626;
    transform: translateY(-1px);
}

.wp-skill-remove-chip:hover .wp-skill-remove-x {
    background: #fee2e2;
    color: #dc2626;
}

.wp-skill-remove-chip:active {
    transform: scale(.98);
}

/* marker: wp-v51-profile-skill-delete-fix-20260528 */

</style>

<header class="wp-profile-header">
    <div class="wp-profile-header-inner">
        <div class="wp-profile-title-wrap">
            <a class="wp-profile-back" href="{{ route('dashboard') }}">‹</a>
            <div>
                <h1>Profil Saya</h1>
                <p>Kelola data & keterampilan</p>
            </div>
        </div>

        <a href="{{ route('profile.edit') }}" class="wp-profile-edit-btn">
            <i data-lucide="pencil"></i>
            Edit
        </a>
    </div>
</header>

<main class="wp-profile-page">
    <div class="wp-profile-shell wp-profile-main">
        <section class="wp-profile-hero">
            <div class="wp-profile-hero-top">
                <div class="wp-profile-identity">
                    @if($user->photo)
                        <img 
                            src="{{ asset('storage/' . $user->photo) }}" 
                            alt="Foto Profil" 
                            class="wp-profile-avatar-img"
                        >
                    @else
                        <div class="wp-profile-avatar">
                            <i data-lucide="user"></i>
                        </div>
                    @endif

                    <div>
                        <h2 class="wp-profile-name">{{ $user->name }}</h2>
                        <p class="wp-profile-bio">
                            {{ $user->bio ?: 'Profesional muda yang siap mengembangkan keterampilan digital bersama WorkerPro.' }}
                        </p>
                    </div>
                </div>

                <div class="wp-profile-ready">
                    <small>Kesiapan Profil</small>
                    <div class="wp-profile-ready-row">
                        <b>{{ $profileReadyPercent }}%</b>
                        <span>{{ 3 - $profileReadySteps }} langkah tersisa</span>
                    </div>
                    <div class="wp-profile-ready-line" style="--profile-ready: {{ $profileReadyPercent }}%;">
                        <span></span>
                    </div>
                </div>
            </div>

            <div class="wp-profile-stats">
                <div class="wp-profile-stat">
                    <div class="wp-profile-stat-icon"><i data-lucide="graduation-cap"></i></div>
                    <div>
                        <b>{{ $completedLessons }}</b>
                        <span>Pelatihan selesai</span>
                    </div>
                </div>

                <div class="wp-profile-stat">
                    <div class="wp-profile-stat-icon"><i data-lucide="award"></i></div>
                    <div>
                        <b>{{ $certificates }}</b>
                        <span>Sertifikat digital</span>
                    </div>
                </div>

                <div class="wp-profile-stat">
                    <div class="wp-profile-stat-icon"><i data-lucide="sparkles"></i></div>
                    <div>
                        <b>{{ $skillCount }}</b>
                        <span>Skill aktif</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="wp-profile-grid">
            @if(auth()->user()->is_admin)
                @php
                    $totalJobs = \App\Models\Job::count();

                    $totalApplications = \App\Models\Application::count();
                    $processedApplications = \App\Models\Application::where('status', 'Diproses')->count();
                    $acceptedApplications = \App\Models\Application::where('status', 'Diterima')->count();

                    $totalClaims = 0;
                    $processedClaims = 0;
                    $acceptedClaims = 0;
                    $rejectedClaims = 0;

                    if (\Illuminate\Support\Facades\Schema::hasTable('benefit_claims')) {
                        $totalClaims = \App\Models\BenefitClaim::count();
                        $processedClaims = \App\Models\BenefitClaim::where('status', 'Diproses')->count();
                        $acceptedClaims = \App\Models\BenefitClaim::where('status', 'Diterima')->count();
                        $rejectedClaims = \App\Models\BenefitClaim::where('status', 'Ditolak')->count();
                    }
                @endphp

                <section class="wp-profile-card wp-admin-panel">
                    <div class="wp-admin-head">
                        <div class="wp-admin-icon"><i data-lucide="settings"></i></div>
                        <div>
                            <h3>Panel Admin</h3>
                            <p>Kelola lowongan pekerjaan, lamaran pengguna, dan ajuan jaminan.</p>
                        </div>
                    </div>

                    <div class="wp-admin-actions">
                        <a href="{{ route('admin.dashboard') }}" class="wp-admin-action">
                            <div class="wp-admin-action-icon" style="--admin-color:#2563eb;--admin-shadow:rgba(37,99,235,.22)">
                                <i data-lucide="bar-chart-3"></i>
                            </div>
                            <h4>Dashboard</h4>
                            <p>Lihat ringkasan admin</p>
                        </a>

                        <a href="{{ route('admin.jobs') }}" class="wp-admin-action">
                            <div class="wp-admin-action-icon" style="--admin-color:#10b981;--admin-shadow:rgba(16,185,129,.22)">
                                <i data-lucide="briefcase"></i>
                            </div>
                            <h4>Kelola Lowongan</h4>
                            <p>{{ $totalJobs }} lowongan tersedia</p>
                        </a>

                        <a href="{{ route('admin.jobs.create') }}" class="wp-admin-action">
                            <div class="wp-admin-action-icon" style="--admin-color:#f97316;--admin-shadow:rgba(249,115,22,.22)">
                                <i data-lucide="plus"></i>
                            </div>
                            <h4>Tambah Lowongan</h4>
                            <p>Buat lowongan pekerjaan baru</p>
                        </a>

                        <a href="{{ route('admin.applications') }}" class="wp-admin-action">
                            <div class="wp-admin-action-icon" style="--admin-color:#9333ea;--admin-shadow:rgba(147,51,234,.22)">
                                <i data-lucide="file-text"></i>
                            </div>
                            <h4>Kelola Lamaran</h4>
                            <p>{{ $totalApplications }} lamaran masuk</p>
                        </a>

                        <a href="{{ route('admin.benefit.claims') }}" class="wp-admin-action">
                            <div class="wp-admin-action-icon" style="--admin-color:#0ea5e9;--admin-shadow:rgba(14,165,233,.22)">
                                <i data-lucide="shield"></i>
                            </div>
                            <h4>Ajuan Jaminan</h4>
                            <p>{{ $totalClaims }} ajuan masuk</p>
                        </a>
                    </div>

                    <div class="wp-admin-summary">
                        <div><b>{{ $processedApplications }}</b><span>Lamaran Diproses</span></div>
                        <div><b>{{ $acceptedApplications }}</b><span>Lamaran Diterima</span></div>
                        <div><b>{{ $processedClaims }}</b><span>Ajuan Diproses</span></div>
                        <div><b>{{ $acceptedClaims }}</b><span>Ajuan Diterima</span></div>
                        <div><b>{{ $rejectedClaims }}</b><span>Ajuan Ditolak</span></div>
                    </div>
                </section>
            @endif

            <section class="wp-profile-card">
                <div class="wp-profile-card-head">
                    <div class="wp-profile-card-title">
                        <div class="wp-profile-card-icon"><i data-lucide="contact"></i></div>
                        <div>
                            <h3>Informasi Kontak</h3>
                            <p class="wp-profile-card-sub">Data utama untuk akun WorkerPro</p>
                        </div>
                    </div>
                </div>

                <div class="wp-contact-list">
                    <div class="wp-contact-item">
                        <span><i data-lucide="mail"></i></span>
                        <div>
                            <b>Email</b>
                            <p>{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="wp-contact-item">
                        <span><i data-lucide="phone"></i></span>
                        <div>
                            <b>Telepon</b>
                            <p>{{ $phoneDisplay }}</p>
                        </div>
                    </div>

                    <div class="wp-contact-item">
                        <span><i data-lucide="map-pin"></i></span>
                        <div>
                            <b>Lokasi</b>
                            <p>{{ $user->city ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="wp-profile-card">
                <div class="wp-profile-card-head">
                    <div class="wp-profile-card-title">
                        <div class="wp-profile-card-icon"><i data-lucide="badge-check"></i></div>
                        <div>
                            <h3>Keterampilan</h3>
                            <p class="wp-profile-card-sub">Skill yang membantu pencocokan lowongan</p>
                        </div>
                    </div>
                </div>

                @if(count($skills))
                    <div class="wp-skill-list">
                        @foreach($skills as $skill)
                            <form method="POST" action="{{ route('profile.skill.add') }}" class="wp-skill-remove-form">
                                @csrf
                                <input type="hidden" name="mode" value="remove">
                                <input type="hidden" name="skill" value="{{ $skill }}">
                                <button type="submit" class="wp-skill-chip wp-skill-remove-chip" title="Hapus {{ $skill }}">
                                    <span>{{ $skill }}</span>
                                    <span class="wp-skill-remove-x" aria-hidden="true">×</span>
                                </button>
                            </form>
                        @endforeach
                    </div>
                @else
                    <p class="wp-skill-empty">Belum ada skill ditambahkan.</p>
                @endif

                <p class="wp-skill-saran-title">Saran skill:</p>

                <div class="wp-skill-suggestions">
                    @foreach($profileSkillSuggestions as $skill)
                        @if(!in_array(mb_strtolower($skill), $skillLookup))
                            <form method="POST" action="{{ route('profile.skill.add') }}" class="wp-skill-form">
                                @csrf
                                <input type="hidden" name="mode" value="add">
                                <input type="hidden" name="skill" value="{{ $skill }}">
                                <button type="submit" class="wp-skill-suggest-btn">+ {{ $skill }}</button>
                            </form>
                        @endif
                    @endforeach
                </div>

                <form method="POST" action="{{ route('profile.skill.add') }}" class="wp-skill-input-row">
                    @csrf
                    <input type="hidden" name="mode" value="add">
                    <input name="skill" placeholder="Tambah skill baru">
                    <button type="submit">+</button>
                </form>
            </section>

            <section class="wp-profile-card" style="grid-column:1/-1">
                <div class="wp-profile-card-head">
                    <div class="wp-profile-card-title">
                        <div class="wp-profile-card-icon"><i data-lucide="history"></i></div>
                        <div>
                            <h3>Riwayat Pelatihan</h3>
                            <p class="wp-profile-card-sub">Aktivitas pembelajaran terbaru</p>
                        </div>
                    </div>
                </div>

                <div class="wp-history-list">
                    @forelse($latestAttempts as $attempt)
                        <div class="wp-history-item">
                            <span class="wp-history-check"><i data-lucide="check"></i></span>

                            <div>
                                <b>Keterampilan Digital</b>
                                <p>Skor: {{ $attempt->score }}/{{ $attempt->total_questions }}</p>
                            </div>

                            <span class="wp-history-badge">Selesai</span>
                        </div>
                    @empty
                        <div class="wp-empty-state">
                            Belum ada riwayat pelatihan.
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="wp-profile-card wp-logout-card">
                <h3>Akun</h3>
                <p>Keluar dari akun WorkerPro di perangkat ini.</p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="wp-logout-btn">Logout</button>
                </form>
            </section>
        </div>
    </div>
</main>
@endsection
