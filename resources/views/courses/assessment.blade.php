@extends('layouts.app')

@section('title', 'Pelatihan AI - Assessment')

@section('content')
<header class="header">
    <a class="back" href="{{ route('dashboard') }}">‹</a>
    <div>
        <h1>Pelatihan AI</h1>
        <p>Assessment Awal</p>
    </div>
</header>

<section class="progress-steps">
    <div class="step active">
        <div class="circle">1</div>
        <span>Assessment</span>
    </div>

    <div class="step">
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
    <div class="grad-panel">
        <div class="module-icon" style="background:rgba(255,255,255,.16)">
            <span class="icon icon-cap white"></span>
        </div>

        <div>
            <h2 style="margin:0 0 6px">Assessment AI</h2>
            <p style="margin:0">
                Jawab {{ count($questions) }} pertanyaan singkat
            </p>
        </div>
    </div>

    <form 
        method="POST" 
        action="{{ route('courses.assessment.save') }}" 
        data-enable-on-change
    >
        @csrf

        @foreach($questions as $index => $item)
            <section class="card question-card">
                <h3 style="margin-top:0">
                    {{ $index + 1 }}. {{ $item['question'] }}
                </h3>

                @foreach($item['options'] as $option)
                    <label class="option">
                        <input 
                            type="radio" 
                            name="{{ $item['name'] }}" 
                            value="{{ $option }}"
                        >

                        <span>{{ $option }}</span>
                    </label>
                @endforeach
            </section>
        @endforeach

        <button 
            class="full-btn" 
            data-target-button 
            type="submit" 
            disabled
        >
            Dapatkan Rekomendasi →
        </button>
    </form>
</main>
@endsection