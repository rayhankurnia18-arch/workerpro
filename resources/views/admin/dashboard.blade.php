@extends('layouts.app')

@section('title', 'Admin WorkerPro')

@section('content')
<header class="header">
    <a class="back" href="{{ route('profile.show') }}">‹</a>
    <div>
        <h1>Admin WorkerPro</h1>
        <p>Kelola lowongan dan lamaran pengguna</p>
    </div>
</header>

<main class="container">
    <section class="grad-panel">
        <div class="module-icon" style="background:rgba(255,255,255,.16);color:#fff">
            <i data-lucide="settings"></i>
        </div>
        <div>
            <h2 style="margin:0 0 6px">Dashboard Admin</h2>
            <p style="margin:0">Selamat datang di halaman admin WorkerPro</p>
        </div>
    </section>

    <section class="features">
        <a href="{{ route('admin.jobs') }}" class="feature-card admin-dashboard-card">
            <div class="feature-icon bg-blue">
                <i data-lucide="briefcase"></i>
            </div>
            <h3>Total Lowongan</h3>
            <p>{{ $totalJobs ?? 0 }} lowongan tersedia</p>
        </a>

        <a href="{{ route('admin.applications') }}" class="feature-card admin-dashboard-card">
            <div class="feature-icon bg-green">
                <i data-lucide="file-text"></i>
            </div>
            <h3>Total Lamaran</h3>
            <p>{{ $totalApplications ?? 0 }} lamaran masuk</p>
        </a>

        <a href="{{ route('admin.applications') }}" class="feature-card admin-dashboard-card">
            <div class="feature-icon bg-orange">
                <i data-lucide="clock"></i>
            </div>
            <h3>Diproses</h3>
            <p>{{ $processedApplications ?? 0 }} lamaran diproses</p>
        </a>

        <a href="{{ route('admin.applications') }}" class="feature-card admin-dashboard-card">
            <div class="feature-icon bg-purple">
                <i data-lucide="check-circle"></i>
            </div>
            <h3>Diterima</h3>
            <p>{{ $acceptedApplications ?? 0 }} lamaran diterima</p>
        </a>
    </section>
</main>
@endsection