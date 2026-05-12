@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<header class="header">
    <a class="back" href="{{ route('dashboard') }}">‹</a>
    <div>
        <h1>Profil Saya</h1>
        <p>Kelola data & keterampilan</p>
    </div>
    <a href="{{ route('profile.edit') }}" style="margin-left:auto">✎ Edit</a>
</header>

<main class="container">
    <section class="profile-hero">
        <div class="profile-top">
            @if($user->photo)
                <img 
                    src="{{ asset('storage/' . $user->photo) }}" 
                    alt="Foto Profil" 
                    class="profile-avatar-img"
                >
            @else
                <div class="profile-avatar">♙</div>
            @endif

            <div>
                <h2 style="margin:0 0 8px">{{ $user->name }}</h2>
                <p style="margin:0">
                    {{ $user->bio ?: 'Belum ada bio.' }}
                </p>
            </div>
        </div>

        <div class="profile-stats">
            <div>
                <b>{{ $completedLessons }}</b>
                <span>Pelatihan</span>
            </div>

            <div>
                <b>{{ $certificates }}</b>
                <span>Sertifikat</span>
            </div>

            <div>
                <b>{{ count($user->skills ?: []) }}</b>
                <span>Skill</span>
            </div>
        </div>
    </section>

    @php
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
    @endphp

    <section class="card question-card">
        <h3 style="margin-top:0">Informasi Kontak</h3>

        <div class="info-line">
            ✉ <span>{{ $user->email }}</span>
        </div>

        <div class="info-line">
            ☏ <span>{{ $phoneDisplay }}</span>
        </div>

        <div class="info-line">
            ⌖ <span>{{ $user->city ?: '-' }}</span>
        </div>
    </section>

    <section class="card question-card">
        <h3 style="margin-top:0">Keterampilan</h3>

        @php
            $profileSkillSuggestions = [
                'Microsoft Office',
                'Komunikasi',
                'Analisis Data',
                'Teamwork',
                'Administrasi',
                'Customer Service'
            ];

            $userSkills = $user->skills ?: [];
        @endphp

        @if(count($userSkills))
            <div class="profile-skill-list">
                @foreach($userSkills as $skill)
                    <span class="chip active-chip">{{ $skill }}</span>
                @endforeach
            </div>
        @else
            <p class="skill-empty-text">
                Belum ada skill ditambahkan
            </p>
        @endif

        <p class="skill-saran-title">Saran:</p>

        <div class="profile-skill-suggestions">
            @foreach($profileSkillSuggestions as $skill)
                @if(!in_array($skill, $userSkills))
                    <form method="POST" action="{{ route('profile.skill.add') }}" class="profile-chip-form">
                        @csrf
                        <input type="hidden" name="skill" value="{{ $skill }}">
                        <button type="submit" class="profile-skill-chip">
                            + {{ $skill }}
                        </button>
                    </form>
                @endif
            @endforeach
        </div>

        <form 
            method="POST" 
            action="{{ route('profile.skill.add') }}" 
            class="input-row profile-skill-input" 
        >
            @csrf

            <input 
                class="input" 
                name="skill" 
                placeholder="Tambah skill baru"
            >

            <button class="small-btn" type="submit">
                +
            </button>
        </form>
    </section>

    <section class="card question-card">
        <h3 style="margin-top:0">Riwayat Pelatihan</h3>

        @forelse($latestAttempts as $attempt)
            <div class="lesson-row done">
                <span class="num">✓</span>

                <div>
                    <b>Keterampilan Digital</b>
                    <p style="margin:4px 0;color:#64748b">
                        Skor: {{ $attempt->score }}/{{ $attempt->total_questions }}
                    </p>
                </div>

                <span class="badge" style="margin-left:auto;background:#eafff0;color:#00a94c">
                    Selesai
                </span>
            </div>
        @empty
            <div class="center-empty">
                Belum ada riwayat pelatihan.
            </div>
        @endforelse
    </section>

    <section class="card question-card logout-section">
        <h3 style="margin-top:0">Akun</h3>

        <p style="margin:0 0 14px;color:#64748b">
            Keluar dari akun WorkerPro.
        </p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="logout-profile-btn">
                Logout
            </button>
        </form>
    </section>
</main>
@endsection