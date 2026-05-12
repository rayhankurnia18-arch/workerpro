@extends('layouts.app')

@section('title', ($lesson['title'] ?? 'Pelajaran') . ' - WorkerPro')

@section('content')
@php
    $moduleSlug = $moduleSlug ?? $module['slug'];
    $currentLessonNumber = $lessonNumber ?? ($index + 1);

    $totalLessons = count($module['lessons']);
    $completedCount = count($completed);
    $isCompleted = in_array($currentLessonNumber, $completed);

    $progressPercent = $totalLessons > 0
        ? ($completedCount / $totalLessons) * 100
        : 0;

    $lessonTitle = $lesson['title'] ?? 'Pelajaran ' . $currentLessonNumber;
    $lessonDuration = $lesson['duration'] ?? '15 menit';
    $lessonYoutube = $lesson['youtube'] ?? null;
@endphp

<header class="header">
    <a class="back" href="{{ route('courses.modules') }}">‹</a>
    <div>
        <h1>Pelatihan AI</h1>
        <p>{{ $module['title'] }}</p>
    </div>
</header>

<section class="progress-steps">
    <div class="step done">
        <div class="circle">✓</div>
        <span>Assessment</span>
    </div>

    <div class="step active">
        <div class="circle">2</div>
        <span>Modul</span>
    </div>

    <div class="step">
        <div class="circle">3</div>
        <span>Kuis</span>
    </div>

    <div class="step">
        <div class="circle">4</div>
        <span>Sertifikat</span>
    </div>
</section>

<main class="container">
    <section class="card progress-card">
        <div style="display:flex;justify-content:space-between">
            <span>Progress Pelajaran</span>
            <b style="color:var(--blue)">
                {{ $completedCount }}/{{ $totalLessons }}
            </b>
        </div>

        <div class="progress-line" style="margin-top:12px">
            <span style="width:{{ $progressPercent }}%"></span>
        </div>
    </section>

    <article class="card video-card">
        <div style="display:flex;gap:12px;align-items:center;margin-bottom:14px">
            <span style="color:#ef4444">▣</span>

            <div>
                <h3 style="margin:0">{{ $lessonTitle }}</h3>
                <p style="margin:4px 0;color:#64748b">
                    {{ $lessonDuration }}
                </p>
            </div>
        </div>

        <div class="video-frame">
            @if($lessonYoutube)
                <iframe
                    src="{{ $lessonYoutube }}"
                    title="{{ $lessonTitle }}"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen
                ></iframe>
            @else
                <div style="color:white;text-align:center;padding:40px">
                    <h3>Video belum tersedia</h3>
                    <p>Materi tetap bisa dipelajari melalui ringkasan di bawah.</p>
                </div>
            @endif
        </div>

        <div class="lesson-content" style="margin-top:14px">
            <h3 style="margin-top:0">
                Materi {{ $lessonTitle }}
            </h3>

            <p>
                Pelajari video di atas sampai selesai, lalu baca ringkasan berikut agar pemahaman materi lebih kuat.
            </p>

            <ul>
                <li>Pahami konsep utama dari materi.</li>
                <li>Catat istilah penting yang muncul pada video.</li>
                <li>Praktikkan langsung di komputer atau HP Anda.</li>
                <li>Jika sudah selesai, centang konfirmasi untuk membuka tombol lanjut.</li>
            </ul>
        </div>

        <section class="moodle-completion-card" style="margin-top:16px">
            <div class="moodle-status-row">
                <div class="moodle-status-icon {{ $isCompleted ? 'done' : 'locked' }}">
                    {{ $isCompleted ? '✓' : '!' }}
                </div>

                <div>
                    <h3 style="margin:0 0 6px">
                        {{ $isCompleted ? 'Aktivitas Selesai' : 'Selesaikan Aktivitas Ini' }}
                    </h3>

                    <p style="margin:0;color:#64748b">
                        @if($isCompleted)
                            Pelajaran ini sudah selesai. Anda bisa lanjut ke pelajaran berikutnya.
                        @else
                            Seperti Moodle, pelajaran berikutnya masih terkunci sampai materi ini selesai.
                        @endif
                    </p>
                </div>
            </div>

            @if(!$isCompleted)
                <form
                    method="POST"
                    action="{{ route('courses.lesson.complete', [$moduleSlug, $currentLessonNumber]) }}"
                    class="moodle-complete-form"
                >
                    @csrf

                    <label class="moodle-check">
                        <input
                            type="checkbox"
                            name="moodle_confirm"
                            value="1"
                            id="moodleConfirm"
                        >

                        <span>
                            Saya sudah menonton video dan memahami materi ini.
                        </span>
                    </label>

                    <button
                        class="full-btn green moodle-next-btn"
                        id="moodleNextBtn"
                        type="submit"
                        disabled
                    >
                        ✓ Tandai Selesai & Lanjut
                    </button>
                </form>
            @else
                @if(isset($module['lessons'][$currentLessonNumber]))
                    <a
                        href="{{ route('courses.lesson', [$moduleSlug, $currentLessonNumber + 1]) }}"
                        class="full-btn blue"
                    >
                        Lanjut ke Pelajaran Berikutnya
                    </a>
                @else
                    <a
                        href="{{ route('courses.quiz') }}"
                        class="full-btn blue"
                    >
                        Lanjut ke Kuis
                    </a>
                @endif
            @endif
        </section>
    </article>

    <section class="card lesson-list">
        <h3 style="margin-top:0">📖 Daftar Pelajaran</h3>

        @foreach($module['lessons'] as $i => $item)
            @php
                $num = $i + 1;
                $isDone = in_array($num, $completed);
                $isActive = $num === $currentLessonNumber;
                $isUnlocked = $num === 1 || in_array($num - 1, $completed);
            @endphp

            @if($isUnlocked)
                <a
                    class="lesson-row {{ $isDone ? 'done' : '' }} {{ $isActive ? 'active' : '' }}"
                    href="{{ route('courses.lesson', [$moduleSlug, $num]) }}"
                >
                    <span class="num">
                        {{ $isDone ? '✓' : $num }}
                    </span>

                    <div>
                        <b>{{ $item['title'] }}</b>
                        <p style="margin:4px 0;color:#64748b">
                            {{ $item['duration'] }}
                        </p>
                    </div>

                    <span style="margin-left:auto;color:#64748b">
                        @if($isDone)
                            Selesai
                        @elseif($isActive)
                            Dipelajari
                        @else
                            Terbuka
                        @endif
                    </span>
                </a>
            @else
                <div class="lesson-row locked">
                    <span class="num">🔒</span>

                    <div>
                        <b>{{ $item['title'] }}</b>
                        <p style="margin:4px 0;color:#64748b">
                            {{ $item['duration'] }}
                        </p>
                    </div>

                    <span style="margin-left:auto;color:#94a3b8">
                        Terkunci
                    </span>
                </div>
            @endif
        @endforeach
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkbox = document.getElementById('moodleConfirm');
        const button = document.getElementById('moodleNextBtn');

        if (!checkbox || !button) {
            return;
        }

        const toggleButton = () => {
            button.disabled = !checkbox.checked;

            if (checkbox.checked) {
                button.classList.add('green');
            } else {
                button.classList.remove('green');
            }
        };

        checkbox.addEventListener('change', toggleButton);
        toggleButton();
    });
</script>
@endsection