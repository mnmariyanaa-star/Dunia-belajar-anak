@extends('layouts.app')

@section('title', 'Dunia Belajar Anak')

@section('content')

<section class="hero-video-section">
    <video class="hero-bg-video" autoplay muted loop playsinline>
        <source src="{{ asset('assets/videos/bg-learning.mp4') }}" type="video/mp4">
    </video>

    <div class="hero-overlay"></div>

    <div class="soft-orb orb-one"></div>
    <div class="soft-orb orb-two"></div>
    <div class="soft-orb orb-three"></div>

    <div class="hero-inner">
        <div class="hero-copy" data-aos="fade-right">
            <span class="pill-label">Website edukasi anak</span>

            <h1>Belajar jadi lebih seru, lucu, dan menyenangkan.</h1>

            <p>
                Dunia Belajar Anak berisi materi huruf, angka, warna, hewan,
                matematika dasar, bahasa Inggris, kuis gambar, dan game edukasi
                yang mudah dipahami anak.
            </p>

            <div class="hero-actions">
                <a href="{{ route('kategori') }}" class="btn-primary">Mulai Belajar</a>
                <a href="{{ route('kuis') }}" class="btn-secondary">Coba Kuis</a>
            </div>
        </div>

        <div class="hero-glass-card" data-aos="zoom-in">
            <div class="floating-card-title">Ayo pilih aktivitas</div>

            <div class="mini-menu-grid">
                <a href="{{ route('kategori') }}">
                    <span>Aa</span>
                    <b>Materi</b>
                </a>

                <a href="{{ route('kuis') }}">
                    <span>?</span>
                    <b>Kuis</b>
                </a>

                <a href="{{ route('game.kodok') }}">
                    <span>+</span>
                    <b>Game</b>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="category-section" id="kategori">
    <div class="section-heading" data-aos="fade-up">
        <span class="pill-label green">Kategori belajar</span>
        <h2>Pilih materi hari ini</h2>
        <p>Kartu bisa diklik. Di HP bisa digeser ke samping.</p>
    </div>

    <div class="swiper categorySwiper" data-aos="fade-up">
        <div class="swiper-wrapper">

            <div class="swiper-slide">
                <a href="{{ route('materi.huruf') }}" class="category-card category-peach">
                    <div class="category-icon icon-text">Aa</div>
                    <h3>Belajar Huruf</h3>
                    <p>Mengenal huruf A sampai Z dengan contoh sederhana.</p>
                    <span>Mulai belajar</span>
                </a>
            </div>

            <div class="swiper-slide">
                <a href="{{ route('materi.angka') }}" class="category-card category-blue">
                    <div class="category-icon icon-text">123</div>
                    <h3>Belajar Angka</h3>
                    <p>Mengenal angka 1 sampai 100 secara bertahap.</p>
                    <span>Mulai belajar</span>
                </a>
            </div>

            <div class="swiper-slide">
                <a href="{{ route('materi.warna') }}" class="category-card category-yellow">
                    <div class="category-icon icon-color">
                        <i></i><i></i><i></i>
                    </div>
                    <h3>Belajar Warna</h3>
                    <p>Mengenal warna cerah dengan tampilan visual.</p>
                    <span>Mulai belajar</span>
                </a>
            </div>

            <div class="swiper-slide">
                <a href="{{ route('materi.hewan') }}" class="category-card category-mint">
                    <div class="category-icon icon-paw">
                        <i></i><i></i><i></i><i></i>
                    </div>
                    <h3>Belajar Hewan</h3>
                    <p>Mengenal nama hewan melalui gambar dan suara.</p>
                    <span>Mulai belajar</span>
                </a>
            </div>

            <div class="swiper-slide">
                <a href="{{ route('materi.matematika') }}" class="category-card category-purple">
                    <div class="category-icon icon-text">+</div>
                    <h3>Matematika</h3>
                    <p>Belajar tambah dan kurang dengan cara menyenangkan.</p>
                    <span>Mulai belajar</span>
                </a>
            </div>

            <div class="swiper-slide">
                <a href="{{ route('materi.english') }}" class="category-card category-pink">
                    <div class="category-icon icon-text">EN</div>
                    <h3>Bahasa Inggris</h3>
                    <p>Mengenal kata bahasa Inggris dasar untuk anak.</p>
                    <span>Mulai belajar</span>
                </a>
            </div>

        </div>

        <div class="swiper-pagination"></div>
    </div>
</section>

<section class="feature-section">
    <div class="section-heading" data-aos="fade-up">
        <span class="pill-label">Aktivitas interaktif</span>
        <h2>Belajar bukan cuma membaca</h2>
        <p>Anak bisa mencoba kuis, mencocokkan gambar, dan game berhitung.</p>
    </div>

    <div class="feature-grid">
        <a href="{{ route('kuis') }}" class="activity-card" data-aos="fade-up">
            <div class="activity-visual visual-quiz">?</div>
            <h3>Kuis Pilihan Gambar</h3>
            <p>Pilih jenis kuis, jawab pertanyaan, lalu dengar suara benar atau salah.</p>
        </a>

        <a href="{{ route('game.kodok') }}" class="activity-card" data-aos="fade-up" data-aos-delay="100">
            <div class="activity-visual visual-math">+</div>
            <h3>Game Hitung Hewan</h3>
            <p>Belajar penjumlahan dan pengurangan dengan ilustrasi hewan.</p>
        </a>

        <a href="{{ route('kategori') }}" class="activity-card" data-aos="fade-up" data-aos-delay="200">
            <div class="activity-visual visual-match">↔</div>
            <h3>Cocokkan Gambar</h3>
            <p>Cocokkan kata dengan gambar supaya belajar lebih aktif.</p>
        </a>
    </div>
</section>

@endsection