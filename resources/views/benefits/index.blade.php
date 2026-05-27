@extends('layouts.app')

@section('title', 'Perlindungan Sosial')

@section('content')
@php
    $claim = $claim ?? null;

    $benefits = $benefits ?? [
        [
            'name' => 'BPJS Kesehatan',
            'price' => 'Rp 42.000',
        ],
        [
            'name' => 'BPJS Ketenagakerjaan',
            'price' => 'Rp 16.800',
        ],
        [
            'name' => 'Jaminan Kecelakaan Kerja',
            'price' => 'Rp 10.000',
        ],
    ];

    $claimStatus = $claim->status ?? null;

    $isProcessing = $claimStatus === 'Diproses';
    $isApproved = $claimStatus === 'Diterima';
    $isRejected = $claimStatus === 'Ditolak';

    $claimType = $claim->claim_type ?? 'BPJS Kesehatan';
    $claimCode = $claim->claim_number ?? '-';

    $expiresDate = null;

    if ($claim && $claim->expires_at) {
        $expiresDate = $claim->expires_at;
    } elseif ($claim && $claim->approved_at) {
        $expiresDate = $claim->approved_at->copy()->addYear();
    }

    $isExpired = $isApproved && $expiresDate && now()->greaterThan($expiresDate);
    $isActive = $isApproved && !$isExpired;

    $expiresAt = $expiresDate ? $expiresDate->format('d M Y') : '-';

    $totalPayment = 'Rp 68.800';

    $statusLabel = match(true) {
        !$claim => 'Belum Aktif',
        $isProcessing => 'Diproses',
        $isActive => 'Aktif',
        $isExpired => 'Perlu Diperbarui',
        $isRejected => 'Ditolak',
        default => 'Belum Aktif',
    };

    $statusIcon = match(true) {
        !$claim => 'shield-plus',
        $isProcessing => 'clock-3',
        $isActive => 'badge-check',
        $isExpired => 'refresh-cw',
        $isRejected => 'x-circle',
        default => 'shield',
    };

    $statusClass = match(true) {
        !$claim => 'neutral',
        $isProcessing => 'processing',
        $isActive => 'active',
        $isExpired => 'warning',
        $isRejected => 'rejected',
        default => 'neutral',
    };

    $statusMessage = match(true) {
        !$claim => 'Akun Anda belum memiliki klaim aktif. Ajukan klaim untuk mulai mengaktifkan perlindungan sosial.',
        $isProcessing => 'Ajuan ' . $claimType . ' dengan kode ' . $claimCode . ' sedang menunggu keputusan admin.',
        $isActive => 'Klaim ' . $claimCode . ' aktif sampai ' . $expiresAt . '.',
        $isExpired => 'Masa aktif jaminan sosial Anda sudah berakhir. Silakan lakukan pembayaran untuk memperbarui.',
        $isRejected => 'Ajuan ' . $claimType . ' dengan kode ' . $claimCode . ' ditolak admin.',
        default => 'Status perlindungan sosial Anda belum aktif.',
    };
@endphp

