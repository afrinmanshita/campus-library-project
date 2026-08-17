<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Borrowing ID is missing.");
}

$borrow_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT * FROM borrowings
     WHERE id = ? AND borrower_id = ? AND status = 'Borrowed'"
);
$stmt->execute([$borrow_id, $user_id]);
$borrowing = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$borrowing) {
    die("Borrowing record not found.");
}

$item_id = $borrowing['item_id'];
$return_date = date("Y-m-d");

try {
    $conn->beginTransaction();

    $stmt = $conn->prepare(
        "UPDATE borrowings
         SET return_date = ?, status = 'Returned'
         WHERE id = ? AND borrower_id = ? AND status = 'Borrowed'"
    );
    $stmt->execute([$return_date, $borrow_id, $user_id]);

    $stmt = $conn->prepare(
        "UPDATE items SET status = 'Available' WHERE id = ?"
    );
    $stmt->execute([$item_id]);

    $conn->commit();
} catch (PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    die("Unable to return this item. Please try again.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Item</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="container">
    <h1>Item Returned Successfully!</h1>

    <div class="success auto-hide">
        The item is now available for other students.
    </div>

    <div class="page-actions">
        <a href="borrowed_items.php" class="action-btn">My Borrowed Items</a>
        <a href="browse.php" class="action-btn">Browse Items</a>
        <a href="dashboard.php" class="dashboard-btn">Dashboard</a>
    </div>
</div>
</body>
</html>