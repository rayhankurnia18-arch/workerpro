@extends('layouts.app')

@section('title', 'Sertifikat - WorkerPro')

@section('content')
<header class="header">
    <a class="back" href="{{ route('courses.quiz') }}">‹</a>
    <div>
        <h1>Pelatihan AI</h1>
        <p>Sertifikat</p>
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

    <div class="step done">
        <div class="circle">✓</div>
        <span>Kuis</span>
    </div>

    <div class="step active">
        <div class="circle">4</div>
        <span>Sertifikat</span>
    </div>
</section>

<main class="container">
    <section class="certificate">
        <p style="letter-spacing:8px;color:#92400e;font-weight:800">
            SERTIFIKAT DIGITAL
        </p>

        <h1>
            {{ auth()->user()->name }}
        </h1>

        <p>Telah menyelesaikan program pelatihan</p>

        <h2>Pelatihan AI WorkerPro</h2>

        <p>
            Nilai Kuis:
            <b>{{ $attempt ? $attempt->score : 0 }}/{{ $attempt ? $attempt->total_questions : 10 }}</b>
        </p>

        <p>
            Tanggal:
            {{ now()->translatedFormat('d M Y') }}
        </p>

        <hr style="margin:34px auto;width:70%;border:0;border-top:1px solid #e5e7eb">

        <h3>WorkerPro Platform Pengembangan Karir</h3>
    </section>

    <div class="certificate-actions print-hide">
        <button onclick="window.print()" class="full-btn blue certificate-action-btn">
            Cetak Sertifikat
        </button>

        <a href="{{ route('dashboard') }}" class="full-btn certificate-home-btn">
            Kembali ke Beranda
        </a>
    </div>
</main>
@endsection