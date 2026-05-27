@extends('layouts.app')

@section('title', 'Kelola Lowongan')

@section('content')
<header class="header">
    <a class="back" href="{{ route('profile.show') }}">‹</a>
    <div>
        <h1>Kelola Lowongan</h1>
        <p>Daftar lowongan pekerjaan WorkerPro</p>
    </div>
</header>

<main class="container">
    <a href="{{ route('admin.jobs.create') }}" class="full-btn blue" style="margin-bottom:18px">
        + Tambah Lowongan
    </a>

    @forelse($jobs as $job)
        <article class="card job-card">
            <h3 style="margin:0 0 6px">
                {{ $job->title }}
            </h3>

            <p style="margin:0 0 8px;color:#475569">
                {{ $job->company }} • {{ $job->location }}
            </p>

            <p style="margin:0 0 10px">
                <b>{{ $job->salary }}</b>
            </p>

            <p style="margin:0 0 12px;color:#64748b;line-height:1.5">
                {{ $job->description }}
            </p>

            <div class="job-tag-wrap">
                @foreach(($job->tags ?: []) as $tag)
                    <span class="chip">{{ $tag }}</span>
                @endforeach
            </div>

            <span class="badge" style="background:#eafff0;color:#00a94c">
                Aktif
            </span>
        </article>
    @empty
        <section class="empty-search">
            <div>
                <h3>Belum Ada Lowongan</h3>
                <p>Silakan tambah lowongan pekerjaan baru.</p>
            </div>
        </section>
    @endforelse
</main>
@endsection