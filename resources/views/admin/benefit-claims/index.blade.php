@extends('layouts.app')

@section('title', 'Kelola Ajuan Jaminan Sosial')

@section('content')
<header class="header">
    <a class="back" href="{{ route('profile.show') }}">‹</a>

    <div>
        <h1>Kelola Ajuan Jaminan Sosial</h1>
        <p>Terima atau tolak ajuan BPJS pengguna</p>
    </div>
</header>

<main class="container">
    @forelse($claims as $claim)
        @php
            $claimStatus = $claim->status ?? 'Diproses';

            $statusColor = match($claimStatus) {
                'Diterima' => '#00a94c',
                'Ditolak' => '#dc2626',
                default => '#f97316',
            };

            $statusBg = match($claimStatus) {
                'Diterima' => '#dcffe8',
                'Ditolak' => '#fee2e2',
                default => '#fff7ed',
            };
        @endphp

        <article class="card admin-bpjs-card">
            <div class="admin-bpjs-head">
                <div>
                    <h3 style="margin:0 0 8px">
                        {{ $claim->claim_type ?? 'BPJS Kesehatan' }}
                    </h3>

                    <p class="admin-bpjs-user">
                        Pelamar:
                        <b>{{ $claim->user->name ?? 'User tidak ditemukan' }}</b>
                    </p>

                    <p class="admin-bpjs-user">
                        Email:
                        {{ $claim->user->email ?? '-' }}
                    </p>

                    <p class="admin-bpjs-user">
                        Kode:
                        {{ $claim->claim_number ?? '-' }}
                    </p>
                </div>

                <span class="badge" style="background:{{ $statusBg }};color:{{ $statusColor }}">
                    {{ $claimStatus }}
                </span>
            </div>

            <div class="admin-status-actions">
                <form method="POST" action="{{ route('admin.benefit.claims.status', $claim->id) }}">
                    @csrf
                    <input type="hidden" name="status" value="Diproses">

                    <button type="submit" class="full-btn" style="background:#f97316">
                        Diproses
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.benefit.claims.status', $claim->id) }}">
                    @csrf
                    <input type="hidden" name="status" value="Diterima">

                    <button type="submit" class="full-btn green">
                        Terima
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.benefit.claims.status', $claim->id) }}">
                    @csrf
                    <input type="hidden" name="status" value="Ditolak">

                    <button type="submit" class="full-btn" style="background:#ef4444">
                        Tolak
                    </button>
                </form>
            </div>
        </article>
    @empty
        <section class="empty-search">
            <div>
                <h3>Belum Ada Ajuan</h3>
                <p>Ajuan jaminan sosial pengguna akan muncul di sini.</p>
            </div>
        </section>
    @endforelse
</main>
@endsection
