@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<header class="header">
    <a class="back" href="{{ route('profile.show') }}">‹</a>
    <div>
        <h1>Edit Profil</h1>
        <p>Perbarui data pribadi Anda</p>
    </div>
</header>

<main class="container">
    <section class="card question-card">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf

            <div class="photo-edit-box">
                <div class="photo-preview" id="photoPreviewBox">
                    @if(auth()->user()->photo)
                        <img 
                            id="photoPreviewImg"
                            src="{{ asset('storage/' . auth()->user()->photo) }}" 
                            alt="Foto Profil"
                        >
                        <span id="photoPreviewIcon" style="display:none">♙</span>
                    @else
                        <img 
                            id="photoPreviewImg"
                            src="" 
                            alt="Preview Foto Profil"
                            style="display:none"
                        >
                        <span id="photoPreviewIcon">♙</span>
                    @endif
                </div>

                <div style="width:100%">
                    <label class="photo-label" for="photo">
                        Foto Profil
                    </label>

                    <input 
                        type="file" 
                        name="photo" 
                        id="photo" 
                        class="photo-input" 
                        accept="image/png,image/jpeg,image/jpg,image/webp"
                    >

                    <p class="photo-help">
                        Format: JPG, PNG, atau WEBP. Maksimal 2MB.
                    </p>

                    <p 
                        id="photoError" 
                        style="display:none;margin:8px 0 0;color:#dc2626;font-size:13px"
                    ></p>
                </div>
            </div>

            <label>Nama Lengkap</label>
            <input 
                class="input" 
                name="name" 
                value="{{ old('name', auth()->user()->name) }}"
                required
            >

            <label>Nomor HP</label>
            <input 
                class="input" 
                name="phone" 
                value="{{ old('phone', auth()->user()->phone) }}"
                placeholder="Contoh: 088989263703"
            >

            <label>Kota</label>
            <input 
                class="input" 
                name="city" 
                value="{{ old('city', auth()->user()->city) }}"
                placeholder="Contoh: Jakarta, Indonesia"
            >

            <label>Bio</label>
            <textarea 
                class="input" 
                name="bio" 
                rows="5"
                placeholder="Tulis bio singkat Anda"
            >{{ old('bio', auth()->user()->bio) }}</textarea>

            <button class="full-btn blue" type="submit" style="margin-top:16px">
                Simpan Profil
            </button>
        </form>
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const photoInput = document.getElementById('photo');
        const previewImg = document.getElementById('photoPreviewImg');
        const previewIcon = document.getElementById('photoPreviewIcon');
        const photoError = document.getElementById('photoError');

        let previewUrl = null;

        if (!photoInput || !previewImg) {
            return;
        }

        photoInput.addEventListener('change', function () {
            const file = this.files && this.files[0];

            photoError.style.display = 'none';
            photoError.textContent = '';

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
                photoError.textContent = 'Format foto harus JPG, PNG, atau WEBP.';
                photoError.style.display = 'block';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                this.value = '';
                photoError.textContent = 'Ukuran foto maksimal 2MB.';
                photoError.style.display = 'block';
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
        });
    });
</script>
@endsection