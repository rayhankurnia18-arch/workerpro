@extends('layouts.app')

@section('title', 'Pembayaran Jaminan Sosial')

@section('content')
<header class="header">
    <a class="back" href="{{ route('benefits.index') }}">‹</a>
    <div>
        <h1>Pembayaran Jaminan Sosial</h1>
        <p>Perpanjang perlindungan sosial Anda</p>
    </div>
</header>

<main class="container">
    <section class="card question-card">
        <h3 style="margin-top:0">Detail Pembayaran</h3>

        <div class="info-line">
            🛡 <span>{{ $claim->claim_type ?? 'BPJS Kesehatan' }}</span>
        </div>

        <div class="info-line">
            ▣ <span>Kode Klaim: {{ $claim->claim_number }}</span>
        </div>

        <div class="info-line">
            ⏳ 
            <span>
                Masa aktif saat ini:
                {{ $claim->expires_at ? $claim->expires_at->format('d M Y') : '-' }}
            </span>
        </div>

        <div class="alert-row alert-blue">
            Total simulasi pembayaran: <b>Rp 68.800</b>
        </div>

        <p style="color:#64748b;line-height:1.6">
            Ini adalah pembayaran demo untuk project lokal. Setelah tombol bayar ditekan,
            status pembayaran menjadi lunas dan masa aktif diperpanjang 1 tahun.
        </p>

        <form method="POST" action="{{ route('benefits.pay') }}">
            @csrf

            <button type="submit" class="full-btn green">
                Bayar & Perpanjang Sekarang
            </button>
        </form>
    </section>
</main>
@endsection