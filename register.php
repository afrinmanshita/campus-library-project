<?php
include "db.php";

$message = "";
$messageType = "";

if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $message = "Email already registered!";
        $messageType = "error";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
        );
        $stmt->execute([$name, $email, $hashedPassword]);

        $message = "Registration successful! You can now login.";
        $messageType = "success";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="container form-container">
    <h1>Student Registration</h1>

    <?php if ($message): ?>
        <p class="<?php echo $messageType; ?> auto-hide">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST" id="registerForm" onsubmit="return validateRegister()">
        <label for="registerName">Name:</label>
        <input id="registerName" type="text" name="name" required>

        <label for="registerEmail">Email:</label>
        <input id="registerEmail" type="email" name="email" required>

        <label for="registerPassword">Password:</label>
        <div class="password-row">
            <input id="registerPassword" type="password" name="password" minlength="6" required oninput="checkPassword()">
            <button type="button" class="show-password" onclick="showPassword('registerPassword', this)">Show</button>
        </div>

        <p id="passwordMessage" class="small-text"></p>

        <button type="submit" name="register">Register</button>
    </form>

    <div class="form-links">
        <a href="login.php">Already have an account? Login</a>
        <a href="index.php">Home</a>
    </div>
</div>
</body>
</html>