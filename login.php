<?php
session_start();
include "db.php";

$message = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Incorrect password!";
        }
    } else {
        $message = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="container form-container">
    <h1>Student Login</h1>

    <?php if ($message): ?>
        <p class="error auto-hide"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST" id="loginForm" onsubmit="return validateLogin()">
        <label for="loginEmail">Email:</label>
        <input id="loginEmail" type="email" name="email" required>

        <div class="password-label-row">
            <label for="loginPassword">Password:</label>
            <span class="text-toggle" onclick="showPassword('loginPassword', this)">Show</span>
        </div>
        <input id="loginPassword" type="password" name="password" required>

        <div class="button-group">
            <button type="submit" name="login">Login</button>
            <a href="register.php" class="btn-action">Create New Account</a>
        </div>
    </form>

    <div class="form-links">
        <a href="index.php">Home</a>
    </div>
</div>
</body>
</html>