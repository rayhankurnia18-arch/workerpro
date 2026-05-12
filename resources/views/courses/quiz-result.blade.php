@extends('layouts.app')

@section('title', 'Hasil Kuis - WorkerPro')

@section('content')
<header class="header">
    <a class="back" href="{{ route('courses.quiz') }}">‹</a>
    <div>
        <h1>Pelatihan AI</h1>
        <p>Hasil Kuis</p>
    </div>
</header>

<section class="progress-steps">
    <div class="step done">
        <div class="circle">✓</div>
        <span>Assessment</span>
    </div>

    <div class="step done">
        <div class="circle">✓</div>
        <span>Modul</span>
    </div>

    <div class="step {{ $result['passed'] ? 'done' : 'active' }}">
        <div class="circle">{{ $result['passed'] ? '✓' : '3' }}</div>
        <span>Kuis</span>
    </div>

    <div class="step {{ $result['passed'] ? 'active' : '' }}">
        <div class="circle">4</div>
        <span>Sertifikat</span>
    </div>
</section>

<main class="container">
    <section class="quiz-result-hero {{ $result['passed'] ? 'passed' : 'failed' }}">
        <h2>
            {{ $result['passed'] ? 'Selamat, Anda Lulus!' : 'Nilai Belum Memenuhi Kriteria' }}
        </h2>

        <div class="quiz-score">
            {{ $result['final_score'] }}/100
        </div>

        <p>
            Jawaban benar:
            <b>{{ $result['score'] }}/{{ $result['total_questions'] }}</b>
        </p>

        <p>
            Nilai minimal untuk mendapatkan sertifikat adalah <b>70/100</b>.
        </p>

        @if($result['passed'])
            <a href="{{ route('courses.certificate') }}" class="full-btn blue">
                Lihat Sertifikat
            </a>
        @else
            <a href="{{ route('courses.quiz') }}" class="full-btn green">
                Ulangi Kuis
            </a>
        @endif
    </section>

    <h3 class="section-title">Pembahasan Jawaban</h3>

    @foreach($result['details'] as $item)
        <section class="card question-card quiz-review-card {{ $item['is_correct'] ? 'correct' : 'wrong' }}">
            <div class="quiz-review-head">
                <h3 style="margin:0">
                    {{ $item['number'] }}. {{ $item['question'] }}
                </h3>

                @if($item['is_correct'])
                    <span class="quiz-status correct">Benar</span>
                @else
                    <span class="quiz-status wrong">Salah</span>
                @endif
            </div>

            <div class="answer-box user-answer {{ $item['is_correct'] ? 'correct' : 'wrong' }}">
                <b>Jawaban Anda:</b><br>
                {{ $item['user_answer_text'] }}
            </div>

            @if(!$item['is_correct'])
                <div class="answer-box correct-answer">
                    <b>Jawaban yang benar:</b><br>
                    {{ $item['correct_answer_text'] }}
                </div>
            @endif
        </section>
    @endforeach

    <div class="quiz-result-actions">
        @if($result['passed'])
            <a href="{{ route('courses.certificate') }}" class="full-btn blue">
                Lihat Sertifikat
            </a>
        @else
            <a href="{{ route('courses.quiz') }}" class="full-btn green">
                Ulangi Kuis
            </a>
        @endif

        <a href="{{ route('dashboard') }}" class="full-btn quiz-home-btn">
            Kembali ke Beranda
        </a>
    </div>
</main>
@endsection