@extends('layouts.app')

@section('title', 'WorkerPro - Beranda')

@section('content')
@php
    $user = auth()->user();
    $displayName = $user->name ?? 'Sobat WorkerPro';
    $firstName = trim(explode(' ', $displayName)[0] ?? 'Sobat');

    $userId = auth()->id();

    $applications = collect();
    if (\Illuminate\Support\Facades\Schema::hasTable('applications')) {
        $applications = \App\Models\Application::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();
    }

    $benefitClaims = collect();
    if (\Illuminate\Support\Facades\Schema::hasTable('benefit_claims')) {
        $benefitClaims = \App\Models\BenefitClaim::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();
    }

    $notifications = collect();

    foreach ($applications as $application) {
        $rawStatus = $application->status ?? 'Diproses';
        $statusKey = strtolower(trim($rawStatus));

        $statusText = match($statusKey) {
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
            default => 'Diproses',
        };

        $notifications->push([
            'type' => 'Lamaran Kerja',
            'title' => $application->job_title ?? 'Lamaran Pekerjaan',
            'status' => $statusText,
            'message' => match($statusText) {
                'Diterima' => 'Selamat, lamaran kamu diterima oleh admin.',
                'Ditolak' => 'Maaf, lamaran kamu ditolak oleh admin.',
                default => 'Lamaran kamu sedang diproses oleh admin.',
            },
            'time' => $application->updated_at,
            'icon' => match($statusText) {
                'Diterima' => 'check-circle',
                'Ditolak' => 'x-circle',
                default => 'clock',
            },
            'color' => match($statusText) {
                'Diterima' => 'notif-accepted',
                'Ditolak' => 'notif-rejected',
                default => 'notif-processing',
            },
            'bgColor' => match($statusText) {
                'Diterima' => '#16a34a',
                'Ditolak' => '#dc2626',
                default => '#f97316',
            },
        ]);
    }

    foreach ($benefitClaims as $claim) {
        $rawStatus = $claim->status ?? 'Diproses';
        $statusKey = strtolower(trim($rawStatus));

        $statusText = match($statusKey) {
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
            default => 'Diproses',
        };

        $notifications->push([
            'type' => 'Ajuan BPJS',
            'title' => $claim->claim_type ?? 'BPJS Kesehatan',
            'status' => $statusText,
            'message' => match($statusText) {
                'Diterima' => 'Selamat, ajuan BPJS kamu diterima oleh admin.',
                'Ditolak' => 'Maaf, ajuan BPJS kamu ditolak oleh admin.',
                default => 'Ajuan BPJS kamu sedang diproses oleh admin.',
            },
            'time' => $claim->updated_at,
            'icon' => match($statusText) {
                'Diterima' => 'check-circle',
                'Ditolak' => 'x-circle',
                default => 'clock',
            },
            'color' => match($statusText) {
                'Diterima' => 'notif-accepted',
                'Ditolak' => 'notif-rejected',
                default => 'notif-processing',
            },
            'bgColor' => match($statusText) {
                'Diterima' => '#16a34a',
                'Ditolak' => '#dc2626',
                default => '#f97316',
            },
        ]);
    }

    $notifications = $notifications
        ->sortByDesc('time')
        ->take(6)
        ->values();

    $notifCount = $notifications->count();

    $notifKey = 'user-' . $userId .
        '-notif-' . $notifications
            ->map(fn($item) => $item['type'] . '-' . $item['status'] . '-' . optional($item['time'])->timestamp)
            ->join('|');

    /*
    |--------------------------------------------------------------------------
    | Progress Karier Dinamis
    |--------------------------------------------------------------------------
    | Progress tidak lagi hardcoded 68%.
    | Nilai dihitung dari 3 langkah utama:
    | 1. Profil dasar terisi
    | 2. User sudah mulai/menyelesaikan asesmen atau pelatihan
    | 3. User sudah pernah mengajukan/aktif pada perlindungan sosial
    */
    $profileSignals = [
        filled(data_get($user, 'name')),
        filled(data_get($user, 'email')),
        filled(data_get($user, 'phone')),
        filled(data_get($user, 'phone_number')),
        filled(data_get($user, 'address')),
        filled(data_get($user, 'skills')),
        filled(data_get($user, 'skill')),
        filled(data_get($user, 'profile_photo_path')),
        filled(data_get($user, 'photo')),
        filled(data_get($user, 'avatar')),
    ];

    $profileComplete = collect($profileSignals)->filter()->count() >= 2;

    $assessmentComplete = filled(data_get($user, 'assessment_completed_at'))
        || filled(data_get($user, 'skill_assessment_completed'))
        || filled(data_get($user, 'assessment_score'))
        || filled(data_get($user, 'course_completed_at'));

    $assessmentTables = [
        'quiz_results',
        'assessment_results',
        'assessments',
        'course_progress',
        'lesson_progress',
        'certificates',
    ];

    foreach ($assessmentTables as $table) {
        if ($assessmentComplete) {
            break;
        }

        if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
            $userColumn = collect(['user_id', 'userId', 'user'])->first(
                fn ($column) => \Illuminate\Support\Facades\Schema::hasColumn($table, $column)
            );

            if ($userColumn) {
                $assessmentComplete = \Illuminate\Support\Facades\DB::table($table)
                    ->where($userColumn, $userId)
                    ->exists();
            }
        }
    }

    $socialComplete = filled(data_get($user, 'bpjs_claimed_at'))
        || filled(data_get($user, 'bpjs_claimed'))
        || filled(data_get($user, 'jaminan_sosial_status'))
        || filled(data_get($user, 'benefit_claimed_at'));

    if (!$socialComplete && \Illuminate\Support\Facades\Schema::hasTable('benefit_claims')) {
        $benefitUserColumn = collect(['user_id', 'userId', 'user'])->first(
            fn ($column) => \Illuminate\Support\Facades\Schema::hasColumn('benefit_claims', $column)
        );

        if ($benefitUserColumn) {
            $benefitQuery = \Illuminate\Support\Facades\DB::table('benefit_claims')
                ->where($benefitUserColumn, $userId);

            if (\Illuminate\Support\Facades\Schema::hasColumn('benefit_claims', 'status')) {
                $benefitQuery->whereIn('status', [
                    'Diterima',
                    'diterima',
                    'Aktif',
                    'aktif',
                    'Approved',
                    'approved',
                    'Diproses',
                    'diproses',
                ]);
            }

            $socialComplete = $benefitQuery->exists();
        }
    }

    $careerSteps = [
        [
            'label' => 'Lengkapi data profil',
            'done' => $profileComplete,
            'url' => route('profile.show'),
            'icon' => 'user-check',
        ],
        [
            'label' => 'Ikuti asesmen skill',
            'done' => $assessmentComplete,
            'url' => route('courses.assessment'),
            'icon' => 'book-open-check',
        ],
        [
            'label' => 'Cek perlindungan sosial',
            'done' => $socialComplete,
            'url' => route('benefits.index'),
            'icon' => 'shield-check',
        ],
    ];

    $completedSteps = collect($careerSteps)->where('done', true)->count();
    $totalSteps = count($careerSteps);
    $careerProgress = $totalSteps > 0 ? (int) round(($completedSteps / $totalSteps) * 100) : 0;
    $remainingSteps = max($totalSteps - $completedSteps, 0);

    $careerProgressTitle = match (true) {
        $careerProgress >= 100 => 'Profil sudah lengkap',
        $careerProgress >= 67 => 'Hampir selesai',
        $careerProgress >= 33 => 'Profil mulai siap',
        default => 'Mulai lengkapi profil',
    };

    $careerProgressText = $remainingSteps === 0
        ? 'Semua langkah utama selesai'
        : $remainingSteps . ' langkah berikutnya tersedia';

