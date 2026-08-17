<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    die("Please login first.");
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT borrowings.*, items.item_name, items.description,
            users.name AS owner_name, users.email AS owner_email
     FROM borrowings
     JOIN items ON borrowings.item_id = items.id
     JOIN users ON items.user_id = users.id
     WHERE borrowings.borrower_id = ?
     ORDER BY borrowings.id DESC"
);
$stmt->execute([$user_id]);
$borrowed_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Borrowed Items</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="container">
    <h1>My Borrowed Items</h1>

    <?php if (count($borrowed_items) === 0): ?>
        <p class="empty-state">You have not borrowed any items.</p>
    <?php else: ?>
        <?php foreach ($borrowed_items as $item): ?>
            <div class="item">
                <h2><?php echo htmlspecialchars($item['item_name']); ?></h2>

                <p>
                    <strong>Description:</strong>
                    <?php echo htmlspecialchars($item['description']); ?>
                </p>

                <h3>Borrowed From</h3>

                <p>
                    <strong>Name:</strong>
                    <?php echo htmlspecialchars($item['owner_name']); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($item['owner_email']); ?>
                </p>

                <p>
                    <strong>Borrow Date:</strong>
                    <?php echo htmlspecialchars($item['borrow_date']); ?>
                </p>

                <?php if (!empty($item['return_date'])): ?>
                    <p>
                        <strong>Return Date:</strong>
                        <?php echo htmlspecialchars($item['return_date']); ?>
                    </p>
                <?php endif; ?>

                <p>
                    <strong>Status:</strong>
                    <span class="status"><?php echo htmlspecialchars($item['status']); ?></span>
                </p>

                <div class="page-actions">
                    <?php if ($item['status'] == 'Borrowed'): ?>
                        <a
                            href="return.php?id=<?php echo (int)$item['id']; ?>"
                            class="return-btn"
                            onclick="return confirmReturn(<?php echo htmlspecialchars(json_encode($item['item_name'])); ?>)">
                            Return Item
                        </a>
                    <?php endif; ?>

                    <a href="dashboard.php" class="dashboard-btn">Dashboard</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>