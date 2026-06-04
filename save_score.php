<?php
require_once 'config.php';

$user_id = $_POST['user_id'];
$result = $_POST['result'];

if ($result == 'WIN') {
    $conn->query("UPDATE users SET wins = wins + 1, total_games = total_games + 1 WHERE id = $user_id");
} elseif ($result == 'LOSS') {
    $conn->query("UPDATE users SET losses = losses + 1, total_games = total_games + 1 WHERE id = $user_id");
} else {
    $conn->query("UPDATE users SET draws = draws + 1, total_games = total_games + 1 WHERE id = $user_id");
}

$conn->query("INSERT INTO game_history (user_id, result) VALUES ($user_id, '$result')");

$stats = $conn->query("SELECT wins, losses, draws, total_games FROM users WHERE id = $user_id")->fetch_assoc();

echo json_encode(['success' => true, 'stats' => $stats]);
?>