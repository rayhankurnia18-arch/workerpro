@extends('layouts.app')

@section('title', 'WorkerPro - Beranda')

@section('content')
<main class="page">
    <section class="top-blue">
        <div class="brand-row">
            <div class="brand">
                <div class="brand-icon">
                    <span class="icon icon-cap blue-line"></span>
                </div>

                <div>
                    <h1>WorkerPro</h1>
                    <p>Platform Pengembangan Karir</p>
                </div>
            </div>

            @php
                $userId = auth()->id();

                $latestApplicationId = null;

                if (\Illuminate\Support\Facades\Schema::hasTable('applications')) {
                    $latestApplicationId = \Illuminate\Support\Facades\DB::table('applications')
                        ->where('user_id', $userId)
                        ->orderByDesc('id')
                        ->value('id');
                }

                $hasApplication = !is_null($latestApplicationId);

                $hasBenefitClaim = false;
                $benefitClaimKey = 'no-claim';

                if (\Illuminate\Support\Facades\Schema::hasTable('benefit_claims')) {
                    $benefitClaim = \App\Models\BenefitClaim::where('user_id', $userId)
                        ->where('status', 'Disetujui')
                        ->latest()
                        ->get()
                        ->first(function ($claim) {
                            if (
                                \Illuminate\Support\Facades\Schema::hasColumn('benefit_claims', 'expires_at') 
                                && !empty($claim->expires_at)
                            ) {
                                return \Carbon\Carbon::parse($claim->expires_at)->isFuture();
                            }

                            if (
                                \Illuminate\Support\Facades\Schema::hasColumn('benefit_claims', 'approved_at') 
                                && !empty($claim->approved_at)
                            ) {
                                return \Carbon\Carbon::parse($claim->approved_at)->addYear()->isFuture();
                            }

                            if (
                                \Illuminate\Support\Facades\Schema::hasColumn('benefit_claims', 'claimed_at') 
                                && !empty($claim->claimed_at)
                            ) {
                                return \Carbon\Carbon::parse($claim->claimed_at)->addYear()->isFuture();
                            }

                            if (!empty($claim->created_at)) {
                                return \Carbon\Carbon::parse($claim->created_at)->addYear()->isFuture();
                            }

                            return false;
                        });

                    $hasBenefitClaim = !is_null($benefitClaim);

                    if ($benefitClaim) {
                        $benefitClaimKey = $benefitClaim->id . '-' . optional($benefitClaim->updated_at)->timestamp;
                    }
                }

                $notifCount = 1;

                if ($hasApplication) {
                    $notifCount++;
                }

                if ($hasBenefitClaim) {
                    $notifCount++;
                }

                $notifKey = 'user-' . $userId .
                    '-count-' . $notifCount .
                    '-app-' . ($latestApplicationId ?: 0) .
                    '-benefit-' . $benefitClaimKey;
            @endphp

            <details 
                class="notif-wrap" 
                data-user-id="{{ $userId }}" 
                data-notif-key="{{ $notifKey }}"
            >
                <summary class="bell notif-bell">
                    <span class="icon icon-bell white"></span>
                    <span class="notif-dot"></span>
                </summary>

                <div class="notif-popup">
                    <div class="notif-popup-head">
                        <h3>Notifikasi</h3>
                        <span>{{ $notifCount }} baru</span>
                    </div>

                    <div class="notif-item">
                        <div class="notif-icon blue">
                            <span class="icon icon-cap white"></span>
                        </div>
                        <div>
                            <b>Pelatihan tersedia</b>
                            <p>Modul Keterampilan Digital siap dipelajari.</p>
                        </div>
                    </div>

                    @if($hasApplication)
                        <div class="notif-item">
                            <div class="notif-icon green">
                                <span class="icon icon-check white"></span>
                            </div>
                            <div>
                                <b>Lamaran diproses</b>
                                <p>Status lamaran kamu sedang diproses.</p>
                            </div>
                        </div>
                    @endif

                    @if($hasBenefitClaim)
                        <div class="notif-item">
                            <div class="notif-icon yellow">
                                <span class="icon icon-bell white"></span>
                            </div>
                            <div>
                                <b>Pengingat BPJS</b>
                                <p>Klaim perlindungan sosial kamu sudah aktif. Jangan lupa cek status BPJS.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </details>
        </div>

        <div class="stats">
            <div class="stat">
                <div>
                    <div class="ico">
                        <span class="icon icon-user white"></span>
                    </div>
                    <b>50K+</b>
                    <span>Pengguna Aktif</span>
                </div>
            </div>

            <div class="stat">
                <div>
                    <div class="ico">
                        <span class="icon icon-cap white"></span>
                    </div>
                    <b>200+</b>
                    <span>Pelatihan</span>
                </div>
            </div>

            <div class="stat">
                <div>
                    <div class="ico">
                        <span class="icon icon-briefcase white"></span>
                    </div>
                    <b>1.5K+</b>
                    <span>Lowongan</span>
                </div>
            </div>
        </div>
    </section>

    <section class="hero-card">
        <h2>Selamat Datang! 👋</h2>
        <p>
            Tingkatkan karir Anda dengan pelatihan AI, temukan pekerjaan impian,
            dan dapatkan perlindungan sosial
        </p>

        <a class="white-action" href="{{ route('courses.assessment') }}">
            Mulai Belajar Sekarang
        </a>
    </section>

    <section class="container" style="padding-top:0">
        <h2 class="section-title">Kenapa WorkerPro?</h2>

        <div class="why-list">
            <div class="why-card">
                <div class="why-icon soft-blue">
                    <span class="icon icon-cap blue-line"></span>
                </div>

                <div>
                    <h3>Pembelajaran AI</h3>
                    <p>Rekomendasi pelatihan yang disesuaikan dengan kebutuhan Anda</p>
                </div>
            </div>

            <div class="why-card">
                <div class="why-icon soft-green">
                    <span class="icon icon-briefcase green-line"></span>
                </div>

                <div>
                    <h3>Pencocokan Otomatis</h3>
                    <p>Temukan lowongan yang sesuai dengan skill Anda secara otomatis</p>
                </div>
            </div>

            <div class="why-card">
                <div class="why-icon soft-purple">
                    <span class="icon icon-certificate purple-line"></span>
                </div>

                <div>
                    <h3>Sertifikat Digital</h3>
                    <p>Dapatkan sertifikat untuk setiap pelatihan yang diselesaikan</p>
                </div>
            </div>
        </div>

        <h2 class="section-title">Fitur Utama</h2>

        <div class="features">
            <a href="{{ route('courses.assessment') }}" class="feature-card">
                <div class="feature-icon bg-blue">
                    <span class="icon icon-cap white"></span>
                </div>

                <h3>Pelatihan AI</h3>
                <p>Kursus yang dipersonalisasi</p>
            </a>

            <a href="{{ route('jobs.index') }}" class="feature-card">
                <div class="feature-icon bg-green">
                    <span class="icon icon-briefcase white"></span>
                </div>

                <h3>Cari Kerja</h3>
                <p>Lowongan yang cocok</p>
            </a>

            <a href="{{ route('benefits.index') }}" class="feature-card">
                <div class="feature-icon bg-purple">
                    <span class="icon icon-shield white"></span>
                </div>

                <h3>Jaminan Sosial</h3>
                <p>Pantau BPJS Anda</p>
            </a>

            <a href="{{ route('profile.show') }}" class="feature-card">
                <div class="feature-icon bg-orange">
                    <span class="icon icon-user white"></span>
                </div>

                <h3>Profil Saya</h3>
                <p>Kelola data Anda</p>
            </a>
        </div>
    </section>

    <section class="cta">
        <h2>Siap Berkembang?</h2>
        <p>Bergabung dengan ribuan pekerja yang telah meningkatkan karir mereka</p>

        <a href="{{ route('profile.show') }}" class="white-action" style="color:#ff3a2a">
            Lengkapi Profil Anda
        </a>
    </section>
</main>
@endsection