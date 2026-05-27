@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
@php
    $user = auth()->user();
    $displayName = $user->name ?? 'Sobat WorkerPro';
    $photoUrl = $user->photo ? asset('storage/' . $user->photo) : null;
@endphp

<style>
/* WORKERPRO EDIT PROFILE MODERN - INLINE FIX */
html,body{margin:0 !important;overflow-x:hidden !important;}
body{background:#f6f7fb !important;}
.wp-edit-page,.wp-edit-page *{box-sizing:border-box;}
.wp-edit-page{min-height:100vh;padding-bottom:96px;background:radial-gradient(circle at 12% 0%,rgba(124,58,237,.13),transparent 30%),radial-gradient(circle at 86% 8%,rgba(37,99,235,.12),transparent 30%),linear-gradient(180deg,#f5f3ff 0%,#f8fafc 330px,#f6f7fb 100%);font-family:Inter,Arial,sans-serif;color:#0f172a;}
.wp-edit-header{position:sticky;top:0;z-index:80;background:rgba(255,255,255,.88);backdrop-filter:blur(16px);border-bottom:1px solid rgba(226,232,240,.9);}
.wp-edit-header-inner{width:min(1440px,calc(100vw - 48px));height:82px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:18px;}
.wp-edit-title-wrap{display:flex;align-items:center;gap:14px;min-width:0;}
.wp-edit-back{width:44px;height:44px;border-radius:16px;display:grid;place-items:center;background:#fff;border:1px solid #e6e9f2;color:#4c1d95;box-shadow:0 10px 28px rgba(15,23,42,.06);font-size:28px;line-height:1;text-decoration:none;transition:.18s ease;}
.wp-edit-back:hover{transform:translateY(-2px);border-color:#ddd6fe;background:#faf5ff;}
.wp-edit-header h1{margin:0;color:#111827;font-size:24px;font-weight:950;letter-spacing:-.04em;line-height:1.1;}
.wp-edit-header p{margin:4px 0 0;color:#64748b;font-size:13px;font-weight:650;}
.wp-edit-save-top{min-height:44px;padding:0 16px;border-radius:999px;border:0;background:linear-gradient(135deg,#2563eb,#9333ea);color:#fff;display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:900;box-shadow:0 14px 35px rgba(124,58,237,.22);cursor:pointer;text-decoration:none;}
.wp-edit-shell{width:min(1440px,calc(100vw - 48px));margin:0 auto;padding:34px 0 42px;}
.wp-edit-hero{position:relative;overflow:hidden;border-radius:34px;padding:28px;margin-bottom:18px;background:linear-gradient(135deg,#2563eb,#5b21b6 50%,#a21caf);color:#fff;box-shadow:0 26px 70px rgba(76,29,149,.22);}
.wp-edit-hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.08) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.08) 1px,transparent 1px);background-size:52px 52px;opacity:.42;pointer-events:none;}
.wp-edit-hero::after{content:"";position:absolute;right:-90px;bottom:-110px;width:260px;height:260px;border-radius:999px;background:rgba(255,255,255,.16);pointer-events:none;}
.wp-edit-hero-content{position:relative;z-index:2;display:flex;align-items:center;justify-content:space-between;gap:24px;}
.wp-edit-hero-left{display:flex;align-items:center;gap:18px;min-width:0;}
.wp-edit-hero-left-no-photo{gap:0 !important;align-items:flex-start !important;}
.wp-edit-avatar{width:86px;height:86px;border-radius:28px;display:grid;place-items:center;overflow:hidden;background:rgba(255,255,255,.16);border:3px solid rgba(255,255,255,.34);box-shadow:0 18px 44px rgba(15,23,42,.20);flex:0 0 86px;color:#fff;}
.wp-edit-avatar img{width:100%;height:100%;object-fit:cover;display:block;}
.wp-edit-avatar svg,.wp-edit-avatar [data-lucide]{width:36px !important;height:36px !important;stroke:#fff !important;}
.wp-edit-hero h2{margin:0;color:#fff;font-size:32px;line-height:1.05;font-weight:950;letter-spacing:-.05em;}
.wp-edit-hero p{margin:8px 0 0;max-width:720px;color:rgba(255,255,255,.82);font-size:15px;line-height:1.6;}
.wp-edit-hero-badge{display:inline-flex;align-items:center;gap:8px;min-height:40px;padding:0 14px;border-radius:999px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.22);color:#fff;font-size:13px;font-weight:900;white-space:nowrap;}
.wp-edit-hero-badge svg,.wp-edit-hero-badge [data-lucide]{width:17px !important;height:17px !important;stroke:#fff !important;}
.wp-edit-grid{display:grid;grid-template-columns:minmax(320px,.42fr) minmax(0,.58fr);gap:18px;align-items:start;}
.wp-edit-panel{border-radius:30px;background:rgba(255,255,255,.92);border:1px solid #e6e9f2;box-shadow:0 16px 45px rgba(15,23,42,.07);overflow:hidden;}
.wp-edit-side{padding:24px;position:sticky;top:104px;}
.wp-edit-side-card{position:relative;overflow:hidden;border-radius:26px;padding:24px;background:linear-gradient(135deg,#faf5ff,#eff6ff);border:1px solid #e9d5ff;}
.wp-edit-side-card::after{content:"";position:absolute;right:-46px;bottom:-46px;width:140px;height:140px;border-radius:999px;background:rgba(124,58,237,.12);}
.wp-edit-side-avatar{width:116px;height:116px;border-radius:34px;display:grid;place-items:center;overflow:hidden;background:#ede9fe;color:#7c3aed;border:5px solid #fff;box-shadow:0 18px 42px rgba(124,58,237,.18);position:relative;z-index:2;margin-bottom:18px;}
.wp-edit-side-avatar img{width:100%;height:100%;object-fit:cover;display:block;}
.wp-edit-side-avatar svg,.wp-edit-side-avatar [data-lucide]{width:42px !important;height:42px !important;stroke:#7c3aed !important;}
.wp-edit-side-card h3{position:relative;z-index:2;margin:0 0 8px;color:#111827;font-size:24px;font-weight:950;letter-spacing:-.04em;}
.wp-edit-side-card p{position:relative;z-index:2;margin:0;color:#64748b;line-height:1.6;font-size:14px;}
.wp-edit-tip-list{display:grid;gap:12px;margin-top:18px;}
.wp-edit-tip{display:flex;gap:12px;align-items:flex-start;padding:15px;border-radius:18px;background:#fff;border:1px solid #e6e9f2;}
.wp-edit-tip span{width:38px;height:38px;border-radius:14px;display:grid;place-items:center;flex:0 0 38px;background:#f3e8ff;color:#7c3aed;}
.wp-edit-tip svg,.wp-edit-tip [data-lucide]{width:19px !important;height:19px !important;stroke:#7c3aed !important;}
.wp-edit-tip b{display:block;margin-bottom:3px;color:#111827;font-size:14px;}
.wp-edit-tip small{display:block;color:#64748b;line-height:1.45;font-size:12px;}
.wp-edit-form-panel{padding:26px;}
.wp-edit-section-title{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;margin-bottom:20px;padding-bottom:18px;border-bottom:1px solid #edf0f6;}
.wp-edit-section-title span{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:999px;background:#f3e8ff;color:#7c3aed;font-size:12px;font-weight:950;text-transform:uppercase;letter-spacing:.06em;}
.wp-edit-section-title h2{margin:10px 0 0;color:#111827;font-size:28px;font-weight:950;letter-spacing:-.04em;line-height:1.1;}
.wp-edit-section-title p{margin:8px 0 0;color:#64748b;line-height:1.55;font-size:14px;}
.wp-edit-upload{display:flex;align-items:center;gap:18px;padding:18px;border-radius:24px;background:#f8fafc;border:1px dashed #c4b5fd;margin-bottom:20px;}
.wp-edit-upload-preview{width:96px;height:96px;border-radius:28px;display:grid;place-items:center;overflow:hidden;background:linear-gradient(135deg,#ede9fe,#dbeafe);color:#7c3aed;flex:0 0 96px;border:4px solid #fff;box-shadow:0 14px 34px rgba(124,58,237,.16);}
.wp-edit-upload-preview img{width:100%;height:100%;object-fit:cover;display:block;}
.wp-edit-upload-preview svg,.wp-edit-upload-preview [data-lucide]{width:36px !important;height:36px !important;stroke:#7c3aed !important;}
.wp-edit-upload label{display:block;margin:0 0 10px;color:#111827;font-size:17px;font-weight:950;letter-spacing:-.02em;}
.wp-edit-upload p{margin:10px 0 0;color:#64748b;font-size:13px;line-height:1.5;}
.wp-edit-file{width:100%;min-height:48px;border:1px solid #d7dde6;border-radius:16px;padding:10px;background:#fff;color:#334155;}
.wp-edit-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.wp-edit-field{display:grid;gap:8px;}
.wp-edit-field.full{grid-column:1/-1;}
.wp-edit-field label{color:#111827;font-size:14px;font-weight:900;}
.wp-edit-input-wrap{position:relative;}
.wp-edit-input-wrap svg,.wp-edit-input-wrap [data-lucide]{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:19px !important;height:19px !important;stroke:#8b5cf6 !important;pointer-events:none;}
.wp-edit-input,.wp-edit-textarea{width:100%;border:1px solid #d7dde6;border-radius:16px;background:#fff;color:#0f172a;font-size:15px;transition:.18s ease;}
.wp-edit-input{height:54px;padding:0 14px 0 46px;}
.wp-edit-textarea{min-height:150px;resize:vertical;padding:16px 16px 16px 46px;line-height:1.6;}
.wp-edit-textarea-icon{position:absolute !important;left:14px !important;top:20px !important;transform:none !important;}
.wp-edit-input:focus,.wp-edit-textarea:focus,.wp-edit-file:focus{outline:none;border-color:#8b5cf6;box-shadow:0 0 0 4px rgba(124,58,237,.12);}
.wp-edit-error{display:block;margin-top:2px;color:#dc2626;font-size:12px;font-weight:700;}
.wp-edit-actions{display:flex;align-items:center;justify-content:flex-end;gap:12px;margin-top:22px;padding-top:20px;border-top:1px solid #edf0f6;}
.wp-edit-btn{min-height:54px;padding:0 20px;border-radius:17px;display:inline-flex;align-items:center;justify-content:center;gap:9px;font-size:15px;font-weight:950;text-decoration:none;border:0;cursor:pointer;transition:.2s ease;}
.wp-edit-btn-secondary{background:#fff;color:#64748b;border:1px solid #e2e8f0;}
.wp-edit-btn-primary{background:linear-gradient(135deg,#2563eb,#9333ea);color:#fff;box-shadow:0 16px 38px rgba(124,58,237,.22);min-width:210px;}
.wp-edit-btn svg,.wp-edit-btn [data-lucide]{width:20px !important;height:20px !important;stroke:currentColor !important;}
@media(hover:hover){.wp-edit-btn:hover,.wp-edit-back:hover{transform:translateY(-2px)}.wp-edit-btn-primary:hover{box-shadow:0 20px 46px rgba(124,58,237,.28)}}
@media(max-width:1080px){.wp-edit-grid{grid-template-columns:1fr}.wp-edit-side{position:relative;top:auto}.wp-edit-side-card{display:flex;align-items:center;gap:18px}.wp-edit-side-avatar{margin:0;flex:0 0 106px}}
@media(max-width:720px){.wp-edit-page{padding-bottom:88px}.wp-edit-header-inner,.wp-edit-shell{width:min(100%,calc(100vw - 24px))}.wp-edit-header-inner{height:76px}.wp-edit-header h1{font-size:21px}.wp-edit-save-top{display:none}.wp-edit-hero{padding:22px;border-radius:26px;margin-bottom:14px}.wp-edit-hero-content{align-items:flex-start;flex-direction:column}.wp-edit-hero-left{align-items:flex-start}.wp-edit-avatar{width:72px;height:72px;border-radius:22px;flex-basis:72px}.wp-edit-hero h2{font-size:26px}.wp-edit-hero p{font-size:13px}.wp-edit-shell{padding:20px 0 34px}.wp-edit-panel{border-radius:24px}.wp-edit-side,.wp-edit-form-panel{padding:18px}.wp-edit-side-card{display:block;border-radius:22px;padding:20px}.wp-edit-side-avatar{width:92px;height:92px;border-radius:28px;margin-bottom:14px}.wp-edit-section-title{display:block}.wp-edit-section-title h2{font-size:24px}.wp-edit-upload{align-items:flex-start;flex-direction:column;border-radius:20px}.wp-edit-upload-preview{width:88px;height:88px;border-radius:26px}.wp-edit-form-grid{grid-template-columns:1fr;gap:14px}.wp-edit-actions{display:grid;grid-template-columns:1fr}.wp-edit-btn{width:100%;}.wp-edit-btn-secondary{order:2}.wp-edit-btn-primary{order:1;min-width:0}.wp-edit-textarea{min-height:130px}}
</style>

<main class="wp-edit-page">
    <header class="wp-edit-header">
        <div class="wp-edit-header-inner">
            <div class="wp-edit-title-wrap">
                <a class="wp-edit-back" href="{{ route('profile.show') }}" aria-label="Kembali">‹</a>
                <div>
                    <h1>Edit Profil</h1>
                    <p>Perbarui data pribadi dan foto profil Anda</p>
                </div>
            </div>

            <button class="wp-edit-save-top" type="submit" form="profileEditForm">
                <i data-lucide="save"></i>
                Simpan Profil
            </button>
        </div>
    </header>

    <section class="wp-edit-shell">
        <section class="wp-edit-hero">
            <div class="wp-edit-hero-content">
                <div class="wp-edit-hero-left wp-edit-hero-left-no-photo">
                    <div>
                        <h2>Lengkapi identitas profesionalmu</h2>
                        <p>Data profil yang lengkap membantu WorkerPro memberi rekomendasi pelatihan, pekerjaan, dan perlindungan sosial yang lebih relevan.</p>
                    </div>
                </div>

                <div class="wp-edit-hero-badge">
                    <i data-lucide="shield-check"></i>
                    Data aman
                </div>
            </div>
        </section>

        <section class="wp-edit-grid">
            <aside class="wp-edit-panel wp-edit-side">
                <div class="wp-edit-side-card">
                    <div class="wp-edit-side-avatar" id="sidePreviewBox">
                        @if($photoUrl)
                            <img id="sidePreviewImg" src="{{ $photoUrl }}" alt="Foto Profil">
                            <i id="sidePreviewIcon" data-lucide="user-round" style="display:none"></i>
                        @else
                            <img id="sidePreviewImg" src="" alt="Preview Foto Profil" style="display:none">
                            <i id="sidePreviewIcon" data-lucide="user-round"></i>
                        @endif
                    </div>
                    <h3>{{ $displayName }}</h3>
                    <p>{{ $user->bio ?: 'Tambahkan bio singkat agar profil Anda terlihat lebih profesional.' }}</p>
                </div>

                <div class="wp-edit-tip-list">
                    <div class="wp-edit-tip">
                        <span><i data-lucide="image-up"></i></span>
                        <div>
                            <b>Foto yang jelas</b>
                            <small>Gunakan foto wajah yang terang dan rapi untuk meningkatkan kepercayaan.</small>
                        </div>
                    </div>
                    <div class="wp-edit-tip">
                        <span><i data-lucide="map-pin"></i></span>
                        <div>
                            <b>Lokasi terbaru</b>
                            <small>Kota membantu pencocokan lowongan yang sesuai area Anda.</small>
                        </div>
                    </div>
                    <div class="wp-edit-tip">
                        <span><i data-lucide="pen-line"></i></span>
                        <div>
                            <b>Bio singkat</b>
                            <small>Tulis ringkasan kemampuan, minat, atau tujuan karier Anda.</small>
                        </div>
                    </div>
                </div>
            </aside>

            <section class="wp-edit-panel wp-edit-form-panel">
                <div class="wp-edit-section-title">
                    <div>
                        <span><i data-lucide="user-cog"></i> Form Profil</span>
                        <h2>Perbarui data Anda</h2>
                        <p>Pastikan data yang Anda masukkan benar agar proses rekomendasi dan administrasi berjalan lancar.</p>
                    </div>
                </div>

                <form id="profileEditForm" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="wp-edit-upload">
                        <div class="wp-edit-upload-preview" id="photoPreviewBox">
                            @if($photoUrl)
                                <img id="photoPreviewImg" src="{{ $photoUrl }}" alt="Foto Profil">
                                <i id="photoPreviewIcon" data-lucide="user-round" style="display:none"></i>
                            @else
                                <img id="photoPreviewImg" src="" alt="Preview Foto Profil" style="display:none">
                                <i id="photoPreviewIcon" data-lucide="user-round"></i>
                            @endif
                        </div>

                        <div style="width:100%">
                            <label for="photo">Foto Profil</label>
                            <input type="file" name="photo" id="photo" class="wp-edit-file" accept="image/png,image/jpeg,image/jpg,image/webp">
                            <p>Format: JPG, PNG, atau WEBP. Maksimal 2MB. Foto akan otomatis dipotong bulat dan berada tepat di tengah.</p>
                            <p id="photoError" style="display:none;margin:8px 0 0;color:#dc2626;font-size:13px;font-weight:800"></p>
                            @error('photo')<small class="wp-edit-error">{{ $message }}</small>@enderror
                        </div>
                    </div>

                    <div class="wp-edit-form-grid">
                        <div class="wp-edit-field">
                            <label for="name">Nama Lengkap</label>
                            <div class="wp-edit-input-wrap">
                                <i data-lucide="user"></i>
                                <input id="name" class="wp-edit-input" name="name" value="{{ old('name', $user->name) }}" placeholder="Nama lengkap" required>
                            </div>
                            @error('name')<small class="wp-edit-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="wp-edit-field">
                            <label for="phone">Nomor HP</label>
                            <div class="wp-edit-input-wrap">
                                <i data-lucide="phone"></i>
                                <input id="phone" class="wp-edit-input" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 088989263703">
                            </div>
                            @error('phone')<small class="wp-edit-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="wp-edit-field full">
                            <label for="city">Kota</label>
                            <div class="wp-edit-input-wrap">
                                <i data-lucide="map-pin"></i>
                                <input id="city" class="wp-edit-input" name="city" value="{{ old('city', $user->city) }}" placeholder="Contoh: Jakarta, Indonesia">
                            </div>
                            @error('city')<small class="wp-edit-error">{{ $message }}</small>@enderror
                        </div>

                        <div class="wp-edit-field full">
                            <label for="bio">Bio</label>
                            <div class="wp-edit-input-wrap">
                                <i class="wp-edit-textarea-icon" data-lucide="align-left"></i>
                                <textarea id="bio" class="wp-edit-textarea" name="bio" rows="5" placeholder="Tulis bio singkat Anda">{{ old('bio', $user->bio) }}</textarea>
                            </div>
                            @error('bio')<small class="wp-edit-error">{{ $message }}</small>@enderror
                        </div>
                    </div>

                    <div class="wp-edit-actions">
                        <a href="{{ route('profile.show') }}" class="wp-edit-btn wp-edit-btn-secondary">
                            Batal
                        </a>
                        <button class="wp-edit-btn wp-edit-btn-primary" type="submit">
                            <i data-lucide="save"></i>
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </section>
        </section>
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const photoInput = document.getElementById('photo');
        const previewImg = document.getElementById('photoPreviewImg');
        const previewIcon = document.getElementById('photoPreviewIcon');
        const sidePreviewImg = document.getElementById('sidePreviewImg');
        const sidePreviewIcon = document.getElementById('sidePreviewIcon');
        const photoError = document.getElementById('photoError');

        let previewUrl = null;

        if (!photoInput || !previewImg) {
            return;
        }

        photoInput.addEventListener('change', function () {
            const file = this.files && this.files[0];

            if (photoError) {
                photoError.style.display = 'none';
                photoError.textContent = '';
            }

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/jpg',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                this.value = '';
                if (photoError) {
                    photoError.textContent = 'Format foto harus JPG, PNG, atau WEBP.';
                    photoError.style.display = 'block';
                }
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                this.value = '';
                if (photoError) {
                    photoError.textContent = 'Ukuran foto maksimal 2MB.';
                    photoError.style.display = 'block';
                }
                return;
            }

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(file);

            previewImg.src = previewUrl;
            previewImg.style.display = 'block';

            if (previewIcon) {
                previewIcon.style.display = 'none';
            }

            if (sidePreviewImg) {
                sidePreviewImg.src = previewUrl;
                sidePreviewImg.style.display = 'block';
            }

            if (sidePreviewIcon) {
                sidePreviewIcon.style.display = 'none';
            }
        });
    });
</script>
@endsection
