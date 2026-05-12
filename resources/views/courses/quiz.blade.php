@extends('layouts.app')
@section('title', 'Kuis Pelatihan AI')
@section('content')
<header class="header"><a class="back" href="{{ route('courses.modules') }}">‹</a><div><h1>Pelatihan AI</h1><p>Kuis Akhir</p></div></header>
<section class="progress-steps">
    <div class="step done"><div class="circle">✓</div><span>Assessment</span></div>
    <div class="step done"><div class="circle">✓</div><span>Modul</span></div>
    <div class="step active"><div class="circle">3</div><span>Kuis</span></div>
    <div class="step"><div class="circle">4</div><span>Sertifikat</span></div>
</section>
<main class="container">
    <div class="grad-panel"><div class="module-icon" style="background:rgba(255,255,255,.16)">📝</div><div><h2 style="margin:0 0 6px">Kuis Akhir</h2><p style="margin:0">Jawab 10 pertanyaan untuk mendapatkan sertifikat</p></div></div>
    <form method="POST" action="{{ route('courses.quiz.submit') }}" class="quiz-grid">
        @csrf
        @foreach($questions as $i => $q)
            <section class="card question-card">
                <b>{{ $i + 1 }}. {{ $q['question'] }}</b>
                @foreach($q['options'] as $idx => $option)
                    <label class="option"><input type="radio" name="answer_{{ $i }}" value="{{ $idx }}" required> {{ $option }}</label>
                @endforeach
            </section>
        @endforeach
        <button class="full-btn blue" type="submit">Kirim Jawaban & Lihat Sertifikat</button>
    </form>
</main>
@endsection
