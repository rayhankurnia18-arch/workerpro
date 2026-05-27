@extends('layouts.app')

@section('title', 'Tambah Lowongan')

@section('content')
<header class="header">
    <a class="back" href="{{ route('admin.jobs') }}">‹</a>

    <div>
        <h1>Tambah Lowongan</h1>
        <p>Buat lowongan pekerjaan baru</p>
    </div>
</header>

<main class="container">
    <section class="card question-card">
        <form method="POST" action="{{ route('admin.jobs.store') }}">
            @csrf

            <label>Judul Pekerjaan</label>
            <input class="input" name="title" placeholder="Contoh: Customer Service Digital" value="{{ old('title') }}" required>

            <label>Perusahaan</label>
            <input class="input" name="company" placeholder="Contoh: WorkerPro Partner" value="{{ old('company') }}" required>

            <label>Lokasi</label>
            <input class="input" name="location" placeholder="Contoh: Jakarta" value="{{ old('location') }}" required>

            <label>Gaji</label>
            <input class="input" name="salary" placeholder="Contoh: Rp3.800.000 - Rp5.000.000" value="{{ old('salary') }}" required>

            <label>Deskripsi</label>
            <textarea class="input" name="description" rows="5" placeholder="Tulis deskripsi pekerjaan">{{ old('description') }}</textarea>

            <label>Tags Skill</label>
            <input class="input" name="tags" placeholder="Contoh: Komunikasi, Teamwork, Microsoft Office" value="{{ old('tags') }}">

            <button class="full-btn blue" type="submit" style="margin-top:18px">
                Simpan Lowongan
            </button>
        </form>
    </section>
</main>
@endsection