<style>
/* WORKERPRO BENEFITS MODERN - INLINE FIX */
html,body{overflow-x:hidden !important;}
body{background:#f6f7fb !important;}
.wp-benefits-page,.wp-benefits-page *{box-sizing:border-box;}
.wp-benefits-page{min-height:100vh;padding-bottom:98px;background:radial-gradient(circle at 10% 0%,rgba(124,58,237,.12),transparent 32%),radial-gradient(circle at 92% 8%,rgba(37,99,235,.10),transparent 30%),linear-gradient(180deg,#f5f3ff 0%,#f8fafc 340px,#f6f7fb 100%);font-family:Inter,Arial,sans-serif;color:#0f172a;}
.wp-benefits-header{position:sticky;top:0;z-index:40;background:rgba(255,255,255,.86);backdrop-filter:blur(18px);border-bottom:1px solid rgba(226,232,240,.86);}
.wp-benefits-header-inner{width:min(1440px,calc(100vw - 48px));height:78px;margin:0 auto;display:flex;align-items:center;gap:16px;}
.wp-benefits-back{width:42px;height:42px;border-radius:14px;display:grid;place-items:center;color:#0f172a;background:#fff;border:1px solid #e7eaf0;box-shadow:0 10px 25px rgba(15,23,42,.06);font-size:26px;line-height:1;text-decoration:none;transition:.2s ease;}
.wp-benefits-back:hover{transform:translateY(-2px);border-color:#c4b5fd;color:#6d28d9;}
.wp-benefits-title h1{margin:0;font-size:24px;font-weight:950;letter-spacing:-.04em;color:#111827;}
.wp-benefits-title p{margin:5px 0 0;color:#64748b;font-size:13px;font-weight:650;}
.wp-benefits-main{width:min(1440px,calc(100vw - 48px));margin:0 auto;padding:28px 0 38px;}
.wp-benefits-hero{position:relative;overflow:hidden;display:grid;grid-template-columns:minmax(0,1fr) minmax(320px,420px);gap:22px;align-items:stretch;border-radius:34px;padding:28px;background:linear-gradient(135deg,#1d4ed8,#5b21b6 50%,#9333ea);color:#fff;box-shadow:0 28px 80px rgba(88,28,135,.22);isolation:isolate;margin-bottom:26px;}
.wp-benefits-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.08) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.08) 1px,transparent 1px);background-size:52px 52px;opacity:.4;pointer-events:none;}
.wp-benefits-hero::after{content:"";position:absolute;right:-70px;bottom:-95px;width:270px;height:270px;border-radius:999px;background:rgba(255,255,255,.16);pointer-events:none;}
.wp-benefits-hero-copy,.wp-benefits-summary{position:relative;z-index:1;}
.wp-benefits-kicker{width:max-content;display:inline-flex;align-items:center;gap:9px;padding:9px 14px;border-radius:999px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.24);color:#fff;font-size:13px;font-weight:900;}
.wp-benefits-kicker svg,.wp-benefits-kicker [data-lucide]{width:17px !important;height:17px !important;stroke:#fff !important;}
.wp-benefits-hero h2{margin:26px 0 14px;font-size:clamp(34px,4.6vw,64px);line-height:1;letter-spacing:-.06em;font-weight:950;max-width:780px;}
.wp-benefits-hero p{margin:0;color:rgba(255,255,255,.84);line-height:1.7;font-size:16px;max-width:720px;}
.wp-benefits-hero-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:26px;}
.wp-benefits-btn{min-height:54px;padding:0 20px;border:0;border-radius:16px;display:inline-flex;align-items:center;justify-content:center;gap:9px;font-size:15px;font-weight:950;text-decoration:none;cursor:pointer;transition:.2s ease;}
.wp-benefits-btn svg,.wp-benefits-btn [data-lucide]{width:19px !important;height:19px !important;}
.wp-benefits-btn.primary{background:#fff;color:#6d28d9;box-shadow:0 18px 42px rgba(15,23,42,.20);}
.wp-benefits-btn.primary svg,.wp-benefits-btn.primary [data-lucide]{stroke:#6d28d9 !important;}
.wp-benefits-btn.ghost{background:rgba(255,255,255,.13);border:1px solid rgba(255,255,255,.24);color:#fff;}
.wp-benefits-btn.ghost svg,.wp-benefits-btn.ghost [data-lucide]{stroke:#fff !important;}
.wp-benefits-summary{border-radius:28px;background:rgba(255,255,255,.95);color:#111827;padding:24px;box-shadow:0 22px 60px rgba(15,23,42,.18);display:flex;flex-direction:column;justify-content:center;}
.wp-benefits-summary-top{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:20px;}
.wp-benefits-status-icon{width:58px;height:58px;border-radius:20px;display:grid;place-items:center;background:#f3e8ff;color:#7c3aed;}
.wp-benefits-status-icon svg,.wp-benefits-status-icon [data-lucide]{width:28px !important;height:28px !important;stroke:currentColor !important;}
.wp-benefits-status-badge{display:inline-flex;align-items:center;justify-content:center;min-height:34px;padding:0 12px;border-radius:999px;font-size:12px;font-weight:950;}
.wp-benefits-status-badge.active{background:#dcfce7;color:#15803d;}
.wp-benefits-status-badge.processing{background:#fff7ed;color:#f97316;}
.wp-benefits-status-badge.warning{background:#fef3c7;color:#b45309;}
.wp-benefits-status-badge.rejected{background:#fee2e2;color:#dc2626;}
.wp-benefits-status-badge.neutral{background:#eef2ff;color:#4f46e5;}
.wp-benefits-summary h3{margin:0 0 8px;font-size:27px;line-height:1.08;font-weight:950;letter-spacing:-.04em;}
.wp-benefits-summary p{margin:0;color:#64748b;line-height:1.6;font-size:14px;}
.wp-benefits-summary-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:20px;}
.wp-benefits-mini{border-radius:18px;border:1px solid #e6e9f2;background:#f8fafc;padding:14px;}
.wp-benefits-mini span{display:block;color:#64748b;font-size:12px;font-weight:800;margin-bottom:5px;}
.wp-benefits-mini b{display:block;color:#111827;font-size:15px;overflow-wrap:anywhere;}
.wp-benefits-alert{display:flex;align-items:center;gap:12px;padding:15px 16px;border-radius:18px;background:#fff;border:1px solid #e6e9f2;box-shadow:0 12px 30px rgba(15,23,42,.05);margin-bottom:24px;color:#334155;font-weight:750;}
.wp-benefits-alert svg,.wp-benefits-alert [data-lucide]{width:21px !important;height:21px !important;flex:0 0 auto;}
.wp-benefits-alert.active{border-color:#bbf7d0;background:#f0fdf4;color:#15803d;}
.wp-benefits-alert.processing{border-color:#fed7aa;background:#fff7ed;color:#c2410c;}
.wp-benefits-alert.warning{border-color:#fde68a;background:#fffbeb;color:#92400e;}
.wp-benefits-alert.rejected{border-color:#fecaca;background:#fff1f2;color:#b91c1c;}
.wp-benefits-alert.neutral{border-color:#bfdbfe;background:#eff6ff;color:#1d4ed8;}
.wp-benefits-section{margin-top:26px;}
.wp-benefits-section-head{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;margin:0 0 16px;}
.wp-benefits-section-title span{display:inline-flex;align-items:center;gap:8px;color:#7c3aed;font-size:13px;font-weight:950;text-transform:uppercase;letter-spacing:.08em;margin-bottom:7px;}
.wp-benefits-section-title span svg,.wp-benefits-section-title span [data-lucide]{width:17px !important;height:17px !important;stroke:#7c3aed !important;}
.wp-benefits-section-title h2{margin:0;font-size:clamp(24px,3vw,36px);font-weight:950;line-height:1.1;letter-spacing:-.04em;color:#111827;}
.wp-benefits-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;}
.wp-benefit-modern-card{position:relative;overflow:hidden;min-height:245px;border-radius:28px;background:#fff;border:1px solid #e6e9f2;box-shadow:0 16px 42px rgba(15,23,42,.07);padding:22px;transition:.22s ease;}
.wp-benefit-modern-card::after{content:"";position:absolute;right:-48px;bottom:-68px;width:160px;height:160px;border-radius:999px;background:var(--benefit-glow,#ede9fe);filter:blur(8px);opacity:.65;pointer-events:none;}
.wp-benefit-modern-card-inner{position:relative;z-index:1;height:100%;display:flex;flex-direction:column;}
.wp-benefit-icon{width:58px;height:58px;border-radius:19px;display:grid;place-items:center;background:var(--benefit-color,#7c3aed);color:#fff;box-shadow:0 14px 30px var(--benefit-shadow,rgba(124,58,237,.24));}
.wp-benefit-icon svg,.wp-benefit-icon [data-lucide]{width:27px !important;height:27px !important;stroke:#fff !important;}
.wp-benefit-modern-card h3{margin:22px 0 8px;color:#111827;font-size:20px;font-weight:950;letter-spacing:-.02em;}
.wp-benefit-status-row{display:flex;align-items:center;gap:8px;margin-bottom:14px;font-size:14px;font-weight:900;}
.wp-benefit-status-row svg,.wp-benefit-status-row [data-lucide]{width:18px !important;height:18px !important;stroke:currentColor !important;}
.wp-benefit-status-row.active{color:#16a34a;}
.wp-benefit-status-row.processing{color:#f97316;}
.wp-benefit-status-row.warning{color:#b45309;}
.wp-benefit-status-row.rejected{color:#dc2626;}
.wp-benefit-status-row.neutral{color:#94a3b8;}
.wp-benefit-info{margin-top:auto;display:grid;grid-template-columns:1fr 1fr;gap:10px;}
.wp-benefit-info div{padding:12px;border-radius:16px;background:#f8fafc;border:1px solid #eef2f7;}
.wp-benefit-info span{display:block;color:#64748b;font-size:12px;font-weight:800;margin-bottom:5px;}
.wp-benefit-info b{display:block;color:#111827;font-size:14px;overflow-wrap:anywhere;}
.wp-card-health{--benefit-color:#10b981;--benefit-glow:#dcfce7;--benefit-shadow:rgba(16,185,129,.25);}
.wp-card-work{--benefit-color:#2563eb;--benefit-glow:#dbeafe;--benefit-shadow:rgba(37,99,235,.25);}
.wp-card-accident{--benefit-color:#8b5cf6;--benefit-glow:#ede9fe;--benefit-shadow:rgba(139,92,246,.25);}
.wp-benefits-lower{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:16px;align-items:stretch;}
.wp-claim-modern,.wp-service-modern{border-radius:30px;background:#fff;border:1px solid #e6e9f2;box-shadow:0 16px 42px rgba(15,23,42,.07);padding:24px;}
.wp-claim-modern{display:flex;flex-direction:column;gap:18px;}
.wp-claim-icon{width:58px;height:58px;border-radius:20px;display:grid;place-items:center;background:#eff6ff;color:#2563eb;}
.wp-claim-icon.active{background:#dcfce7;color:#16a34a;}
.wp-claim-icon.warning{background:#fff7ed;color:#f97316;}
.wp-claim-icon.rejected{background:#fee2e2;color:#dc2626;}
.wp-claim-icon.processing{background:#fff7ed;color:#f97316;}
.wp-claim-icon svg,.wp-claim-icon [data-lucide]{width:27px !important;height:27px !important;stroke:currentColor !important;}
.wp-claim-modern h3{margin:0;font-size:24px;letter-spacing:-.03em;font-weight:950;color:#111827;}
.wp-claim-modern p{margin:0;color:#64748b;line-height:1.6;}
.wp-claim-note{border-radius:18px;padding:14px 16px;line-height:1.6;border:1px solid #fed7aa;background:#fff7ed;color:#9a3412;}
.wp-claim-note.success{border-color:#bbf7d0;background:#f0fdf4;color:#15803d;}
.wp-claim-modern form,.wp-claim-modern a.wp-benefits-full-action{margin-top:auto;}
.wp-benefits-full-action{width:100%;min-height:54px;border:0;border-radius:16px;background:linear-gradient(90deg,#7c3aed,#a855f7);color:#fff !important;font-size:15px;font-weight:950;display:flex;align-items:center;justify-content:center;gap:8px;text-decoration:none;cursor:pointer;box-shadow:0 16px 35px rgba(124,58,237,.22);}
.wp-benefits-full-action svg,.wp-benefits-full-action [data-lucide]{width:19px !important;height:19px !important;stroke:#fff !important;}
.wp-service-grid{display:grid;gap:12px;margin-top:18px;}
.wp-service-item{display:flex;align-items:center;gap:14px;min-height:82px;border-radius:20px;border:1px solid #e6e9f2;background:#f8fafc;padding:14px;}
.wp-service-icon{width:48px;height:48px;border-radius:16px;display:grid;place-items:center;background:#f3e8ff;color:#7c3aed;flex:0 0 auto;}
.wp-service-icon svg,.wp-service-icon [data-lucide]{width:22px !important;height:22px !important;stroke:#7c3aed !important;}
.wp-service-item h3{margin:0 0 4px;color:#111827;font-size:17px;}
.wp-service-item p{margin:0;color:#64748b;font-size:13px;}
.wp-service-badge{margin-left:auto;display:inline-flex;align-items:center;justify-content:center;min-height:30px;padding:0 11px;border-radius:999px;font-size:12px;font-weight:950;white-space:nowrap;}
.wp-service-badge.active{background:#dcfce7;color:#15803d;}
.wp-service-badge.processing,.wp-service-badge.warning{background:#fff7ed;color:#f97316;}
.wp-service-badge.rejected{background:#fee2e2;color:#dc2626;}
.wp-service-badge.neutral{background:#eef2ff;color:#4f46e5;}
@media(hover:hover){.wp-benefits-btn:hover,.wp-benefit-modern-card:hover,.wp-benefits-full-action:hover,.wp-service-item:hover{transform:translateY(-3px);} .wp-benefit-modern-card:hover,.wp-claim-modern:hover,.wp-service-modern:hover{border-color:#ddd6fe;box-shadow:0 24px 60px rgba(15,23,42,.10);}}
@media(max-width:1180px){.wp-benefits-hero{grid-template-columns:1fr;}.wp-benefits-grid{grid-template-columns:1fr;}.wp-benefits-lower{grid-template-columns:1fr;}.wp-benefit-modern-card{min-height:auto;}.wp-benefits-summary{max-width:none;}}
@media(max-width:760px){.wp-benefits-page{padding-bottom:88px;}.wp-benefits-header-inner,.wp-benefits-main{width:min(100%,calc(100vw - 24px));}.wp-benefits-header-inner{height:72px;}.wp-benefits-title h1{font-size:20px;}.wp-benefits-title p{font-size:12px;}.wp-benefits-main{padding-top:18px;}.wp-benefits-hero{border-radius:26px;padding:20px;}.wp-benefits-hero h2{font-size:36px;margin-top:22px;}.wp-benefits-hero p{font-size:14px;}.wp-benefits-hero-actions{display:grid;grid-template-columns:1fr;}.wp-benefits-btn{width:100%;}.wp-benefits-summary{border-radius:24px;padding:20px;}.wp-benefits-summary h3{font-size:24px;}.wp-benefits-summary-grid{grid-template-columns:1fr;}.wp-benefits-alert{align-items:flex-start;}.wp-benefits-section-head{align-items:flex-start;flex-direction:column;}.wp-benefits-section-title h2{font-size:26px;}.wp-benefit-modern-card,.wp-claim-modern,.wp-service-modern{border-radius:24px;padding:20px;}.wp-benefit-info{grid-template-columns:1fr;}.wp-service-item{align-items:flex-start;}.wp-service-badge{margin-left:0;}.wp-service-item{display:grid;grid-template-columns:48px 1fr;}.wp-service-badge{grid-column:2;justify-self:start;}}
@media(max-width:390px){.wp-benefits-hero,.wp-benefits-summary,.wp-benefit-modern-card,.wp-claim-modern,.wp-service-modern{padding:18px;}.wp-benefits-hero h2{font-size:32px;}.wp-benefits-back{width:38px;height:38px;}}


/* SLIDER RINGKASAN JAMINAN SOSIAL */
.wp-benefits-summary-slider{
  padding:18px;
  justify-content:flex-start;
  overflow:hidden;
}
.wp-benefits-slider-head{
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap:14px;
  margin-bottom:14px;
}
.wp-benefits-slider-kicker{
  display:inline-flex;
  margin-bottom:7px;
  color:#7c3aed;
  font-size:12px;
  font-weight:950;
  text-transform:uppercase;
  letter-spacing:.08em;
}
.wp-benefits-slider-head h3{
  margin:0;
  font-size:19px;
  line-height:1.2;
  letter-spacing:-.03em;
}
.wp-benefits-slider-arrows{
  display:flex;
  gap:7px;
  flex:0 0 auto;
}
.wp-benefits-slider-arrows span{
  width:32px;
  height:32px;
  border-radius:999px;
  display:grid;
  place-items:center;
  background:#f3e8ff;
  color:#7c3aed;
  font-size:22px;
  font-weight:900;
  line-height:1;
}
.wp-benefits-summary-track,
.wp-benefits-card-track{
  display:flex;
  gap:14px;
  overflow-x:auto;
  overflow-y:hidden;
  scroll-snap-type:x mandatory;
  scroll-behavior:smooth;
  -webkit-overflow-scrolling:touch;
  padding:2px 2px 10px;
  scrollbar-width:thin;
  scrollbar-color:#c4b5fd transparent;
}
.wp-benefits-summary-track::-webkit-scrollbar,
.wp-benefits-card-track::-webkit-scrollbar{
  height:8px;
}
.wp-benefits-summary-track::-webkit-scrollbar-thumb,
.wp-benefits-card-track::-webkit-scrollbar-thumb{
  background:#c4b5fd;
  border-radius:999px;
}
.wp-benefits-summary-track::-webkit-scrollbar-track,
.wp-benefits-card-track::-webkit-scrollbar-track{
  background:transparent;
}
.wp-benefits-summary-slide{
  position:relative;
  overflow:hidden;
  flex:0 0 100%;
  scroll-snap-align:start;
  border-radius:24px;
  padding:22px;
  background:
    radial-gradient(circle at top right, rgba(124,58,237,.14), transparent 34%),
    linear-gradient(135deg,#ffffff,#faf7ff);
  border:1px solid #e9d5ff;
  box-shadow:0 14px 34px rgba(88,28,135,.08);
}
.wp-benefits-summary-slide.health{background:radial-gradient(circle at top right, rgba(16,185,129,.14), transparent 34%),linear-gradient(135deg,#ffffff,#f0fdf4);border-color:#bbf7d0;}
.wp-benefits-summary-slide.work{background:radial-gradient(circle at top right, rgba(37,99,235,.14), transparent 34%),linear-gradient(135deg,#ffffff,#eff6ff);border-color:#bfdbfe;}
.wp-benefits-summary-slide.accident{background:radial-gradient(circle at top right, rgba(139,92,246,.16), transparent 34%),linear-gradient(135deg,#ffffff,#f5f3ff);border-color:#ddd6fe;}
.wp-benefits-summary-slide .wp-benefits-summary-top{
  margin-bottom:18px;
}
.wp-benefits-summary-slide h3{
  margin:0 0 8px;
  font-size:26px;
  line-height:1.08;
  font-weight:950;
  letter-spacing:-.04em;
}
.wp-benefits-summary-slide p{
  margin:0;
  color:#64748b;
  line-height:1.55;
  font-size:14px;
}
.wp-benefits-summary-slide .wp-benefits-summary-grid{
  grid-template-columns:repeat(3,minmax(0,1fr));
}
.wp-benefits-slider-dots{
  display:flex;
  justify-content:center;
  gap:7px;
  margin-top:5px;
}
.wp-benefits-slider-dots span{
  width:8px;
  height:8px;
  border-radius:999px;
  background:#ddd6fe;
}
.wp-benefits-slider-dots span:first-child{
  width:24px;
  background:#7c3aed;
}
.wp-benefits-card-slider{
  position:relative;
  margin-top:4px;
}
.wp-benefits-card-track{
  padding-bottom:16px;
}
.wp-benefits-card-track .wp-benefit-modern-card{
  flex:0 0 min(420px, calc(100vw - 72px));
  scroll-snap-align:start;
}
@media(min-width:1181px){
  .wp-benefits-card-track .wp-benefit-modern-card{
    flex-basis:calc((100% - 32px) / 3);
  }
}
@media(max-width:760px){
  .wp-benefits-summary-slider{
    padding:16px;
  }
  .wp-benefits-slider-head h3{
    font-size:18px;
  }
  .wp-benefits-slider-arrows{
    display:none;
  }
  .wp-benefits-summary-slide{
    padding:18px;
    border-radius:20px;
  }
  .wp-benefits-summary-slide h3{
    font-size:23px;
  }
  .wp-benefits-summary-slide .wp-benefits-summary-grid{
    grid-template-columns:1fr;
  }
  .wp-benefits-card-track .wp-benefit-modern-card{
    flex-basis:calc(100vw - 48px);
  }
}

/* REAL CLICKABLE SLIDER FIX */
.wp-benefits-slider-arrows{
  display:flex !important;
  gap:8px !important;
  align-items:center !important;
  flex:0 0 auto !important;
}
.wp-benefits-slider-btn{
  width:36px !important;
  height:36px !important;
  border:0 !important;
  border-radius:999px !important;
  display:grid !important;
  place-items:center !important;
  background:#f3e8ff !important;
  color:#7c3aed !important;
  font-size:24px !important;
  font-weight:950 !important;
  line-height:1 !important;
  cursor:pointer !important;
  box-shadow:0 8px 20px rgba(88,28,135,.10) !important;
  transition:.18s ease !important;
}
.wp-benefits-slider-btn:hover{
  transform:translateY(-2px) !important;
  background:#7c3aed !important;
  color:#fff !important;
}
.wp-benefits-summary-track,
.wp-benefits-card-track{
  cursor:grab !important;
  user-select:none !important;
  touch-action:pan-x !important;
  overscroll-behavior-x:contain !important;
}
.wp-benefits-summary-track.is-dragging,
.wp-benefits-card-track.is-dragging{
  cursor:grabbing !important;
  scroll-behavior:auto !important;
}
.wp-benefits-slider-dots{
  display:flex !important;
  justify-content:center !important;
  gap:8px !important;
  margin-top:10px !important;
}
.wp-benefits-slider-dots button{
  width:9px !important;
  height:9px !important;
  padding:0 !important;
  border:0 !important;
  border-radius:999px !important;
  background:#ddd6fe !important;
  cursor:pointer !important;
  transition:.18s ease !important;
}
.wp-benefits-slider-dots button.active{
  width:26px !important;
  background:#7c3aed !important;
}
.wp-benefits-card-arrows{
  margin-left:auto !important;
}
@media(max-width:760px){
  .wp-benefits-slider-arrows{
    display:flex !important;
  }
  .wp-benefits-slider-btn{
    width:34px !important;
    height:34px !important;
    font-size:22px !important;
  }
}


/* BENEFITS HERO TEXT PRECISION FIX - teks kiri dibuat lebih tengah dan presisi */
.wp-benefits-hero{
  align-items:center !important;
  min-height:430px !important;
}
.wp-benefits-hero-copy{
  display:flex !important;
  flex-direction:column !important;
  justify-content:center !important;
  min-height:360px !important;
  padding:18px 8px 18px 0 !important;
}
.wp-benefits-hero-copy .wp-benefits-kicker{
  margin-bottom:4px !important;
}
.wp-benefits-hero-copy h2{
  margin-top:24px !important;
  margin-bottom:18px !important;
}
.wp-benefits-hero-copy p{
  max-width:820px !important;
}
.wp-benefits-hero-actions{
  margin-top:30px !important;
}
@media(min-width:1181px){
  .wp-benefits-hero{
    padding:34px 34px 34px 42px !important;
  }
  .wp-benefits-hero-copy{
    padding-left:0 !important;
    transform:translateY(8px) !important;
  }
}
@media(max-width:1180px){
  .wp-benefits-hero{
    min-height:auto !important;
  }
  .wp-benefits-hero-copy{
    min-height:0 !important;
    padding:8px 0 10px !important;
    transform:none !important;
  }
}
@media(max-width:760px){
  .wp-benefits-hero{
    padding:22px !important;
    align-items:start !important;
  }
  .wp-benefits-hero-copy h2{
    margin-top:20px !important;
    margin-bottom:14px !important;
  }
  .wp-benefits-hero-actions{
    margin-top:22px !important;
  }
}

</style>

<header class="wp-benefits-header">
    <div class="wp-benefits-header-inner">
        <a class="wp-benefits-back" href="{{ route('dashboard') }}">‹</a>

        <div class="wp-benefits-title">
            <h1>Perlindungan Sosial</h1>
            <p>Status BPJS & Jaminan Anda</p>
        </div>
    </div>
</header>

<main class="wp-benefits-page">
    <section class="wp-benefits-main">
        <section class="wp-benefits-hero">
            <div class="wp-benefits-hero-copy">
                <div class="wp-benefits-kicker">
                    <i data-lucide="shield-check"></i>
                    WorkerPro Protection
                </div>

                <h2>Kelola jaminan sosial dengan lebih mudah.</h2>
                <p>{{ $statusMessage }}</p>

                <div class="wp-benefits-hero-actions">
                    @if(!$claim)
                        <form method="POST" action="{{ route('benefits.claim') }}">
                            @csrf
                            <input type="hidden" name="claim_type" value="BPJS Kesehatan">
                            <button type="submit" class="wp-benefits-btn primary">
                                Ajukan Klaim Sekarang
                                <i data-lucide="arrow-right"></i>
                            </button>
                        </form>
                    @elseif($isExpired)
                        <a href="{{ route('benefits.payment') }}" class="wp-benefits-btn primary">
                            Bayar & Perbarui
                            <i data-lucide="arrow-right"></i>
                        </a>
                    @else
                        <a href="#status-kepesertaan" class="wp-benefits-btn primary">
                            Lihat Status
                            <i data-lucide="arrow-down"></i>
                        </a>
                    @endif

                    <a href="#manfaat-layanan" class="wp-benefits-btn ghost">
                        Manfaat Layanan
                        <i data-lucide="heart-handshake"></i>
                    </a>
                </div>
            </div>

            <aside class="wp-benefits-summary wp-benefits-summary-slider" aria-label="Ringkasan jaminan sosial">
                <div class="wp-benefits-slider-head">
                    <div>
                        <span class="wp-benefits-slider-kicker">Ringkasan Jaminan</span>
                        <h3>Geser untuk melihat semua perlindungan.</h3>
                    </div>
                </div>

                <div class="wp-benefits-summary-track" data-benefit-slider="summary" tabindex="0">
                    @foreach($benefits as $benefit)
                        @php
                            $benefitName = $benefit['name'] ?? '';
                            $benefitIcon = match(true) {
                                str_contains($benefitName, 'Kesehatan') => 'heart-pulse',
                                str_contains($benefitName, 'Ketenagakerjaan') => 'shield-check',
                                str_contains($benefitName, 'Kecelakaan') => 'umbrella',
                                default => 'shield',
                            };

                            $benefitSummaryClass = match(true) {
                                str_contains($benefitName, 'Kesehatan') => 'health',
                                str_contains($benefitName, 'Ketenagakerjaan') => 'work',
                                str_contains($benefitName, 'Kecelakaan') => 'accident',
                                default => 'work',
                            };
                        @endphp

                        <article class="wp-benefits-summary-slide {{ $benefitSummaryClass }}">
                            <div class="wp-benefits-summary-top">
                                <div class="wp-benefits-status-icon">
                                    <i data-lucide="{{ $benefitIcon }}"></i>
                                </div>
                                <span class="wp-benefits-status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                            </div>

                            <h3>{{ $benefitName }}</h3>
                            <p>{{ $claim ? 'Pantau status ajuan, masa berlaku, dan iuran perlindungan sosial Anda.' : 'Ajukan klaim untuk mulai mengaktifkan layanan perlindungan sosial.' }}</p>

                            <div class="wp-benefits-summary-grid">
                                <div class="wp-benefits-mini">
                                    <span>Kode Klaim</span>
                                    <b>{{ $claimCode }}</b>
                                </div>
                                <div class="wp-benefits-mini">
                                    <span>Berlaku Hingga</span>
                                    <b>{{ $expiresAt }}</b>
                                </div>
                                <div class="wp-benefits-mini">
                                    <span>Iuran/bulan</span>
                                    <b>{{ $isActive || $isExpired ? ($benefit['price'] ?? '-') : 'Belum tersedia' }}</b>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="wp-benefits-slider-dots" data-benefit-dots="summary" aria-label="Navigasi ringkasan jaminan">
                    @foreach($benefits as $benefit)
                        <button type="button" data-benefit-dot aria-label="Pilih ringkasan {{ $loop->iteration }}"></button>
                    @endforeach
                </div>
            </aside>
        </section>

        <div class="wp-benefits-alert {{ $statusClass }}">
            <i data-lucide="{{ $statusIcon }}"></i>
            <span>{{ $statusMessage }}</span>
        </div>

        <section id="status-kepesertaan" class="wp-benefits-section">
            <div class="wp-benefits-section-head">
                <div class="wp-benefits-section-title">
                    <span><i data-lucide="badge-check"></i>Status Kepesertaan</span>
                    <h2>Ringkasan perlindungan Anda</h2>
                </div>

            </div>

            <div class="wp-benefits-card-slider" aria-label="Slider status kepesertaan">
                <div class="wp-benefits-card-track" data-benefit-slider="cards" tabindex="0">
                    @foreach($benefits as $benefit)
                        @php
                            $benefitName = $benefit['name'] ?? '';

                            $benefitIcon = match(true) {
                                str_contains($benefitName, 'Kesehatan') => 'heart-pulse',
                                str_contains($benefitName, 'Ketenagakerjaan') => 'shield-check',
                                str_contains($benefitName, 'Kecelakaan') => 'umbrella',
                                default => 'shield',
                            };

                            $benefitCardClass = match(true) {
                                str_contains($benefitName, 'Kesehatan') => 'wp-card-health',
                                str_contains($benefitName, 'Ketenagakerjaan') => 'wp-card-work',
                                str_contains($benefitName, 'Kecelakaan') => 'wp-card-accident',
                                default => 'wp-card-work',
                            };

                            $benefitStatusIcon = match(true) {
                                $isActive => 'check-circle-2',
                                $isExpired => 'alert-triangle',
                                $isProcessing => 'clock-3',
                                $isRejected => 'x-circle',
                                default => 'circle',
                            };

                            $benefitStatusText = match(true) {
                                $isActive => 'Aktif',
                                $isExpired => 'Perlu Diperbarui',
                                $isProcessing => 'Diproses',
                                $isRejected => 'Ditolak',
                                default => 'Belum Aktif',
                            };
                        @endphp

                        <article class="wp-benefit-modern-card {{ $benefitCardClass }}">
                            <div class="wp-benefit-modern-card-inner">
                                <div class="wp-benefit-icon">
                                    <i data-lucide="{{ $benefitIcon }}"></i>
                                </div>

                                <h3>{{ $benefit['name'] }}</h3>

                                <div class="wp-benefit-status-row {{ $statusClass }}">
                                    <i data-lucide="{{ $benefitStatusIcon }}"></i>
                                    {{ $benefitStatusText }}
                                </div>

                                <div class="wp-benefit-info">
                                    <div>
                                        <span>{{ $isActive || $isExpired ? 'Berlaku Hingga' : 'Keterangan' }}</span>
                                        <b>
                                            @if($isActive)
                                                {{ $expiresAt }}
                                            @elseif($isExpired)
                                                Berakhir {{ $expiresAt }}
                                            @elseif($isProcessing)
                                                Menunggu admin
                                            @elseif($isRejected)
                                                Ajuan ditolak
                                            @else
                                                Belum aktif
                                            @endif
                                        </b>
                                    </div>
                                    <div>
                                        <span>Iuran/bulan</span>
                                        <b>{{ $isActive || $isExpired ? $benefit['price'] : 'Belum tersedia' }}</b>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="wp-benefits-slider-dots" data-benefit-dots="cards" aria-label="Navigasi status kepesertaan">
                    @foreach($benefits as $benefit)
                        <button type="button" data-benefit-dot aria-label="Pilih status {{ $loop->iteration }}"></button>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="wp-benefits-section wp-benefits-lower">
            <div class="wp-claim-modern">
                @if(!$claim)
                    <div class="wp-claim-icon">
                        <i data-lucide="shield-plus"></i>
                    </div>
                    <h3>Belum Ada Klaim</h3>
                    <p>Akun baru belum otomatis memiliki klaim. Ajukan klaim jika membutuhkan bantuan.</p>
                    <form method="POST" action="{{ route('benefits.claim') }}">
                        @csrf
                        <input type="hidden" name="claim_type" value="BPJS Kesehatan">
                        <button type="submit" class="wp-benefits-full-action">
                            Ajukan Klaim Sekarang
                            <i data-lucide="arrow-right"></i>
                        </button>
                    </form>
                @elseif($isProcessing)
                    <div class="wp-claim-icon processing">
                        <i data-lucide="clock-3"></i>
                    </div>
                    <h3>Klaim Sedang Diproses</h3>
                    <p>Ajuan {{ $claimType }} dengan kode {{ $claimCode }} sedang menunggu keputusan admin.</p>
                    <div class="wp-claim-note">Silakan tunggu sampai admin menerima atau menolak ajuan Anda.</div>
                @elseif($isActive)
                    <div class="wp-claim-icon active">
                        <i data-lucide="check"></i>
                    </div>
                    <h3>Klaim Disetujui</h3>
                    <p>Klaim {{ $claimType }} dengan kode {{ $claimCode }} sudah aktif.</p>
                    <div class="wp-claim-note success">Masa berlaku sampai <b>{{ $expiresAt }}</b>.</div>
                @elseif($isExpired)
                    <div class="wp-claim-icon warning">
                        <i data-lucide="alert-triangle"></i>
                    </div>
                    <h3>Masa Aktif Berakhir</h3>
                    <p>Klaim {{ $claimType }} dengan kode {{ $claimCode }} sudah melewati masa aktif 1 tahun.</p>
                    <div class="wp-claim-note">Total iuran simulasi yang harus dibayar: <b>{{ $totalPayment }}</b>. Setelah pembayaran berhasil, masa aktif otomatis diperbarui selama 1 tahun.</div>
                    <a href="{{ route('benefits.payment') }}" class="wp-benefits-full-action">
                        Bayar & Perbarui Sekarang
                        <i data-lucide="arrow-right"></i>
                    </a>
                @elseif($isRejected)
                    <div class="wp-claim-icon rejected">
                        <i data-lucide="x"></i>
                    </div>
                    <h3>Klaim Ditolak</h3>
                    <p>Ajuan {{ $claimType }} dengan kode {{ $claimCode }} ditolak oleh admin.</p>
                    <div class="wp-claim-note">Silakan hubungi admin WorkerPro untuk informasi lebih lanjut.</div>
                @endif
            </div>

            <div id="manfaat-layanan" class="wp-service-modern">
                <div class="wp-benefits-section-title">
                    <span><i data-lucide="heart-handshake"></i>Manfaat & Layanan</span>
                    <h2>Layanan yang dapat Anda akses</h2>
                </div>

                <div class="wp-service-grid">
                    <div class="wp-service-item">
                        <div class="wp-service-icon">
                            <i data-lucide="heart-pulse"></i>
                        </div>

                        <div>
                            <h3>Kesehatan</h3>
                            <p>Pemeriksaan gratis dan akses layanan kesehatan dasar.</p>
                        </div>

                        <span class="wp-service-badge {{ $statusClass }}">
                            @if($isActive)
                                Tersedia
                            @elseif($isExpired)
                                Perlu Diperbarui
                            @elseif($isProcessing)
                                Diproses
                            @elseif($isRejected)
                                Ditolak
                            @else
                                Belum Aktif
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </section>
    </section>
</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function setupBenefitSlider(name) {
        const track = document.querySelector('[data-benefit-slider="' + name + '"]');
        if (!track) return;

        const slides = Array.from(track.children);
        const prevBtn = document.querySelector('[data-benefit-prev="' + name + '"]');
        const nextBtn = document.querySelector('[data-benefit-next="' + name + '"]');
        const dotsWrap = document.querySelector('[data-benefit-dots="' + name + '"]');
        const dots = dotsWrap ? Array.from(dotsWrap.querySelectorAll('[data-benefit-dot]')) : [];

        function getGap() {
            const style = window.getComputedStyle(track);
            return parseFloat(style.columnGap || style.gap || '0') || 0;
        }

        function getStep() {
            const firstSlide = slides[0];
            if (!firstSlide) return track.clientWidth;
            return firstSlide.getBoundingClientRect().width + getGap();
        }

        function getIndex() {
            const step = getStep();
            if (!step) return 0;
            return Math.max(0, Math.min(slides.length - 1, Math.round(track.scrollLeft / step)));
        }

        function updateDots() {
            const active = getIndex();
            dots.forEach(function (dot, index) {
                dot.classList.toggle('active', index === active);
            });
        }

        function goTo(index) {
            const step = getStep();
            const target = Math.max(0, Math.min(slides.length - 1, index));
            track.scrollTo({ left: target * step, behavior: 'smooth' });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                goTo(getIndex() - 1);
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                goTo(getIndex() + 1);
            });
        }

        dots.forEach(function (dot, index) {
            dot.addEventListener('click', function () {
                goTo(index);
            });
        });

        let isDown = false;
        let startX = 0;
        let startLeft = 0;

        track.addEventListener('pointerdown', function (event) {
            isDown = true;
            startX = event.clientX;
            startLeft = track.scrollLeft;
            track.classList.add('is-dragging');
            track.setPointerCapture(event.pointerId);
        });

        track.addEventListener('pointermove', function (event) {
            if (!isDown) return;
            const walk = event.clientX - startX;
            track.scrollLeft = startLeft - walk;
        });

        ['pointerup', 'pointercancel', 'pointerleave'].forEach(function (eventName) {
            track.addEventListener(eventName, function () {
                if (!isDown) return;
                isDown = false;
                track.classList.remove('is-dragging');
                goTo(getIndex());
            });
        });

        track.addEventListener('scroll', function () {
            window.requestAnimationFrame(updateDots);
        }, { passive: true });

        window.addEventListener('resize', function () {
            goTo(getIndex());
            updateDots();
        });

        updateDots();
    }

    setupBenefitSlider('summary');
    setupBenefitSlider('cards');
});
</script>

@endsection
