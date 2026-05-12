@extends('layouts.app')

@section('title', 'Formulir Lamaran')

@section('content')
<header class="header">
    <a class="back" href="{{ route('jobs.index', ['search' => 1]) }}">‹</a>
    <div>
        <h1>Formulir Lamaran</h1>
        <p>Lengkapi data sebelum melamar pekerjaan</p>
    </div>
</header>

<main class="container">
    <section class="card job-apply-summary">
        <h2 style="margin:0 0 6px">{{ $job['title'] }}</h2>
        <p style="margin:0 0 8px;color:#475569">
            {{ $job['company'] }} • {{ $job['location'] }}
        </p>
        <p style="margin:0">
            <b>{{ $job['salary'] }}</b>
        </p>
    </section>

    <section class="card question-card">
        <h3 style="margin-top:0">Data Diri Pelamar</h3>

        <form method="POST" action="{{ route('jobs.apply') }}" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="job_title" value="{{ $job['title'] }}">
            <input type="hidden" name="company" value="{{ $job['company'] }}">
            <input type="hidden" name="location" value="{{ $job['location'] }}">
            <input type="hidden" name="salary" value="{{ $job['salary'] }}">

            <label>Nama Lengkap</label>
            <input
                class="input"
                type="text"
                name="full_name"
                value="{{ old('full_name', auth()->user()->name) }}"
                placeholder="Masukkan nama lengkap"
                required
                style="margin-bottom:12px"
            >

            <label>Nomor Telepon</label>
            <input
                class="input"
                type="text"
                name="phone"
                value="{{ old('phone', auth()->user()->phone) }}"
                placeholder="Contoh: 088989263703"
                required
                style="margin-bottom:12px"
            >

            <label>Alamat</label>
            <textarea
                class="input"
                name="address"
                rows="4"
                placeholder="Masukkan alamat lengkap"
                required
                style="resize:vertical;margin-bottom:12px"
            >{{ old('address', auth()->user()->city) }}</textarea>

            <label>Upload CV</label>
            <input
                class="input"
                type="file"
                name="cv_file"
                accept=".pdf,.doc,.docx"
                required
                style="margin-bottom:8px"
            >
            <p style="margin:0 0 12px;color:#64748b;font-size:13px">
                Format CV: PDF, DOC, atau DOCX. Maksimal 5MB.
            </p>

            <label>Upload Sertifikat Pelatihan</label>
            <input
                class="input"
                type="file"
                name="certificate_file"
                accept=".pdf,.jpg,.jpeg,.png,.webp"
                style="margin-bottom:8px"
            >
            <p style="margin:0 0 16px;color:#64748b;font-size:13px">
                Opsional. Format: PDF atau gambar. Maksimal 5MB.
            </p>

            <button class="full-btn blue" type="submit">
                Kirim Lamaran
            </button>
        </form>
    </section>
</main>
@endsection