<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    die("Please login first.");
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT items.*, users.name AS borrower_name,
            users.email AS borrower_email
     FROM items
     LEFT JOIN borrowings
        ON items.id = borrowings.item_id
        AND borrowings.status = 'Borrowed'
     LEFT JOIN users
        ON borrowings.borrower_id = users.id
     WHERE items.user_id = ?
     ORDER BY items.id DESC"
);
$stmt->execute([$user_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Listed Items</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="container">
    <h1>My Listed Items</h1>

    <?php if (count($items) === 0): ?>
        <p class="empty-state">You have not listed any items.</p>
    <?php else: ?>
        <?php foreach ($items as $item): ?>
            <div class="item">
                <h2><?php echo htmlspecialchars($item['item_name']); ?></h2>

                <p>
                    <strong>Description:</strong>
                    <?php echo htmlspecialchars($item['description']); ?>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="status"><?php echo htmlspecialchars($item['status']); ?></span>
                </p>

                <?php if ($item['status'] == 'Borrowed'): ?>
                    <h3>Borrower Information</h3>

                    <p>
                        <strong>Name:</strong>
                        <?php echo htmlspecialchars($item['borrower_name']); ?>
                    </p>

                    <p>
                        <strong>Email:</strong>
                        <?php echo htmlspecialchars($item['borrower_email']); ?>
                    </p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="page-actions">
        <a href="add_item.php" class="action-btn">Add Another Item</a>
        <a href="dashboard.php" class="dashboard-btn">Dashboard</a>
    </div>
</div>
</body>
</html>