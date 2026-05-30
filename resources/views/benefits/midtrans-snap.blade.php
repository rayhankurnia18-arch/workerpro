@extends('layouts.app')

@section('title', 'Pembayaran Jaminan')

@section('content')
<div class="container">
    <div class="wp-payment-card">
        <div class="wp-payment-icon">
            <i data-lucide="shield-check"></i>
        </div>

        <p class="wp-payment-label">Pembayaran Jaminan Sosial</p>

        <h1>Selesaikan Pembayaran</h1>

        <p class="wp-payment-desc">
            Pembayaran iuran jaminan sosial akan memperpanjang masa aktif perlindungan Anda selama 1 bulan.
        </p>

        <div class="wp-payment-summary">
            <div>
                <span>Total Pembayaran</span>
                <b>Rp {{ number_format($amount, 0, ',', '.') }}</b>
            </div>

            <div>
                <span>Status</span>
                <b>Menunggu pembayaran</b>
            </div>
        </div>

        <button id="pay-button" class="full-btn blue">
            Bayar Sekarang
        </button>

        <a href="{{ route('benefits.index') }}" class="wp-payment-back">
            Kembali ke Jaminan
        </a>
    </div>
</div>

<style>
.wp-payment-card{
    max-width:520px;
    margin:34px auto;
    background:#fff;
    border:1px solid #e7eaf0;
    border-radius:24px;
    padding:32px;
    text-align:center;
    box-shadow:0 20px 60px rgba(15,23,42,.10);
}

.wp-payment-icon{
    width:68px;
    height:68px;
    border-radius:22px;
    margin:0 auto 18px;
    background:linear-gradient(135deg,#145cff,#9d25ff);
    color:#fff;
    display:grid;
    place-items:center;
}

.wp-payment-icon svg{
    width:32px;
    height:32px;
}

.wp-payment-label{
    color:#7c3aed;
    font-weight:900;
    letter-spacing:.08em;
    text-transform:uppercase;
    font-size:12px;
    margin:0 0 10px;
}

.wp-payment-card h1{
    margin:0 0 10px;
    font-size:32px;
    color:#0f172a;
}

.wp-payment-desc{
    color:#64748b;
    line-height:1.6;
    margin:0 0 24px;
}

.wp-payment-summary{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
    margin:22px 0;
}

.wp-payment-summary div{
    border:1px solid #e7eaf0;
    background:#f8fafc;
    border-radius:16px;
    padding:16px;
    text-align:left;
}

.wp-payment-summary span{
    display:block;
    color:#64748b;
    font-size:12px;
    font-weight:800;
    margin-bottom:6px;
}

.wp-payment-summary b{
    color:#0f172a;
    font-size:16px;
}

.wp-payment-back{
    display:inline-flex;
    margin-top:18px;
    color:#64748b;
    font-weight:800;
}

@media(max-width:720px){
    .wp-payment-card{
        margin:18px auto;
        padding:24px 18px;
    }

    .wp-payment-summary{
        grid-template-columns:1fr;
    }
}
</style>

<script
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ $clientKey }}">
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const payButton = document.getElementById('pay-button');

    payButton.addEventListener('click', function () {
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result) {
                window.location.href = "{{ route('benefits.index') }}";
            },
            onPending: function(result) {
                window.location.href = "{{ route('benefits.index') }}";
            },
            onError: function(result) {
                alert('Pembayaran gagal. Silakan coba lagi.');
            },
            onClose: function() {
                console.log('User menutup popup pembayaran.');
            }
        });
    });
});
</script>
@endsection