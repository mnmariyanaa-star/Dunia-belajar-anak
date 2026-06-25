document.addEventListener('DOMContentLoaded', function () {
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const mainNav = document.getElementById('mainNav');
    const soundToggle = document.getElementById('soundToggle');
    const soundText = document.getElementById('soundText');
    const bgMusic = document.getElementById('bgMusic');

    let musicPlaying = false;
    let soundEnabled = true;

    if (hamburgerBtn && mainNav) {
        hamburgerBtn.addEventListener('click', function () {
            mainNav.classList.toggle('show');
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
            slidesPerView: 1.05,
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
                    spaceBetween: 28
                }
            }
        });
    }

    if (typeof gsap !== 'undefined') {
        gsap.to('.orb-one', {
            y: -24,
            duration: 3,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });

        gsap.to('.orb-two', {
            y: 28,
            duration: 3.6,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });

        gsap.to('.orb-three', {
            x: 26,
            duration: 3.2,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });

        gsap.to('.hero-glass-card', {
            y: -10,
            duration: 2,
            repeat: -1,
            yoyo: true,
            ease: 'sine.inOut'
        });
    }

    if (bgMusic) {
        bgMusic.volume = 0.35;
    }

    if (soundToggle) {
        soundToggle.addEventListener('click', async function () {
            if (!bgMusic) {
                alert('Audio belum ditemukan. Pastikan tag audio sudah ada di app.blade.php');
                return;
            }

            try {
                if (!musicPlaying) {
                    await bgMusic.play();
                    musicPlaying = true;
                    soundEnabled = true;
                    soundText.textContent = 'Pause';
                    soundToggle.classList.remove('off');
                } else {
                    bgMusic.pause();
                    musicPlaying = false;
                    soundText.textContent = 'Musik';
                    soundToggle.classList.add('off');
                }
            } catch (error) {
                alert('Lagu belum bisa diputar. Pastikan file ada di public/assets/audio/kids-music.mp3 dan formatnya MP3.');
                console.log(error);
            }
        });
    }

    function getAudioContext() {
        const AudioContext = window.AudioContext || window.webkitAudioContext;
        if (!AudioContext) return null;

        if (!window.__dbAudioContext) {
            window.__dbAudioContext = new AudioContext();
        }

        if (window.__dbAudioContext.state === 'suspended') {
            window.__dbAudioContext.resume();
        }

        return window.__dbAudioContext;
    }

    function tone(frequency, duration, type, volume) {
        if (!soundEnabled) return;

        const ctx = getAudioContext();
        if (!ctx) return;

        const oscillator = ctx.createOscillator();
        const gain = ctx.createGain();

        oscillator.type = type || 'sine';
        oscillator.frequency.value = frequency;

        gain.gain.setValueAtTime(volume || 0.08, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + duration);

        oscillator.connect(gain);
        gain.connect(ctx.destination);

        oscillator.start();
        oscillator.stop(ctx.currentTime + duration);
    }

    function noiseClap(delay) {
        if (!soundEnabled) return;

        const ctx = getAudioContext();
        if (!ctx) return;

        const bufferSize = ctx.sampleRate * 0.12;
        const buffer = ctx.createBuffer(1, bufferSize, ctx.sampleRate);
        const output = buffer.getChannelData(0);

        for (let i = 0; i < bufferSize; i++) {
            output[i] = Math.random() * 2 - 1;
        }

        const source = ctx.createBufferSource();
        const gain = ctx.createGain();
        const filter = ctx.createBiquadFilter();

        filter.type = 'highpass';
        filter.frequency.value = 900;

        gain.gain.setValueAtTime(0.14, ctx.currentTime + delay);
        gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + delay + 0.12);

        source.buffer = buffer;
        source.connect(filter);
        filter.connect(gain);
        gain.connect(ctx.destination);

        source.start(ctx.currentTime + delay);
        source.stop(ctx.currentTime + delay + 0.12);
    }

    window.DBAudio = {
        correct: function () {
            tone(660, 0.12, 'sine', 0.09);
            setTimeout(function () {
                tone(880, 0.14, 'sine', 0.09);
            }, 120);
        },

        wrong: function () {
            tone(220, 0.18, 'sawtooth', 0.07);
            setTimeout(function () {
                tone(170, 0.20, 'sawtooth', 0.06);
            }, 130);
        },

        clap: function () {
            noiseClap(0);
            noiseClap(0.13);
            noiseClap(0.26);
            noiseClap(0.39);
        },

        speak: function (text) {
            if (!soundEnabled) return;
            if (!('speechSynthesis' in window)) return;

            window.speechSynthesis.cancel();

            const utter = new SpeechSynthesisUtterance(text);
            utter.lang = 'id-ID';
            utter.rate = 0.95;
            utter.pitch = 1.15;
            utter.volume = 0.85;

            window.speechSynthesis.speak(utter);
        }
    };
});