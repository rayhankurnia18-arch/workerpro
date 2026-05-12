@extends('layouts.app')
@section('title', 'Lamaran Saya')
@section('content')
<header class="header"><a class="back" href="{{ route('jobs.index') }}">‹</a><div><h1>Lamaran Saya</h1><p>Status lamaran pekerjaan Anda</p></div></header>
<main class="container">
    <div class="job-tabs"><a class="tab" href="{{ route('jobs.index') }}">⌕ Cari Lowongan</a><a class="tab active" href="{{ route('jobs.applications') }}">▤ Lamaran Saya</a></div>
    @forelse($applications as $app)
        <article class="card job-card">
            <div style="display:flex;justify-content:space-between;gap:14px"><div><h3 style="margin:0 0 6px">{{ $app->job_title }}</h3><p style="margin:0;color:#475569">{{ $app->company }} • {{ $app->location }}</p><p><b>{{ $app->salary }}</b></p></div><span class="badge" style="background:#eafff0;color:#00a94c;height:max-content">{{ $app->status }}</span></div>
        </article>
    @empty
        <section class="empty-search"><div><h3>Belum Ada Lamaran</h3><p>Mulai cari lowongan yang sesuai dengan skill Anda.</p><a class="full-btn blue" style="margin-top:14px" href="{{ route('jobs.index') }}">Cari Lowongan</a></div></section>
    @endforelse
</main>
@endsection
