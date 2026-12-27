const winningCombinations = [
    [0, 1, 2],
    [3, 4, 5],
    [6, 7, 8],
    [0, 3, 6],
    [1, 4, 7],
    [2, 5, 8],
    [0, 4, 8],
    [2, 4, 6]
]

const restartButton = document.getElementById('restartButton');
const newgButton = document.getElementById('newButton');
const scoreX_el = document.getElementById('ScoreX');
const scoreO_el = document.getElementById('ScoreO');
const labelX = document.getElementById('LabelX');
const labelO = document.getElementById('LabelO');
const avatarX = document.getElementById('AvatarX');
const avatarO = document.getElementById('AvatarO');
const themeChange = document.getElementById('ThemeToggle');

let circleTurn = false;
let scores = loadScore();


const cellElements = document.querySelectorAll('[data-cell]');
const winElement = document.getElementById('winmessage');
function startGame() {
    circleTurn = false;
    cellElements.forEach(cell => {
        cell.classList.remove('X', 'O');
        cell.innerHTML = '';
        cell.removeEventListener('click', _click);
        cell.addEventListener('click', _click, { once: true });
    })
    winElement.classList.remove('show');
    updateStatus();
}

function _click(Event) {
    const cell = Event.currentTarget;
    if (cell.classList.contains('X') || cell.classList.contains('O')) return;

    const CurrentClass = circleTurn ? 'O' : 'X';
    playerMark(cell, CurrentClass);

    if (isWin(CurrentClass)) {
        endGame(false);
    } else if (IsDraw()) {
        endGame(true);
    } else {
        circleTurn = !circleTurn;
        updateStatus();
    }
}

function playerMark(cell, CurrentClass) {
    cell.classList.add(CurrentClass);
    const mark = document.createElement('span');
    mark.className = 'mark';
    mark.textContent = CurrentClass === 'O' ? avatarO.value : avatarX.value;
    cell.appendChild(mark);
}

const statusText = document.getElementById('statusText');
function updateStatus() {
    const CurrentAvatar = circleTurn ? avatarO.value : avatarX.value;
    statusText.textContent = `Turn: ${CurrentAvatar}`;
}

function isWin(_class) {
    return winningCombinations.some(c => c.every(idx => cellElements[idx].classList.contains(_class)));
}

function IsDraw() {
    return [...cellElements].every(cell => cell.classList.contains('X') || cell.classList.contains('O'));
}

const winMsgElement = document.querySelector('[data-winning-message-text]');
function endGame(Draw) {
    if (Draw) {
        winMsgElement.textContent = 'nichya';
    } else {
        const wAva = circleTurn ? avatarO.value : avatarX.value;
        winMsgElement.textContent = `${wAva} win!`;
        if (circleTurn) {
            scores.O++;
        } else {
            scores.X++;
        }
        saveScores();
        showScore();
        playWinSound();
    }
    winElement.classList.add('show');
}

function loadScore() {
    const Saved = localStorage.getItem('tictak')
    return Saved ? JSON.parse(Saved) : { X: 0, O: 0 };
}

function saveScores() {
    localStorage.setItem('tictak', JSON.stringify(scores));
}

function showScore() {
    scoreX_el.textContent = scores.X;
    scoreO_el.textContent = scores.O;
}

function UpdateAvatars() {
    labelX.textContent = avatarX.value;
    labelO.textContent = avatarO.value;
    cellElements.forEach(cell => {
        const Mark = cell.querySelector('.mark');
        if (!Mark) return;
        if (cell.classList.contains('X')) Mark.textContent = avatarX.value;
        if (cell.classList.contains('O')) Mark.textContent = avatarO.value;
    })
    updateStatus();
}

function ToggleTheme() {
    const IsDark = document.body.classList.toggle('dark');
    themeChange.textContent = IsDark ? 'light theme' : 'dark theme';
}

function playWinSound() {
    const audio = window.AudioContext || window.webkitAudioContext;
    if (!audio) return;
    const ctx = new audio();
    const notes = [523.25, 659.25, 783.99];

    notes.forEach((freq, i) => {
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = 'sine';
        osc.frequency.value = freq;
        gain.gain.value = 0.15;
        osc.connect(gain);
        gain.connect(ctx.destination);
        const stt = ctx.currentTime + i * 0.12;
        osc.start(stt);
        osc.stop(stt + 0.18);
    })
}

restartButton.addEventListener('click', startGame);
newgButton.addEventListener('click', startGame);
themeChange.addEventListener('click', ToggleTheme);
avatarX.addEventListener('change', UpdateAvatars);
avatarO.addEventListener('change', UpdateAvatars);


showScore();
startGame();