<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Library Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="container">
    <h1>Campus Library Dashboard</h1>

    <h2 class="welcome-user">
        Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!
    </h2>

    <div class="dashboard-card">
        <h3>Choose an option:</h3>

        <a href="add_item.php">Add an Item</a>
        <a href="browse.php">Browse Available Items</a>
        <a href="my_items.php">My Listed Items</a>
        <a href="borrowed_items.php">My Borrowed Items</a>
        <a href="logout.php" class="logout-btn"
           onclick="return confirmLogout()">Logout</a>
    </div>
</div>
</body>
</html>