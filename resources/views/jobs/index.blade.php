@extends('layouts.app')

@section('title', 'Cari Pekerjaan')

@section('content')
<header class="header">
    <a class="back" href="{{ route('dashboard') }}">‹</a>
    <div>
        <h1>Cari Pekerjaan</h1>
        <p>Temukan pekerjaan impian Anda</p>
    </div>
</header>

<main class="container">
    <div class="job-tabs">
        <a class="tab active" href="{{ route('jobs.index') }}">
            ⌕ Cari Lowongan
        </a>

        <a class="tab" href="{{ route('jobs.applications') }}">
            ▤ Lamaran Saya
        </a>
    </div>

    <section class="card search-box">
        <form method="POST" action="{{ route('jobs.skill.add') }}" class="input-row">
            @csrf

            <input 
                class="input" 
                name="skill" 
                placeholder="Tambah skill..."
            >

            <button class="small-btn" type="submit">
                +
            </button>
        </form>

        <p style="margin:14px 0 8px;color:#475569;font-size:13px">
            Saran:
        </p>

        @php
            $selectedSkillsLower = collect($skills)
                ->map(fn($item) => strtolower(trim($item)))
                ->toArray();
        @endphp

        <div class="skill-chip-wrap">
            @foreach($suggestions as $skill)
                @if(!in_array(strtolower(trim($skill)), $selectedSkillsLower))
                    <form 
                        method="POST" 
                        action="{{ route('jobs.skill.add') }}" 
                        class="chip-form"
                    >
                        @csrf

                        <input 
                            type="hidden" 
                            name="skill" 
                            value="{{ $skill }}"
                        >

                        <button 
                            type="submit" 
                            class="chip chip-btn"
                        >
                            + {{ $skill }}
                        </button>
                    </form>
                @endif
            @endforeach

            @foreach($skills as $skill)
                <span class="chip active-chip">
                    {{ $skill }}
                </span>
            @endforeach
        </div>
    </section>

    <a 
        href="{{ route('jobs.index', ['search' => 1]) }}" 
        class="full-btn blue search-lowongan-btn"
        style="margin-top:14px"
    >
        <span class="icon">⌕</span>
        <span>Cari Lowongan</span>
    </a>

    @if($searched)
        @forelse($jobs as $job)
            <article class="card job-card">
                <h3 style="margin:0 0 6px">
                    {{ $job['title'] }}
                </h3>

                <p style="margin:0 0 8px;color:#475569">
                    {{ $job['company'] }} • {{ $job['location'] }}
                </p>

                <p style="margin:0 0 8px">
                    <b>{{ $job['salary'] }}</b>
                </p>

                <div class="job-tag-wrap">
                    @foreach($job['tags'] as $tag)
                        <span class="chip">
                            {{ $tag }}
                        </span>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('jobs.apply.form') }}">
                    <input type="hidden" name="job_title" value="{{ $job['title'] }}">
                    <input type="hidden" name="company" value="{{ $job['company'] }}">
                    <input type="hidden" name="location" value="{{ $job['location'] }}">
                    <input type="hidden" name="salary" value="{{ $job['salary'] }}">

                    <button class="full-btn blue" type="submit">
                        Lamar Sekarang
                    </button>
                </form>
            </article>
        @empty
            <section class="empty-search">
                <div>
                    <div style="font-size:48px;color:var(--blue)">
                        ⌕
                    </div>

                    <h3>Lowongan Tidak Ditemukan</h3>

                    <p>
                        Coba tambahkan skill lain atau hapus filter skill yang terlalu spesifik.
                    </p>
                </div>
            </section>
        @endforelse
    @else
        <section class="empty-search">
            <div>
                <div style="font-size:48px;color:var(--blue)">
                    ⌕
                </div>

                <h3>Mulai Pencarian</h3>

                <p>
                    Tambahkan keterampilan Anda untuk menemukan lowongan yang cocok
                </p>
            </div>
        </section>
    @endif
</main>
@endsection