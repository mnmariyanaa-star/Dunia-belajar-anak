<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dunia Belajar Anak')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- FONT --}}
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    {{-- AOS ANIMATION --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

    {{-- SWIPER --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

    {{-- CUSTOM CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

<header class="main-header">
    <div class="nav-container">
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Dunia Belajar Anak">
        </a>

        <button class="hamburger" id="hamburgerBtn" type="button" aria-label="Buka Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="main-nav" id="mainNav">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('kategori') }}">Belajar</a>
            <a href="{{ route('game.kodok') }}">Game</a>
            <a href="{{ route('kuis') }}">Kuis</a>

            <button class="sound-toggle" id="soundToggle" type="button">
                <span>♪</span>
                <b id="soundText">Musik</b>
            </button>
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer class="main-footer">
    <h3>Dunia Belajar Anak</h3>
    <p>Belajar sambil bermain dengan tampilan ceria, interaktif, dan ramah anak.</p>
</footer>

{{-- AUDIO MUSIK BACKGROUND --}}
<audio id="bgMusic" preload="auto" loop>
    <source src="{{ asset('assets/audio/kids-music.mp3') }}" type="audio/mpeg">
</audio>

{{-- LIBRARY JS --}}
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

{{-- CUSTOM JS --}}
<script src="{{ asset('assets/js/main.js') }}"></script>

@yield('script')

</body>
</html>