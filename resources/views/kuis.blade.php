@extends('layouts.app')

@section('title', 'Kuis Pilihan Gambar')

@section('content')

<section class="page-title-section">
    <span class="pill-label">Kuis belajar</span>
    <h1>Kuis pilihan gambar</h1>
    <p>Pilih jenis kuis, jawab pertanyaan, lalu dengarkan suara benar atau salah.</p>
</section>

<section class="quiz-section">
    <div class="quiz-type-grid" id="quizTypeGrid">

        <button class="quiz-type-card type-color" onclick="startQuiz('warna')">
            <div class="type-icon color-type-icon">
                <i></i><i></i><i></i>
            </div>
            <h3>Kuis Warna</h3>
            <p>Pilih warna yang benar.</p>
        </button>

        <button class="quiz-type-card type-animal" onclick="startQuiz('hewan')">
            <div class="type-icon paw-type-icon">
                <i></i><i></i><i></i><i></i>
            </div>
            <h3>Kuis Hewan</h3>
            <p>Pilih hewan sesuai pertanyaan.</p>
        </button>

        <button class="quiz-type-card type-letter" onclick="startQuiz('huruf')">
            <div class="type-icon text-type-icon">Aa</div>
            <h3>Kuis Huruf</h3>
            <p>Pilih huruf yang benar.</p>
        </button>

        <button class="quiz-type-card type-number" onclick="startQuiz('angka')">
            <div class="type-icon text-type-icon">123</div>
            <h3>Kuis Angka</h3>
            <p>Pilih angka yang benar.</p>
        </button>

    </div>

    <div class="quiz-play-box hidden" id="quizPlayBox">
        <div class="quiz-topbar">
            <button class="small-back-btn" onclick="backToQuizMenu()">← Pilih kuis lain</button>
            <div class="score-pill">Skor: <b id="scoreText">0</b></div>
        </div>

        <h2 id="questionText">Pertanyaan</h2>

        <div class="quiz-answer-grid" id="answerGrid"></div>

        <p class="quiz-feedback" id="quizFeedback"></p>

        <button class="btn-primary next-btn hidden" id="nextQuestionBtn" onclick="nextQuestion()">Soal Berikutnya</button>
    </div>
</section>

@endsection

@section('script')
<script>
let currentQuizType = 'warna';
let currentQuestionIndex = 0;
let score = 0;
let currentAnswer = '';

const quizzes = {
    warna: [
        {
            question: 'Manakah warna biru?',
            answer: 'Biru',
            options: [
                { label: 'Merah', type: 'color', value: '#ff8463' },
                { label: 'Biru', type: 'color', value: '#52aee9' },
                { label: 'Kuning', type: 'color', value: '#ffe28a' },
                { label: 'Hijau', type: 'color', value: '#58bd73' }
            ]
        },
        {
            question: 'Manakah warna hijau?',
            answer: 'Hijau',
            options: [
                { label: 'Ungu', type: 'color', value: '#b990ff' },
                { label: 'Merah', type: 'color', value: '#ff8463' },
                { label: 'Hijau', type: 'color', value: '#58bd73' },
                { label: 'Biru', type: 'color', value: '#52aee9' }
            ]
        }
    ],
    hewan: [
        {
            question: 'Manakah gambar kucing?',
            answer: 'Kucing',
            options: [
                { label: 'Kelinci', type: 'animal', value: 'rabbit' },
                { label: 'Kucing', type: 'animal', value: 'cat' },
                { label: 'Kodok', type: 'animal', value: 'frog' },
                { label: 'Ikan', type: 'animal', value: 'fish' }
            ]
        },
        {
            question: 'Manakah gambar ikan?',
            answer: 'Ikan',
            options: [
                { label: 'Kucing', type: 'animal', value: 'cat' },
                { label: 'Ikan', type: 'animal', value: 'fish' },
                { label: 'Kelinci', type: 'animal', value: 'rabbit' },
                { label: 'Kodok', type: 'animal', value: 'frog' }
            ]
        }
    ],
    huruf: [
        {
            question: 'Huruf pertama dari kata Apel adalah?',
            answer: 'A',
            options: [
                { label: 'A', type: 'text', value: 'A' },
                { label: 'B', type: 'text', value: 'B' },
                { label: 'C', type: 'text', value: 'C' },
                { label: 'D', type: 'text', value: 'D' }
            ]
        },
        {
            question: 'Huruf pertama dari kata Kucing adalah?',
            answer: 'K',
            options: [
                { label: 'M', type: 'text', value: 'M' },
                { label: 'K', type: 'text', value: 'K' },
                { label: 'L', type: 'text', value: 'L' },
                { label: 'P', type: 'text', value: 'P' }
            ]
        }
    ],
    angka: [
        {
            question: 'Manakah angka lima?',
            answer: '5',
            options: [
                { label: '3', type: 'text', value: '3' },
                { label: '5', type: 'text', value: '5' },
                { label: '7', type: 'text', value: '7' },
                { label: '9', type: 'text', value: '9' }
            ]
        },
        {
            question: 'Manakah angka sepuluh?',
            answer: '10',
            options: [
                { label: '8', type: 'text', value: '8' },
                { label: '6', type: 'text', value: '6' },
                { label: '10', type: 'text', value: '10' },
                { label: '4', type: 'text', value: '4' }
            ]
        }
    ]
};

