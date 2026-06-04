<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $check = $conn->query("SELECT * FROM users WHERE username = '$username' OR email = '$email'");
    
    if ($check->num_rows > 0) {
        $error = "Username or email already exists!";
    } else {
        $conn->query("INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')");
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | Game</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>📝 REGISTER</h1>
            <form method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password (min 6 chars)" required>
                <input type="password" name="confirm" placeholder="Confirm Password" required>
                <button type="submit">CREATE ACCOUNT</button>
                <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
            </form>
            <p>Already have account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</body>
</html>