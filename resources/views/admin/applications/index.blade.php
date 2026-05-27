@extends('layouts.app')

@section('title', 'Kelola Lamaran')

@section('content')
<header class="header">
    <a class="back" href="{{ route('profile.show') }}">‹</a>

    <div>
        <h1>Kelola Lamaran</h1>
        <p>ACC atau tolak lamaran pengguna</p>
    </div>
</header>

<main class="container">
    @forelse($applications as $application)
        @php
            $applicationStatus = $application->status ?? 'Diproses';

            $statusColor = match($applicationStatus) {
                'Diterima' => '#00a94c',
                'Ditolak' => '#dc2626',
                default => '#f97316',
            };

            $statusBg = match($applicationStatus) {
                'Diterima' => '#dcffe8',
                'Ditolak' => '#fee2e2',
                default => '#fff7ed',
            };
        @endphp

        <article class="card job-card">
            <div style="display:flex;justify-content:space-between;gap:12px;align-items:flex-start">
                <div>
                    <h3 style="margin:0 0 6px">
                        {{ $application->job_title ?? 'Lamaran Pekerjaan' }}
                    </h3>

                    <p style="margin:0 0 6px;color:#475569">
                        {{ $application->company ?? '-' }} • {{ $application->location ?? '-' }}
                    </p>

                    <p style="margin:0 0 6px">
                        <b>{{ $application->salary ?? '-' }}</b>
                    </p>

                    <p style="margin:0;color:#64748b">
                        Pelamar:
                        <b>{{ $application->user->name ?? 'User tidak ditemukan' }}</b>
                    </p>

                    <p style="margin:4px 0 0;color:#64748b">
                        Email:
                        {{ $application->user->email ?? '-' }}
                    </p>
                </div>

                <span class="badge" style="background:{{ $statusBg }};color:{{ $statusColor }}">
                    {{ $applicationStatus }}
                </span>
            </div>

            <div class="admin-status-actions">
                <form method="POST" action="{{ route('admin.applications.status', $application->id) }}">
                    @csrf
                    <input type="hidden" name="status" value="Diproses">

                    <button type="submit" class="full-btn" style="height:46px;background:#f97316">
                        Diproses
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.applications.status', $application->id) }}">
                    @csrf
                    <input type="hidden" name="status" value="Diterima">

                    <button type="submit" class="full-btn green" style="height:46px">
                        Terima
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.applications.status', $application->id) }}">
                    @csrf
                    <input type="hidden" name="status" value="Ditolak">

                    <button type="submit" class="full-btn" style="height:46px;background:#ef4444">
                        Tolak
                    </button>
                </form>
            </div>
        </article>
    @empty
        <section class="empty-search">
            <div>
                <h3>Belum Ada Lamaran</h3>
                <p>Lamaran pengguna akan muncul di sini.</p>
            </div>
        </section>
    @endforelse
</main>
@endsection
