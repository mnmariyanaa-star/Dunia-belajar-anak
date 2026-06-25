@extends('layouts.app')

@section('title', 'Game Hitung Hewan')

@section('content')

<section class="game-hero-video">
    <video class="game-bg-video" autoplay muted loop playsinline>
        <source src="{{ asset('assets/videos/bg-learning.mp4') }}" type="video/mp4">
    </video>

    <div class="game-video-overlay"></div>

    <div class="game-content">
        <span class="pill-label green">Game edukasi</span>
        <h1>Game hitung hewan</h1>
        <p>Hitung hewan yang muncul, lalu pilih jawaban yang benar.</p>
    </div>
</section>

<section class="counting-game-section">
    <div class="counting-game-box">
        <div class="game-top-info">
            <span id="modeText">Penjumlahan</span>
            <b>Skor: <strong id="gameScore">0</strong></b>
        </div>

        <h2 id="gameQuestion">Soal akan muncul</h2>

        <div class="animal-stage" id="animalStage"></div>

        <div class="game-answer-grid" id="gameAnswerGrid"></div>

        <p id="gameFeedback" class="game-feedback"></p>

        <button class="btn-primary" onclick="newGameQuestion()">Soal Baru</button>
    </div>
</section>

@endsection

@section('script')
<script>
let correctGameAnswer = 0;
let gameScore = 0;

const animalTypes = ['rabbit', 'cat', 'fish'];

function randomNumber(min, max) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
}

function randomAnimal() {
    return animalTypes[Math.floor(Math.random() * animalTypes.length)];
}

function renderGameAnimals(total, animalType) {
    const stage = document.getElementById('animalStage');
    stage.innerHTML = '';

    for (let i = 0; i < total; i++) {
        const animal = document.createElement('div');
        animal.className = `animal-3d ${animalType} animal-bounce`;
        animal.style.animationDelay = `${i * 0.08}s`;
        stage.appendChild(animal);
    }
}

function makeGameAnswers(correct) {
    const grid = document.getElementById('gameAnswerGrid');
    grid.innerHTML = '';

    let answers = [
        correct,
        correct + 1,
        Math.max(0, correct - 1),
        correct + 2
    ];

    answers = [...new Set(answers)].sort(() => Math.random() - 0.5);

    answers.forEach(number => {
        const btn = document.createElement('button');
        btn.className = 'game-answer-btn';
        btn.textContent = number;
        btn.onclick = function () {
            checkGameAnswer(number, btn);
        };
        grid.appendChild(btn);
    });
}

function checkGameAnswer(answer, button) {
    const feedback = document.getElementById('gameFeedback');
    const buttons = document.querySelectorAll('.game-answer-btn');

    buttons.forEach(btn => btn.disabled = true);

    if (answer === correctGameAnswer) {
        gameScore += 10;
        document.getElementById('gameScore').textContent = gameScore;
        feedback.textContent = 'Hebat! Jawaban kamu benar!';
        feedback.className = 'game-feedback correct';
        button.classList.add('correct-card');
        if (window.DBAudio) {
            window.DBAudio.correct();
            window.DBAudio.clap();
            window.DBAudio.speak('Hebat, benar!');
        }
    } else {
        feedback.textContent = 'Belum benar, coba hitung lagi ya.';
        feedback.className = 'game-feedback wrong';
        button.classList.add('wrong-card');
        if (window.DBAudio) {
            window.DBAudio.wrong();
            window.DBAudio.speak('Coba lagi ya');
        }
    }

    setTimeout(newGameQuestion, 1800);
}

function newGameQuestion() {
    const mode = Math.random() > 0.45 ? 'plus' : 'minus';
    const animalType = randomAnimal();

    let first = randomNumber(1, 5);
    let second = randomNumber(1, 4);

    const question = document.getElementById('gameQuestion');
    const modeText = document.getElementById('modeText');
    const feedback = document.getElementById('gameFeedback');

    feedback.textContent = '';

    if (mode === 'plus') {
        correctGameAnswer = first + second;
        modeText.textContent = 'Penjumlahan';
        question.textContent = `Ada ${first} hewan, lalu datang ${second} hewan lagi. Berapa jumlahnya?`;
        renderGameAnimals(correctGameAnswer, animalType);
    } else {
        if (second > first) {
            const temp = first;
            first = second;
            second = temp;
        }

        correctGameAnswer = first - second;
        modeText.textContent = 'Pengurangan';
        question.textContent = `Ada ${first} hewan, lalu ${second} hewan pergi. Berapa sisanya?`;
        renderGameAnimals(correctGameAnswer, animalType);
    }

    makeGameAnswers(correctGameAnswer);
}

newGameQuestion();
</script>
@endsection