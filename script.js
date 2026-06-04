let board = Array(9).fill(null);
let gameActive = false;
let currentPlayer = null;

function createBoard() {
    const boardDiv = document.getElementById('board');
    if (!boardDiv) return;
    boardDiv.innerHTML = '';
    for (let i = 0; i < 9; i++) {
        const cell = document.createElement('div');
        cell.classList.add('cell');
        cell.setAttribute('data-index', i);
        cell.onclick = () => makeMove(i);
        boardDiv.appendChild(cell);
    }
}

function updateBoard() {
    const cells = document.querySelectorAll('.cell');
    for (let i = 0; i < 9; i++) {
        const cell = cells[i];
        if (!cell) continue;
        cell.textContent = board[i] || '';
        cell.classList.toggle('X', board[i] === 'X');
        cell.classList.toggle('O', board[i] === 'O');
    }
}

let playerSymbol = null;
let aiSymbol = null;

function showChoicePanel() {
    const panel = document.getElementById('choice-panel');
    if (panel) panel.classList.remove('hidden');
    gameActive = false;
    currentPlayer = null;
    playerSymbol = null;
    aiSymbol = null;
    document.getElementById('status').innerHTML = '🎯 Choose X or O to start';
}

function hideChoicePanel() {
    const panel = document.getElementById('choice-panel');
    if (panel) panel.classList.add('hidden');
}

function choosePlayer(symbol) {
    playerSymbol = symbol;
    aiSymbol = symbol === 'X' ? 'O' : 'X';
    board = Array(9).fill(null);
    updateBoard();
    gameActive = true;
    currentPlayer = 'X';
    hideChoicePanel();

    if (playerSymbol === 'X') {
        document.getElementById('status').innerHTML = `🎯 You are X. Your turn.`;
    } else {
        document.getElementById('status').innerHTML = `🤖 AI is X. Making the first move...`;
        setTimeout(() => {
            if (gameActive && currentPlayer === aiSymbol) aiMove();
        }, 300);
    }
}

async function makeMove(index) {
    if (!gameActive || board[index] !== null || currentPlayer !== playerSymbol) return;

    board[index] = playerSymbol;
    updateBoard();

    if (await checkGameStatus()) return;

    currentPlayer = aiSymbol;
    document.getElementById('status').innerHTML = `🤖 AI Turn (${aiSymbol})`;
    setTimeout(() => {
        if (gameActive && currentPlayer === aiSymbol) aiMove();
    }, 300);
}

async function aiMove() {
    const emptyCells = [];
    for (let i = 0; i < 9; i++) {
        if (board[i] === null) emptyCells.push(i);
    }
    if (emptyCells.length === 0) return;

    const randomIndex = emptyCells[Math.floor(Math.random() * emptyCells.length)];
    board[randomIndex] = aiSymbol;
    updateBoard();

    if (await checkGameStatus()) return;

    currentPlayer = playerSymbol;
    document.getElementById('status').innerHTML = `🎯 Your Turn (${playerSymbol})`;
}

async function checkGameStatus() {
    const winPatterns = [
        [0,1,2], [3,4,5], [6,7,8],
        [0,3,6], [1,4,7], [2,5,8],
        [0,4,8], [2,4,6]
    ];

    for (let pattern of winPatterns) {
        const [a,b,c] = pattern;
        if (board[a] && board[a] === board[b] && board[a] === board[c]) {
            gameActive = false;
            const winningSymbol = board[a];
            const message = `🎉 ${winningSymbol} Wins! 🎉`;
            document.getElementById('status').innerHTML = message;
            highlightWinningCells(pattern);
            if (playerSymbol) {
                const result = winningSymbol === playerSymbol ? 'WIN' : 'LOSS';
                await saveGameResult(result);
            }
            return true;
        }
    }

    if (board.every(cell => cell !== null)) {
        gameActive = false;
        document.getElementById('status').innerHTML = '🤝 DRAW! 🤝';
        await saveGameResult('DRAW');
        return true;
    }
    return false;
}

function highlightWinningCells(combo) {
    const cells = document.querySelectorAll('.cell');
    combo.forEach(index => {
        if (cells[index]) {
            cells[index].style.background = 'rgba(78, 205, 196, 0.4)';
            cells[index].style.boxShadow = '0 0 10px #4ecdc4';
        }
    });
}

async function saveGameResult(result) {
    try {
        const response = await fetch('save_score.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `user_id=${userId}&result=${result}`
        });
        const data = await response.json();
        if (data.success) {
            document.getElementById('wins').innerText = data.stats.wins;
            document.getElementById('losses').innerText = data.stats.losses;
            document.getElementById('draws').innerText = data.stats.draws;
            document.getElementById('total').innerText = data.stats.total_games;
            loadLeaderboard();
        }
    } catch(e) { console.error(e); }
}

function resetGame() {
    board = Array(9).fill(null);
    gameActive = false;
    currentPlayer = null;
    const cells = document.querySelectorAll('.cell');
    cells.forEach(cell => {
        cell.style.background = '';
        cell.style.boxShadow = '';
    });
    updateBoard();
    showChoicePanel();
}

async function loadLeaderboard() {
    try {
        const response = await fetch('leaderboard.php');
        const data = await response.json();
        const leaderDiv = document.getElementById('leaderboard');
        if (leaderDiv) {
            if (data.leaderboard && data.leaderboard.length > 0) {
                leaderDiv.innerHTML = data.leaderboard.map((p, i) => 
                    `<div class="leader-item"><span>#${i+1} ${p.username}</span><span>🏆 ${p.wins} wins</span></div>`
                ).join('');
            } else {
                leaderDiv.innerHTML = '<div class="loading">No players yet</div>';
            }
        }
    } catch(e) { console.error(e); }
}

window.resetGame = resetGame;
window.choosePlayer = choosePlayer;
document.addEventListener('DOMContentLoaded', function() {
    createBoard();
    resetGame();
    loadLeaderboard();
});