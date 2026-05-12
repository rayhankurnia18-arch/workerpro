@extends('layouts.app')
@section('title', 'Pelatihan AI - Modul')
@section('content')
<header class="header"><a class="back" href="{{ route('courses.assessment') }}">‹</a><div><h1>Pelatihan AI</h1><p>{{ $completedCount }}/{{ $totalLessons }} Modul</p></div></header>
<section class="progress-steps">
    <div class="step done"><div class="circle">✓</div><span>Assessment</span></div>
    <div class="step active"><div class="circle">2</div><span>Modul</span></div>
    <div class="step"><div class="circle">3</div><span>Kuis</span></div>
    <div class="step"><div class="circle">4</div><span>Sertifikat</span></div>
</section>
<main class="container">
    <div class="card progress-card"><div style="display:flex;justify-content:space-between"><span>Progress Keseluruhan</span><b style="color:var(--blue)">{{ $completedCount }}/{{ $totalLessons }}</b></div><div class="progress-line" style="margin-top:12px"><span style="width:{{ $totalLessons ? ($completedCount/$totalLessons)*100 : 0 }}%"></span></div></div>
    @foreach($modules as $module)
        <article class="card module-card">
            <div class="module-head"><div class="module-icon">{{ $module['icon'] }}</div><div><h3 style="margin:0">{{ $module['title'] }}</h3><div class="badges"><span class="badge">⏱ {{ $module['duration'] }}</span><span class="badge">📊 {{ $module['level'] }}</span><span class="badge">📚 {{ count($module['lessons']) }} pelajaran</span></div></div></div>
            <a href="{{ route('courses.lesson', [$module['slug'], 1]) }}" class="full-btn grad" style="margin-top:14px">▷ Mulai Belajar</a>
        </article>
    @endforeach
</main>
@endsection
