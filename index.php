<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Game | Tic Tac Toe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="game-container">
        <div class="game-card">
            <div class="header">
                <div class="player-info">
                    <div class="avatar">👤</div>
                    <div>
                        <span class="label">PLAYER</span>
                        <span class="name"><?php echo $username; ?></span>
                    </div>
                </div>
                <a href="logout.php" class="logout">🚪 LOGOUT</a>
            </div>

            <h2>⚔️ TIC TAC TOE ⚔️</h2>

            <div class="stats">
                <div class="stat">
                    <div class="stat-icon">🏆</div>
                    <div class="stat-label">WINS</div>
                    <div class="stat-value" id="wins"><?php echo $_SESSION['stats']['wins']; ?></div>
                </div>
                <div class="stat">
                    <div class="stat-icon">💀</div>
                    <div class="stat-label">LOSSES</div>
                    <div class="stat-value" id="losses"><?php echo $_SESSION['stats']['losses']; ?></div>
                </div>
                <div class="stat">
                    <div class="stat-icon">🤝</div>
                    <div class="stat-label">DRAWS</div>
                    <div class="stat-value" id="draws"><?php echo $_SESSION['stats']['draws']; ?></div>
                </div>
                <div class="stat">
                    <div class="stat-icon">📊</div>
                    <div class="stat-label">TOTAL</div>
                    <div class="stat-value" id="total"><?php echo $_SESSION['stats']['total_games']; ?></div>
                </div>
            </div>

            <div id="choice-panel" class="choice-panel">
                <button class="choice-btn x" onclick="choosePlayer('X')">Play as X</button>
                <button class="choice-btn o" onclick="choosePlayer('O')">Play as O</button>
            </div>

            <div class="board" id="board"></div>

            <div class="status" id="status">🎯 Choose X or O to start</div>

            <button class="reset-btn" onclick="resetGame()">🔄 NEW GAME</button>

            <div class="leaderboard">
                <h3>🏆 LEADERBOARD</h3>
                <div id="leaderboard"></div>
            </div>
        </div>
    </div>

    <script>
        const userId = <?php echo $user_id; ?>;
    </script>
    <script src="script.js"></script>
</body>
</html>