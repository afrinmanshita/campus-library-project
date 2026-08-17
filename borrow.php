<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    die("Please login first.");
}

if (!isset($_GET['id'])) {
    die("No item selected.");
}

$item_id = (int)$_GET['id'];
$borrower_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM items WHERE id = ?");
$stmt->execute([$item_id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die("Item not found.");
}

if ($item['user_id'] == $borrower_id) {
    die("You cannot borrow your own item.");
}

if ($item['status'] != 'Available') {
    die("Sorry, this item is not available.");
}

try {
    $conn->beginTransaction();

    $stmt = $conn->prepare(
        "INSERT INTO borrowings
         (item_id, borrower_id, borrow_date, return_date, status)
         VALUES (?, ?, CURDATE(), NULL, 'Borrowed')"
    );
    $stmt->execute([$item_id, $borrower_id]);

    $stmt = $conn->prepare(
        "UPDATE items SET status = 'Borrowed'
         WHERE id = ? AND status = 'Available'"
    );
    $stmt->execute([$item_id]);

    $conn->commit();
} catch (PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    die("Unable to borrow this item. Please try again.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrow Item</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="container">
    <h1>Item Borrowed Successfully!</h1>

    <div class="success auto-hide">You have successfully borrowed this item.</div>

    <div class="item">
        <h2><?php echo htmlspecialchars($item['item_name']); ?></h2>

        <p>
            <strong>Description:</strong>
            <?php echo htmlspecialchars($item['description']); ?>
        </p>

        <p>
            <strong>Status:</strong>
            <span class="status">Borrowed</span>
        </p>

        <div class="page-actions">
            <a href="browse.php" class="action-btn">Back to Available Items</a>
            <a href="dashboard.php" class="dashboard-btn">Go to Dashboard</a>
        </div>
    </div>
</div>
</body>
</html>