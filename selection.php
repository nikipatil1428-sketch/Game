<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $player_mark = $_POST['player_mark'];
    $_SESSION['player_mark'] = $player_mark;
    $_SESSION['ai_mark'] = ($player_mark == 'X') ? 'O' : 'X';
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Choose Your Mark | Game</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 500px;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }

        .player-name {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 20px;
        }

        .choice-buttons {
            display: flex;
            gap: 30px;
            justify-content: center;
            margin: 30px 0;
        }

        .choice-btn {
            width: 130px;
            height: 130px;
            border-radius: 65px;
            border: none;
            font-size: 3.5rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            background: #f0f0f0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .choice-btn.X {
            color: #4ecdc4;
        }

        .choice-btn.O {
            color: #ff6b6b;
        }

        .choice-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .choice-btn.X:hover {
            background: #4ecdc4;
            color: white;
        }

        .choice-btn.O:hover {
            background: #ff6b6b;
            color: white;
        }

        .info {
            color: #888;
            font-size: 0.9rem;
            margin-top: 20px;
        }

        .info span {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="player-name">👤 <?php echo $username; ?></div>
            <h1>🎮 Choose Your Mark</h1>
            <div class="subtitle">What will you play with?</div>

            <form method="POST" id="markForm">
                <div class="choice-buttons">
                    <button type="submit" name="player_mark" value="X" class="choice-btn X">❌ X</button>
                    <button type="submit" name="player_mark" value="O" class="choice-btn O">⭕ O</button>
                </div>
            </form>

            <div class="info">
                💡 <span>Tip:</span> If you choose <span style="color:#4ecdc4">X</span>, AI will play with <span style="color:#ff6b6b">O</span><br>
                If you choose <span style="color:#ff6b6b">O</span>, AI will play with <span style="color:#4ecdc4">X</span>
            </div>
        </div>
    </div>

    <script>
        // Prevent multiple form submissions
        document.querySelectorAll('.choice-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                // Show loading effect
                this.innerHTML = '⏳';
                this.style.opacity = '0.7';
            });
        });
    </script>
</body>
</html>