@endphp


<style>
/* WORKERPRO BERANDA MODERN - INLINE FIX
   Ini sengaja ditanam langsung di Blade supaya tampilan tidak polos walaupun cache CSS hosting belum refresh. */
html, body{margin:0 !important; overflow-x:hidden !important;}
body{background:#f6f7fb !important;}
main.wp-home-page{font-family:Inter,Arial,sans-serif !important;}
main.wp-home-page, main.wp-home-page *{box-sizing:border-box;}
main.wp-home-page a{text-decoration:none;color:inherit;}
.wp-home-page{
  min-height:100vh;
  padding-bottom:94px;
  background:
    radial-gradient(circle at 12% 0%, rgba(124,58,237,.14), transparent 28%),
    radial-gradient(circle at 90% 10%, rgba(37,99,235,.12), transparent 28%),
    linear-gradient(180deg,#f5f3ff 0%,#f8fafc 360px,#f6f7fb 100%);
  color:#0f172a;
  overflow-x:hidden;
}
.wp-home-hero{
  position:relative;
  overflow:hidden;
  background:
    radial-gradient(circle at 9% 24%, rgba(255,255,255,.22), transparent 18%),
    radial-gradient(circle at 86% 20%, rgba(255,255,255,.16), transparent 18%),
    linear-gradient(135deg,#1d4ed8 0%,#5b21b6 48%,#9333ea 100%);
  color:#fff;
  padding:28px 18px 48px;
  isolation:isolate;
}
.wp-home-hero::before{
  content:"";
  position:absolute;
  inset:0;
  background-image:
    linear-gradient(rgba(255,255,255,.07) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,.07) 1px, transparent 1px);
  background-size:54px 54px;
  mask-image:linear-gradient(180deg,#000,transparent 90%);
  opacity:.45;
  pointer-events:none;
}
.wp-home-bg-orb{
  position:absolute;
  width:360px;
  height:360px;
  border-radius:999px;
  filter:blur(8px);
  pointer-events:none;
  opacity:.18;
  z-index:-1;
}
.wp-home-bg-orb-one{
  left:-120px;
  top:80px;
  background:#fff;
}
.wp-home-bg-orb-two{
  right:-110px;
  bottom:-130px;
  background:#fb7185;
}
.wp-home-shell,
.wp-home-container{
  width:min(1440px, calc(100vw - 48px));
  margin:0 auto;
  position:relative;
  z-index:1;
}
.wp-home-topbar{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:18px;
  margin-bottom:38px;
}
.wp-home-brand{
  display:flex;
  align-items:center;
  gap:14px;
}
.wp-home-brand-mark{
  width:52px;
  height:52px;
  border-radius:18px;
  display:grid;
  place-items:center;
  color:#fff;
  background:rgba(255,255,255,.16);
  border:1px solid rgba(255,255,255,.22);
  box-shadow:0 18px 44px rgba(15,23,42,.18);
  backdrop-filter:blur(12px);
}
.wp-home-brand-mark svg,
.wp-home-brand-mark [data-lucide]{
  width:26px !important;
  height:26px !important;
  stroke:#fff !important;
}
.wp-home-brand h1{
  margin:0;
  font-size:24px;
  line-height:1;
  font-weight:900;
  letter-spacing:-.03em;
}
.wp-home-brand p{
  margin:6px 0 0;
  color:rgba(255,255,255,.78);
  font-size:13px;
  font-weight:650;
}
.wp-home-notif{
  position:relative !important;
  z-index:50 !important;
}
.wp-home-bell{
  width:48px;
  height:48px;
  border-radius:999px;
  display:grid !important;
  place-items:center;
  color:#fff;
  background:rgba(255,255,255,.15);
  border:1px solid rgba(255,255,255,.20);
  cursor:pointer;
  backdrop-filter:blur(12px);
  box-shadow:0 14px 35px rgba(15,23,42,.16);
}
.wp-home-bell svg,
.wp-home-bell [data-lucide]{
  width:22px !important;
  height:22px !important;
  stroke:#fff !important;
}
.wp-home-bell .notif-dot{
  top:6px !important;
  right:6px !important;
  border-color:#5b21b6 !important;
}
.wp-home-hero-grid{
  display:grid;
  grid-template-columns:minmax(0,1.05fr) minmax(360px,470px);
  gap:28px;
  align-items:stretch;
}
.wp-home-copy{
  min-height:430px;
  padding:34px;
  border-radius:34px;
  background:linear-gradient(135deg,rgba(255,255,255,.18),rgba(255,255,255,.07));
  border:1px solid rgba(255,255,255,.18);
  box-shadow:0 26px 80px rgba(15,23,42,.20);
  backdrop-filter:blur(14px);
}
.wp-home-kicker{
  display:inline-flex;
  align-items:center;
  gap:9px;
  min-height:38px;
  padding:0 14px;
  border-radius:999px;
  background:rgba(255,255,255,.16);
  border:1px solid rgba(255,255,255,.24);
  color:#fff;
  font-size:13px;
  font-weight:900;
  letter-spacing:.01em;
}
.wp-home-kicker svg,
.wp-home-kicker [data-lucide]{
  width:17px !important;
  height:17px !important;
  stroke:#fff !important;
}
.wp-home-copy h2{
  margin:28px 0 18px;
  max-width:850px;
  font-size:clamp(42px,5.2vw,76px);
  line-height:.98;
  letter-spacing:-.065em;
  font-weight:950;
}
.wp-home-copy p{
  max-width:780px;
  margin:0;
  color:rgba(255,255,255,.84);
  font-size:17px;
  line-height:1.7;
}
.wp-home-actions{
  display:flex;
  align-items:center;
  gap:12px;
  flex-wrap:wrap;
  margin-top:28px;
}
.wp-home-btn{
  min-height:54px;
  padding:0 22px;
  border-radius:16px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:9px;
  font-size:15px;
  font-weight:900;
  transition:.22s ease;
}
.wp-home-btn-primary{
  background:#fff;
  color:#5b21b6;
  box-shadow:0 20px 45px rgba(15,23,42,.22);
}
.wp-home-btn-ghost{
  color:#fff;
  background:rgba(255,255,255,.12);
  border:1px solid rgba(255,255,255,.22);
}
.wp-home-btn svg,
.wp-home-btn [data-lucide]{
  width:19px !important;
  height:19px !important;
}
.wp-home-btn-primary svg,
.wp-home-btn-primary [data-lucide]{
  stroke:#5b21b6 !important;
}
.wp-home-stats{
  display:grid;
  grid-template-columns:repeat(3, minmax(0,1fr));
  gap:12px;
  margin-top:34px;
}
.wp-home-stat-card{
  min-height:112px;
  border-radius:22px;
  padding:18px;
  background:rgba(255,255,255,.13);
  border:1px solid rgba(255,255,255,.16);
  box-shadow:inset 0 1px 0 rgba(255,255,255,.18);
}
.wp-home-stat-card svg,
.wp-home-stat-card [data-lucide]{
  width:24px !important;
  height:24px !important;
  stroke:#fff !important;
  margin-bottom:13px;
}
.wp-home-stat-card b{
  display:block;
  font-size:26px;
  line-height:1;
  font-weight:950;
  letter-spacing:-.03em;
}
.wp-home-stat-card span{
  display:block;
  margin-top:6px;
  color:rgba(255,255,255,.76);
  font-size:13px;
  font-weight:650;
}
.wp-home-progress-card{
  border-radius:34px;
  background:rgba(255,255,255,.96);
  color:#101828;
  padding:30px;
  box-shadow:0 28px 90px rgba(15,23,42,.22);
  border:1px solid rgba(255,255,255,.50);
  align-self:stretch;
  display:flex;
  flex-direction:column;
  justify-content:center;
}
.wp-home-card-label{
  width:max-content;
  padding:9px 13px;
  border-radius:999px;
  background:#f3e8ff;
  color:#7c3aed;
  font-size:12px;
  font-weight:900;
  margin-bottom:20px;
}
.wp-home-progress-card h3{
  margin:0;
  font-size:34px;
  line-height:1.05;
  letter-spacing:-.05em;
  font-weight:950;
}
.wp-home-progress-card p{
  margin:12px 0 0;
  color:#64748b;
  line-height:1.65;
  font-size:14px;
}
.wp-home-progress-meter{
  display:flex;
  align-items:center;
  gap:16px;
  margin:26px 0 22px;
  padding:16px;
  border-radius:22px;
  background:linear-gradient(135deg,#faf5ff,#eff6ff);
  border:1px solid #e9d5ff;
}
.wp-home-progress-circle{
  width:74px;
  height:74px;
  border-radius:50%;
  display:grid;
  place-items:center;
  flex:0 0 74px;
  background:
    radial-gradient(circle at center,#fff 55%,transparent 57%),
    conic-gradient(#7c3aed 0 var(--wp-career-progress, 0%),#e9d5ff var(--wp-career-progress, 0%) 100%);
  color:#6d28d9;
  font-weight:950;
  box-shadow:0 10px 24px rgba(124,58,237,.18);
}
.wp-home-progress-meter b{
  display:block;
  color:#111827;
  font-size:16px;
  margin-bottom:4px;
}
.wp-home-progress-meter span{
  color:#64748b;
  font-size:13px;
}
.wp-home-task-list{
  display:grid;
  gap:10px;
}
.wp-home-task-list a{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
  min-height:54px;
  padding:0 14px;
  border-radius:16px;
  background:#fff;
  border:1px solid #e7eaf0;
  color:#334155;
  font-weight:800;
  transition:.2s ease;
}
.wp-home-task-list span{
  display:flex;
  align-items:center;
  gap:10px;
}
.wp-home-task-list svg,
.wp-home-task-list [data-lucide]{
  width:20px !important;
  height:20px !important;
  color:#7c3aed;
  stroke:#7c3aed;
}
.wp-home-container{
  padding:34px 0 38px;
}
.wp-home-section-head{
  display:flex;
  justify-content:space-between;
  align-items:flex-end;
  gap:18px;
  margin-bottom:18px;
}
.wp-home-section-head span,
.wp-home-panel-title span{
  display:inline-block;
  color:#7c3aed;
  font-size:13px;
  font-weight:950;
  letter-spacing:.08em;
  text-transform:uppercase;
  margin-bottom:8px;
}
.wp-home-section-head h2,
.wp-home-panel-title h2{
  margin:0;
  color:#0f172a;
  font-size:clamp(24px,3vw,38px);
  line-height:1.1;
  letter-spacing:-.04em;
  font-weight:950;
}
.wp-home-section-head a{
  flex:0 0 auto;
  min-height:44px;
  padding:0 16px;
  border-radius:999px;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  color:#6d28d9;
  background:#f3e8ff;
  border:1px solid #e9d5ff;
  font-size:14px;
  font-weight:900;
}
.wp-home-feature-grid{
  display:grid;
  grid-template-columns:repeat(4,minmax(0,1fr));
  gap:16px;
  margin-bottom:18px;
}
.wp-home-feature-card{
  position:relative;
  overflow:hidden;
  min-height:245px;
  padding:22px;
  border-radius:26px;
  background:#fff;
  border:1px solid #e6e9f2;
  box-shadow:0 16px 42px rgba(15,23,42,.07);
  transition:.22s ease;
}
.wp-home-feature-card::before{
  content:"";
  position:absolute;
  inset:auto -30% -45% -30%;
  height:120px;
  background:var(--feature-glow,#dbeafe);
  filter:blur(38px);
  opacity:.8;
  pointer-events:none;
}
.wp-home-feature-icon{
  width:58px;
  height:58px;
  border-radius:18px;
  display:grid;
  place-items:center;
  color:#fff;
  background:var(--feature-color,#2563eb);
  box-shadow:0 12px 28px var(--feature-shadow,rgba(37,99,235,.22));
  position:relative;
  z-index:1;
}
.wp-home-feature-icon svg,
.wp-home-feature-icon [data-lucide]{
  width:27px !important;
  height:27px !important;
  stroke:#fff !important;
}
.wp-home-feature-card h3{
  position:relative;
  z-index:1;
  margin:24px 0 8px;
  color:#111827;
  font-size:20px;
  letter-spacing:-.02em;
}
.wp-home-feature-card p{
  position:relative;
  z-index:1;
  margin:0;
  color:#64748b;
  line-height:1.55;
  font-size:14px;
}
.wp-home-feature-card > span{
  position:absolute;
  left:22px;
  bottom:20px;
  display:inline-flex;
  align-items:center;
  gap:7px;
  color:var(--feature-color,#2563eb);
  font-size:14px;
  font-weight:950;
}
.wp-home-feature-card > span svg,
.wp-home-feature-card > span [data-lucide]{
  width:16px !important;
  height:16px !important;
  stroke:currentColor !important;
}
.wp-card-blue{--feature-color:#2563eb;--feature-glow:#dbeafe;--feature-shadow:rgba(37,99,235,.25)}
.wp-card-green{--feature-color:#10b981;--feature-glow:#d1fae5;--feature-shadow:rgba(16,185,129,.25)}
.wp-card-purple{--feature-color:#8b5cf6;--feature-glow:#ede9fe;--feature-shadow:rgba(139,92,246,.25)}
.wp-card-orange{--feature-color:#f97316;--feature-glow:#ffedd5;--feature-shadow:rgba(249,115,22,.25)}
.wp-home-lower-grid{
  display:grid;
  grid-template-columns:minmax(0,1.35fr) minmax(320px,.65fr);
  gap:16px;
  align-items:stretch;
}
.wp-home-panel,
.wp-home-cta-modern{
  border-radius:30px;
  border:1px solid #e6e9f2;
  background:rgba(255,255,255,.86);
  box-shadow:0 16px 42px rgba(15,23,42,.06);
}
.wp-home-panel{
  padding:24px;
}
.wp-home-benefit-list{
  display:grid;
  grid-template-columns:repeat(3,minmax(0,1fr));
  gap:12px;
  margin-top:20px;
}
.wp-home-benefit-item{
  min-height:170px;
  padding:18px;
  border-radius:22px;
  background:#f8fafc;
  border:1px solid #e6e9f2;
}
.wp-home-benefit-item > div{
  width:46px;
  height:46px;
  border-radius:16px;
  display:grid;
  place-items:center;
  color:#7c3aed;
  background:#f3e8ff;
  margin-bottom:16px;
}
.wp-home-benefit-item svg,
.wp-home-benefit-item [data-lucide]{
  width:22px !important;
  height:22px !important;
  stroke:#7c3aed !important;
}
.wp-home-benefit-item h3{
  margin:0 0 8px;
  color:#111827;
  font-size:17px;
}
.wp-home-benefit-item p{
  margin:0;
  color:#64748b;
  line-height:1.55;
  font-size:13px;
}
.wp-home-cta-modern{
  position:relative;
  overflow:hidden;
  padding:28px;
  color:#fff;
  background:
    radial-gradient(circle at top right, rgba(255,255,255,.20), transparent 34%),
    linear-gradient(135deg,#f97316,#ec4899 45%,#7c3aed);
  border:0;
  display:flex;
  flex-direction:column;
  justify-content:center;
  min-height:300px;
}
.wp-home-cta-modern::after{
  content:"";
  position:absolute;
  right:-68px;
  bottom:-68px;
  width:180px;
  height:180px;
  border-radius:999px;
  background:rgba(255,255,255,.18);
}
.wp-home-cta-icon{
  width:58px;
  height:58px;
  border-radius:20px;
  display:grid;
  place-items:center;
  background:rgba(255,255,255,.18);
  border:1px solid rgba(255,255,255,.24);
  margin-bottom:20px;
}
.wp-home-cta-icon svg,
.wp-home-cta-icon [data-lucide]{
  width:28px !important;
  height:28px !important;
  stroke:#fff !important;
}
.wp-home-cta-modern h2{
  margin:0;
  font-size:32px;
  line-height:1.05;
  letter-spacing:-.04em;
}
.wp-home-cta-modern p{
  margin:12px 0 24px;
  color:rgba(255,255,255,.86);
  line-height:1.6;
}
.wp-home-cta-modern a{
  width:100%;
  min-height:54px;
  border-radius:16px;
  display:flex;
  align-items:center;
  justify-content:center;
  background:#fff;
  color:#7c3aed;
  font-weight:950;
  box-shadow:0 18px 42px rgba(15,23,42,.18);
}
@media(hover:hover){
  .wp-home-btn:hover,
  .wp-home-section-head a:hover,
  .wp-home-task-list a:hover,
  .wp-home-feature-card:hover,
  .wp-home-cta-modern a:hover{
    transform:translateY(-3px);
  }
  .wp-home-feature-card:hover{
    box-shadow:0 24px 60px rgba(15,23,42,.10);
    border-color:#ddd6fe;
  }
}
@media(max-width:1180px){
  .wp-home-hero-grid{
    grid-template-columns:1fr;
  }
  .wp-home-copy{
    min-height:auto;
  }
  .wp-home-progress-card{
    max-width:none;
  }
  .wp-home-feature-grid{
    grid-template-columns:repeat(2,minmax(0,1fr));
  }
  .wp-home-lower-grid{
    grid-template-columns:1fr;
  }
}
@media(max-width:760px){
  .wp-home-page{
    padding-bottom:88px;
    background:linear-gradient(180deg,#f5f3ff 0%,#f8fafc 280px,#f6f7fb 100%);
  }
  .wp-home-hero{
    padding:18px 14px 30px;
    border-bottom-left-radius:28px;
    border-bottom-right-radius:28px;
  }
  .wp-home-shell,
  .wp-home-container{
    width:min(100%, calc(100vw - 24px));
  }
  .wp-home-topbar{
    margin-bottom:18px;
  }
  .wp-home-brand-mark{
    width:46px;
    height:46px;
    border-radius:16px;
  }
  .wp-home-brand h1{
    font-size:19px;
  }
  .wp-home-brand p{
    font-size:11px;
  }
  .wp-home-bell{
    width:44px;
    height:44px;
  }
  .wp-home-copy{
    padding:22px;
    border-radius:26px;
  }
  .wp-home-kicker{
    font-size:12px;
    min-height:34px;
    padding:0 12px;
  }
  .wp-home-copy h2{
    margin-top:22px;
    font-size:clamp(34px,11vw,48px);
    line-height:1.03;
  }
  .wp-home-copy p{
    font-size:14px;
    line-height:1.65;
  }
  .wp-home-actions{
    display:grid;
    grid-template-columns:1fr;
  }
  .wp-home-btn{
    width:100%;
  }
  .wp-home-stats{
    grid-template-columns:1fr;
    gap:10px;
  }
  .wp-home-stat-card{
    min-height:82px;
    display:grid;
    grid-template-columns:42px 1fr;
    align-items:center;
    column-gap:12px;
    padding:14px;
  }
  .wp-home-stat-card svg,
  .wp-home-stat-card [data-lucide]{
    margin:0;
  }
  .wp-home-stat-card span{
    margin-top:4px;
  }
  .wp-home-progress-card{
    border-radius:26px;
    padding:22px;
  }
  .wp-home-progress-card h3{
    font-size:28px;
  }
  .wp-home-progress-meter{
    align-items:flex-start;
  }
  .wp-home-progress-circle{
    width:64px;
    height:64px;
    flex-basis:64px;
  }
  .wp-home-container{
    padding-top:24px;
  }
  .wp-home-section-head{
    align-items:flex-start;
    flex-direction:column;
  }
  .wp-home-section-head a{
    width:100%;
  }
  .wp-home-feature-grid,
  .wp-home-benefit-list{
    grid-template-columns:1fr;
  }
  .wp-home-feature-card{
    min-height:210px;
    border-radius:24px;
  }
  .wp-home-panel,
  .wp-home-cta-modern{
    border-radius:26px;
    padding:20px;
  }
  .wp-home-benefit-item{
    min-height:auto;
    display:grid;
    grid-template-columns:48px 1fr;
    gap:14px;
    align-items:flex-start;
  }
  .wp-home-benefit-item > div{
    margin:0;
  }
  .wp-home-cta-modern{
    min-height:260px;
  }
  .wp-home-cta-modern h2{
    font-size:28px;
  }
  .wp-home-notif .notif-popup{
    position:fixed !important;
    top:76px !important;
    left:12px !important;
    right:12px !important;
    width:auto !important;
  }
}
@media(max-width:390px){
  .wp-home-copy,
  .wp-home-progress-card,
  .wp-home-panel,
  .wp-home-cta-modern{
    padding:18px;
  }
  .wp-home-copy h2{
    font-size:34px;
  }
  .wp-home-feature-card{
    padding:18px;
  }
}



.wp-home-task-list a.is-done{
  border-color:#bbf7d0 !important;
  background:#f0fdf4 !important;
  color:#15803d !important;
}
.wp-home-task-list a.is-done svg,
.wp-home-task-list a.is-done [data-lucide]{
  color:#16a34a !important;
  stroke:#16a34a !important;
}
.wp-home-task-status{
  margin-left:auto;
  font-size:12px;
  font-weight:950;
  color:inherit;
}
.wp-home-progress-circle{
  transition:background .25s ease;
}

/* BUGFIX BUTTON TEXT - agar teks tidak hilang pada hosting/cPanel */
.wp-home-actions .wp-home-btn,
.wp-home-cta-modern a{
  position:relative !important;
  z-index:3 !important;
  overflow:visible !important;
  opacity:1 !important;
  visibility:visible !important;
  text-indent:0 !important;
  letter-spacing:normal !important;
  white-space:nowrap !important;
}
.wp-home-actions .wp-home-btn{
  min-width:180px !important;
  gap:10px !important;
  font-size:15px !important;
  line-height:1 !important;
}
.wp-home-actions .wp-home-btn-primary,
.wp-home-actions .wp-home-btn-primary .wp-home-btn-text{
  color:#6d28d9 !important;
}
.wp-home-actions .wp-home-btn-ghost,
.wp-home-actions .wp-home-btn-ghost .wp-home-btn-text{
  color:#ffffff !important;
}
.wp-home-btn-text,
.wp-home-cta-link-text{
  display:inline-flex !important;
  align-items:center !important;
  justify-content:center !important;
  opacity:1 !important;
  visibility:visible !important;
  font-size:inherit !important;
  font-weight:950 !important;
  line-height:1 !important;
  color:inherit !important;
  width:auto !important;
  height:auto !important;
  max-width:none !important;
  overflow:visible !important;
}
.wp-home-cta-modern::after{
  z-index:0 !important;
  pointer-events:none !important;
}
.wp-home-cta-modern > *{
  position:relative !important;
  z-index:2 !important;
}
.wp-home-cta-modern a{
  color:#7c3aed !important;
  font-size:15px !important;
  font-weight:950 !important;
}
.wp-home-cta-modern a .wp-home-cta-link-text{
  color:#7c3aed !important;
}
@media(max-width:760px){
  .wp-home-actions .wp-home-btn{
    width:100% !important;
    min-width:0 !important;
  }
  .wp-home-actions .wp-home-btn .wp-home-btn-text{
    display:inline-flex !important;
  }
}

</style>
<main class="page wp-home-page">
    <section class="wp-home-hero">
        <div class="wp-home-bg-orb wp-home-bg-orb-one"></div>
        <div class="wp-home-bg-orb wp-home-bg-orb-two"></div>

        <div class="wp-home-shell">
            <div class="wp-home-topbar">
                <div class="wp-home-brand">
                    <div class="wp-home-brand-mark">
                        <i data-lucide="graduation-cap"></i>
                    </div>
                    <div>
                        <h1>WorkerPro</h1>
                        <p>Platform Pengembangan Karir</p>
                    </div>
                </div>

                <details 
                    class="notif-wrap wp-home-notif" 
                    data-user-id="{{ $userId }}" 
                    data-notif-key="{{ $notifKey }}"
                >
                    <summary class="wp-home-bell notif-bell">
                        <i data-lucide="bell"></i>
                        @if($notifCount > 0)
                            <span class="notif-dot"></span>
                        @endif
                    </summary>

                    <div class="notif-popup">
                        <div class="notif-popup-head">
                            <h3>Notifikasi</h3>
                            <span>{{ $notifCount }} baru</span>
                        </div>

                        @forelse($notifications as $notification)
                            <div class="notif-item">
                                <div 
                                    class="notif-icon {{ $notification['color'] }}"
                                    style="background: {{ $notification['bgColor'] }} !important; color:#fff !important;"
                                >
                                    <i 
                                        data-lucide="{{ $notification['icon'] }}"
                                        style="color:#fff !important; stroke:#fff !important;"
                                    ></i>
                                </div>

                                <div>
                                    <b>{{ $notification['type'] }} - {{ $notification['status'] }}</b>
                                    <p>{{ $notification['message'] }}</p>
                                    <p style="margin-top:4px">{{ $notification['title'] }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="notif-item">
                                <div 
                                    class="notif-icon notif-processing"
                                    style="background:#8b5cf6 !important; color:#fff !important;"
                                >
                                    <i 
                                        data-lucide="bell"
                                        style="color:#fff !important; stroke:#fff !important;"
                                    ></i>
                                </div>

                                <div>
                                    <b>Belum ada notifikasi</b>
                                    <p>Status lamaran kerja dan ajuan BPJS kamu akan muncul di sini.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </details>
            </div>

            <div class="wp-home-hero-grid">
                <div class="wp-home-copy">
                    <div class="wp-home-kicker">
                        <i data-lucide="sparkles"></i>
                        Beranda Karier Digital
                    </div>

                    <h2>Halo, {{ $firstName }}. Siap naik level hari ini?</h2>
                    <p>
                        Kelola pelatihan, cari lowongan yang cocok, pantau sertifikat, dan ajukan perlindungan sosial dalam satu dashboard WorkerPro yang lebih modern.
                    </p>

                    <div class="wp-home-actions">
                        <a href="{{ route('courses.assessment') }}" class="wp-home-btn wp-home-btn-primary">
                            <span class="wp-home-btn-text">Mulai Belajar</span>
                            <i data-lucide="arrow-right"></i>
                        </a>
                        <a href="{{ route('jobs.index') }}" class="wp-home-btn wp-home-btn-ghost">
                            <span class="wp-home-btn-text">Cari Lowongan</span>
                        </a>
                    </div>

                    <div class="wp-home-stats">
                        <div class="wp-home-stat-card">
                            <i data-lucide="users"></i>
                            <b>50K+</b>
                            <span>Pengguna Aktif</span>
                        </div>
                        <div class="wp-home-stat-card">
                            <i data-lucide="graduation-cap"></i>
                            <b>200+</b>
                            <span>Pelatihan</span>
                        </div>
                        <div class="wp-home-stat-card">
                            <i data-lucide="briefcase-business"></i>
                            <b>1.5K+</b>
                            <span>Lowongan</span>
                        </div>
                    </div>
                </div>

                <aside class="wp-home-progress-card">
                    <div class="wp-home-card-label">Ringkasan Akun</div>
                    <h3>Progress Karier</h3>
                    <p>Lengkapi profil dan mulai pelatihan agar rekomendasi pekerjaan lebih akurat.</p>

                    <div class="wp-home-progress-meter">
                        <div class="wp-home-progress-circle" style="--wp-career-progress: {{ $careerProgress }}%;">
                            {{ $careerProgress }}%
                        </div>
                        <div>
                            <b>{{ $careerProgressTitle }}</b>
                            <span>{{ $careerProgressText }}</span>
                        </div>
                    </div>

                    <div class="wp-home-task-list">
                        @foreach($careerSteps as $step)
                            <a href="{{ $step['url'] }}" class="{{ $step['done'] ? 'is-done' : '' }}">
                                <span>
                                    <i data-lucide="{{ $step['done'] ? 'check-circle-2' : $step['icon'] }}"></i>
                                    {{ $step['label'] }}
                                </span>
                                <small class="wp-home-task-status">
                                    {{ $step['done'] ? 'Selesai' : 'Buka' }}
                                </small>
                                <i data-lucide="{{ $step['done'] ? 'check' : 'chevron-right' }}"></i>
                            </a>
                        @endforeach
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <section class="wp-home-container">
        <div class="wp-home-section-head">
            <div>
                <span>Fitur Utama</span>
                <h2>Akses semua kebutuhan karier dari satu tempat</h2>
            </div>
            <a href="{{ route('profile.show') }}">Lengkapi Profil</a>
        </div>

        <div class="wp-home-feature-grid">
            <a href="{{ route('courses.assessment') }}" class="wp-home-feature-card wp-card-blue">
                <div class="wp-home-feature-icon"><i data-lucide="graduation-cap"></i></div>
                <h3>Pelatihan</h3>
                <p>Kursus dan asesmen skill yang dipersonalisasi untuk karier Anda.</p>
                <span>Mulai belajar <i data-lucide="arrow-right"></i></span>
            </a>

            <a href="{{ route('jobs.index') }}" class="wp-home-feature-card wp-card-green">
                <div class="wp-home-feature-icon"><i data-lucide="briefcase"></i></div>
                <h3>Cari Kerja</h3>
                <p>Temukan lowongan yang cocok dengan minat dan kemampuan Anda.</p>
                <span>Lihat lowongan <i data-lucide="arrow-right"></i></span>
            </a>

            <a href="{{ route('benefits.index') }}" class="wp-home-feature-card wp-card-purple">
                <div class="wp-home-feature-icon"><i data-lucide="shield"></i></div>
                <h3>Jaminan Sosial</h3>
                <p>Pantau dan ajukan perlindungan sosial langsung dari dashboard.</p>
                <span>Cek jaminan <i data-lucide="arrow-right"></i></span>
            </a>

            <a href="{{ route('profile.show') }}" class="wp-home-feature-card wp-card-orange">
                <div class="wp-home-feature-icon"><i data-lucide="user-round-cog"></i></div>
                <h3>Profil Saya</h3>
                <p>Kelola data diri, skill, dan riwayat aktivitas WorkerPro Anda.</p>
                <span>Kelola profil <i data-lucide="arrow-right"></i></span>
            </a>
        </div>

        <div class="wp-home-lower-grid">
            <section class="wp-home-panel">
                <div class="wp-home-panel-title">
                    <span>Kenapa WorkerPro?</span>
                    <h2>Lebih dari sekadar dashboard biasa</h2>
                </div>

                <div class="wp-home-benefit-list">
                    <div class="wp-home-benefit-item">
                        <div><i data-lucide="trending-up"></i></div>
                        <section>
                            <h3>Pembelajaran terarah</h3>
                            <p>Rekomendasi pelatihan disesuaikan dengan kebutuhan dan target karier.</p>
                        </section>
                    </div>
                    <div class="wp-home-benefit-item">
                        <div><i data-lucide="scan-search"></i></div>
                        <section>
                            <h3>Pencocokan otomatis</h3>
                            <p>Lowongan lebih mudah ditemukan berdasarkan skill yang Anda miliki.</p>
                        </section>
                    </div>
                    <div class="wp-home-benefit-item">
                        <div><i data-lucide="badge-check"></i></div>
                        <section>
                            <h3>Sertifikat digital</h3>
                            <p>Bukti pembelajaran dapat dipantau setelah menyelesaikan modul.</p>
                        </section>
                    </div>
                </div>
            </section>

            <section class="wp-home-cta-modern">
                <div class="wp-home-cta-icon"><i data-lucide="rocket"></i></div>
                <h2>Siap berkembang?</h2>
                <p>Bergabung dengan ribuan pekerja yang meningkatkan karier bersama WorkerPro.</p>
                <a href="{{ route('profile.show') }}"><span class="wp-home-cta-link-text">Lengkapi Profil Anda</span></a>
            </section>
        </div>
    </section>
</main>
@endsection
