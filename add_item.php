<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['add'])) {
    $user_id = $_SESSION['user_id'];
    $item_name = trim($_POST['item_name']);
    $description = trim($_POST['description']);

    $stmt = $conn->prepare(
        "INSERT INTO items (user_id, item_name, description, status)
         VALUES (?, ?, ?, 'Available')"
    );
    $stmt->execute([$user_id, $item_name, $description]);

    $message = "Item added successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="container form-container">
    <h1>Add New Item</h1>

    <?php if ($message): ?>
        <p class="success auto-hide"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST" id="addItemForm" onsubmit="return validateItem()">
        <label for="itemName">Item Name:</label>
        <input
            id="itemName"
            type="text"
            name="item_name"
            placeholder="Example: Arduino Kit"
            maxlength="100"
            required
        >

        <label for="itemDescription">Description:</label>
        <textarea
            id="itemDescription"
            name="description"
            rows="5"
            maxlength="500"
            placeholder="Write item details..."
            oninput="updateCharCount()"
        ></textarea>
        <p id="characterCount" class="small-text">0 / 500 characters</p>

        <div class="button-group">
            <button type="submit" name="add">Add Item</button>
            <a href="dashboard.php" class="btn-action">Back to Dashboard</a>
        </div>
    </form>
</div>
</body>
</html>