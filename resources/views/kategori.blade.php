@extends('layouts.app')

@section('title', 'Kategori Belajar')

@section('content')

<section class="page-title-section">
    <span class="pill-label">Kategori belajar</span>
    <h1>Pilih dunia belajar hari ini</h1>
    <p>Setiap materi dibuat sederhana, penuh warna, dan cocok untuk anak-anak.</p>
</section>

<section class="category-page-section">
    <div class="category-grid">

        <a href="{{ route('materi.huruf') }}" class="category-card category-peach" data-aos="fade-up">
            <div class="category-icon icon-text">Aa</div>
            <h3>Belajar Huruf</h3>
            <p>Mengenal huruf A sampai Z dengan contoh sederhana.</p>
            <span>Mulai belajar</span>
        </a>

        <a href="{{ route('materi.angka') }}" class="category-card category-blue" data-aos="fade-up">
            <div class="category-icon icon-text">123</div>
            <h3>Belajar Angka</h3>
            <p>Mengenal angka 1 sampai 100 secara bertahap.</p>
            <span>Mulai belajar</span>
        </a>

        <a href="{{ route('materi.warna') }}" class="category-card category-yellow" data-aos="fade-up">
            <div class="category-icon icon-color">
                <i></i><i></i><i></i>
            </div>
            <h3>Belajar Warna</h3>
            <p>Mengenal warna cerah dengan visual menarik.</p>
            <span>Mulai belajar</span>
        </a>

        <a href="{{ route('materi.hewan') }}" class="category-card category-mint" data-aos="fade-up">
            <div class="category-icon icon-paw">
                <i></i><i></i><i></i><i></i>
            </div>
            <h3>Belajar Hewan</h3>
            <p>Mengenal nama-nama hewan lucu.</p>
            <span>Mulai belajar</span>
        </a>

        <a href="{{ route('materi.matematika') }}" class="category-card category-purple" data-aos="fade-up">
            <div class="category-icon icon-text">+</div>
            <h3>Matematika</h3>
            <p>Belajar tambah dan kurang sederhana.</p>
            <span>Mulai belajar</span>
        </a>

        <a href="{{ route('materi.english') }}" class="category-card category-pink" data-aos="fade-up">
            <div class="category-icon icon-text">EN</div>
            <h3>Bahasa Inggris</h3>
            <p>Belajar kata dasar bahasa Inggris.</p>
            <span>Mulai belajar</span>
        </a>

    </div>
</section>

@endsection