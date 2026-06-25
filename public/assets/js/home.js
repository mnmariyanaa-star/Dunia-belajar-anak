document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function () {
            navMenu.classList.toggle('show');
            document.body.classList.toggle('menu-open');
        });
    }

    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 850,
            once: true,
            offset: 90
        });
    }

    if (typeof Swiper !== 'undefined') {
        new Swiper('.categorySwiper', {
            slidesPerView: 1.08,
            spaceBetween: 18,
            grabCursor: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true
            },
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 22
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 26
                }
            }
        });
    }

    if (typeof gsap !== 'undefined') {
        gsap.to('.cloud-a', {
            x: 32,
            duration: 4,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });

        gsap.to('.cloud-b', {
            x: -38,
            duration: 5,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });

        gsap.to('.main-mascot', {
            y: -16,
            duration: 1.4,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });

        gsap.to('.fish-1', {
            x: 620,
            duration: 10,
            repeat: -1,
            ease: 'none'
        });

        gsap.to('.fish-2', {
            x: -520,
            duration: 12,
            repeat: -1,
            ease: 'none'
        });

        gsap.to('.fish-3', {
            x: -680,
            duration: 14,
            repeat: -1,
            ease: 'none'
        });

        gsap.to('.bunny', {
            y: -12,
            duration: 1.2,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });

        gsap.to('.cat', {
            rotation: 3,
            duration: 1.3,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut',
            transformOrigin: 'center bottom'
        });

        gsap.to('.wind-1', {
            x: 50,
            opacity: 0.35,
            duration: 2.5,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });

        gsap.to('.wind-2', {
            x: -55,
            opacity: 0.4,
            duration: 3.1,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });

        gsap.to('.bubble', {
            y: -34,
            opacity: 0,
            duration: 2,
            stagger: 0.35,
            repeat: -1,
            ease: 'sine.inOut'
        });
    }

    const musicBtn = document.getElementById('musicBtn');
    const musicText = document.getElementById('musicText');
    let isPlaying = false;

    let bgMusic = null;

    if (typeof Howl !== 'undefined') {
        bgMusic = new Howl({
            src: ['/assets/audio/kids-music.mp3'],
            loop: true,
            volume: 0.35,
            html5: true,
            onloaderror: function () {
                if (musicText) {
                    musicText.textContent = 'Tambah MP3';
                }
            }
        });
    }

    if (musicBtn) {
        musicBtn.addEventListener('click', function () {
            if (!bgMusic) {
                alert('File musik belum ada. Taruh file MP3 di public/assets/audio/kids-music.mp3');
                return;
            }

            if (!isPlaying) {
                bgMusic.play();
                isPlaying = true;
                musicText.textContent = 'Pause';
                musicBtn.classList.add('playing');
            } else {
                bgMusic.pause();
                isPlaying = false;
                musicText.textContent = 'Musik';
                musicBtn.classList.remove('playing');
            }
        });
    }
});