@extends('layouts.app')

@section('title', 'Perlindungan Sosial')

@section('content')
<header class="header">
    <a class="back" href="{{ route('dashboard') }}">‹</a>
    <div>
        <h1>Perlindungan Sosial</h1>
        <p>Status BPJS & Jaminan Anda</p>
    </div>
</header>

<main class="container">
    @if($isClaimed)
        <div class="alert-row alert-green">
            ✓ Klaim {{ $claimCode }} disetujui. Aktif sampai {{ $expiresAt }}.
        </div>
    @else
        <div class="alert-row alert-yellow">
            ⓘ Anda belum memiliki klaim aktif. Ajukan klaim untuk mengaktifkan perlindungan sosial.
        </div>
    @endif

    <h3 class="section-title">⌑ Status Kepesertaan</h3>

    @foreach($benefits as $benefit)
        <section class="card benefit-card {{ $isClaimed ? 'benefit-active' : 'benefit-inactive' }}">
            <div class="module-icon">
                {{ $benefit['icon'] }}
            </div>

            <div>
                <h3 style="margin:0 0 8px">
                    {{ $benefit['name'] }}
                </h3>

                @if($isClaimed)
                    <p class="status-active" style="margin:0 0 14px">
                        ✓ Aktif
                    </p>

                    <p style="margin:0;color:#0f172a">
                        Berlaku Hingga<br>
                        <b>{{ $expiresAt }}</b>
                    </p>
                @else
                    <p class="status-inactive" style="margin:0 0 14px">
                        ○ Belum Aktif
                    </p>

                    <p style="margin:0;color:#64748b">
                        Berlaku Hingga<br>
                        <b>-</b>
                    </p>
                @endif
            </div>

            <div>
                <p style="margin:0 0 8px;color:#0f172a">
                    Iuran/bulan
                </p>

                @if($isClaimed)
                    <b>{{ $benefit['price'] }}</b>
                @else
                    <b style="color:#94a3b8">
                        Belum tersedia
                    </b>
                @endif
            </div>
        </section>
    @endforeach

    <h3 class="section-title">▣ Klaim Perlindungan Sosial</h3>

    @if(!$isClaimed)
        <section class="card question-card claim-empty-card">
            <div class="claim-icon">♢</div>

            <h3 style="margin:0 0 6px">
                Belum Ada Klaim
            </h3>

            <p style="margin:0;color:#64748b">
                Akun baru belum otomatis memiliki klaim. Ajukan klaim jika membutuhkan bantuan.
            </p>

            <form method="POST" action="{{ route('benefits.claim') }}" style="margin-top:16px">
                @csrf

                <input type="hidden" name="claim_type" value="BPJS Kesehatan">

                <button type="submit" class="full-btn green claim-btn">
                    Ajukan Klaim Sekarang
                </button>
            </form>
        </section>
    @else
        <section class="card question-card claim-success-card">
            <div class="claim-icon active">✓</div>

            <h3 style="margin:0 0 6px">
                Klaim Disetujui
            </h3>

            <p style="margin:0;color:#64748b">
                Klaim {{ $claimType }} dengan kode {{ $claimCode }} sudah aktif.
            </p>

            <p style="margin:10px 0 0;color:#64748b">
                Masa berlaku sampai <b style="color:#0f172a">{{ $expiresAt }}</b>.
            </p>
        </section>
    @endif

    <h3 class="section-title">▣ Manfaat & Layanan</h3>

    <section class="card question-card">
        <div class="lesson-row">
            <span class="num">⚕</span>

            <div>
                <b>Kesehatan</b>
                <p style="margin:4px 0;color:#64748b">
                    Pemeriksaan gratis
                </p>
            </div>

            @if($isClaimed)
                <span class="badge" style="margin-left:auto;background:#eafff0;color:#00a94c">
                    Tersedia
                </span>
            @else
                <span class="badge" style="margin-left:auto;background:#f1f5f9;color:#64748b">
                    Belum Aktif
                </span>
            @endif
        </div>
    </section>
</main>
@endsection