function startQuiz(type) {
    currentQuizType = type;
    currentQuestionIndex = 0;
    score = 0;

    document.getElementById('scoreText').textContent = score;
    document.getElementById('quizTypeGrid').classList.add('hidden');
    document.getElementById('quizPlayBox').classList.remove('hidden');

    showQuestion();
}

function backToQuizMenu() {
    document.getElementById('quizTypeGrid').classList.remove('hidden');
    document.getElementById('quizPlayBox').classList.add('hidden');
}

function showQuestion() {
    const quiz = quizzes[currentQuizType][currentQuestionIndex];
    currentAnswer = quiz.answer;

    document.getElementById('questionText').textContent = quiz.question;
    document.getElementById('quizFeedback').textContent = '';
    document.getElementById('quizFeedback').className = 'quiz-feedback';
    document.getElementById('nextQuestionBtn').classList.add('hidden');

    const answerGrid = document.getElementById('answerGrid');
    answerGrid.innerHTML = '';

    quiz.options.forEach(option => {
        const btn = document.createElement('button');
        btn.className = 'quiz-answer-card';
        btn.onclick = function () {
            checkAnswer(option.label, btn);
        };

        if (option.type === 'color') {
            btn.innerHTML = `
                <div class="big-color-box" style="background:${option.value}"></div>
                <span>${option.label}</span>
            `;
        }

        if (option.type === 'text') {
            btn.innerHTML = `
                <div class="big-text-box">${option.value}</div>
                <span>${option.label}</span>
            `;
        }

        if (option.type === 'animal') {
            btn.innerHTML = `
                <div class="animal-3d ${option.value}"></div>
                <span>${option.label}</span>
            `;
        }

        answerGrid.appendChild(btn);
    });
}

function checkAnswer(answer, button) {
    const feedback = document.getElementById('quizFeedback');
    const allButtons = document.querySelectorAll('.quiz-answer-card');

    allButtons.forEach(btn => btn.disabled = true);

    if (answer === currentAnswer) {
        score += 10;
        document.getElementById('scoreText').textContent = score;
        feedback.textContent = 'Hebat! Jawaban kamu benar!';
        feedback.classList.add('correct');
        button.classList.add('correct-card');
        playCorrectSound();
        playClapSound();
    } else {
        feedback.textContent = 'Coba lagi ya, kamu pasti bisa.';
        feedback.classList.add('wrong');
        button.classList.add('wrong-card');
        playWrongSound();

        allButtons.forEach(btn => {
            if (btn.innerText.includes(currentAnswer)) {
                btn.classList.add('correct-card');
            }
        });
    }

    document.getElementById('nextQuestionBtn').classList.remove('hidden');
}

function nextQuestion() {
    currentQuestionIndex++;

    if (currentQuestionIndex >= quizzes[currentQuizType].length) {
        currentQuestionIndex = 0;
    }

    showQuestion();
}

function playCorrectSound() {
    if (window.DBAudio) {
        window.DBAudio.correct();
        window.DBAudio.speak('Hebat, benar!');
    }
}

function playWrongSound() {
    if (window.DBAudio) {
        window.DBAudio.wrong();
        window.DBAudio.speak('Coba lagi ya');
    }
}

function playClapSound() {
    if (window.DBAudio) {
        window.DBAudio.clap();
    }
}
</script>
@endsection