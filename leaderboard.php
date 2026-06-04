<?php
require_once 'config.php';

$result = $conn->query("SELECT username, wins FROM users ORDER BY wins DESC LIMIT 10");

$leaderboard = [];
while ($row = $result->fetch_assoc()) {
    $leaderboard[] = $row;
}

echo json_encode(['leaderboard' => $leaderboard]);
?>