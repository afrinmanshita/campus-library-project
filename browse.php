<?php
session_start();
include "db.php";

$stmt = $conn->prepare(
    "SELECT items.*, users.name AS owner_name
     FROM items
     JOIN users ON items.user_id = users.id
     WHERE items.status = 'Available'"
);
$stmt->execute();
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$owners = [];
foreach ($items as $item) {
    $owners[$item['owner_name']] = true;
}
ksort($owners);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Available Items</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<div class="container">
    <h1>Browse Available Items</h1>

    <div class="browse-controls">
        <label for="itemSearch">Search items:</label>
        <input id="itemSearch" type="search" placeholder="Search by item, description or owner..." oninput="filterItems()">

        <label for="ownerFilter">Filter by owner:</label>
        <select id="ownerFilter" onchange="filterItems()">
            <option value="">All owners</option>
            <?php foreach ($owners as $owner => $_): ?>
                <option value="<?php echo htmlspecialchars($owner); ?>">
                    <?php echo htmlspecialchars($owner); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <p id="resultCount" class="small-text">
            <?php echo count($items); ?> items shown
        </p>
    </div>

    <?php if (count($items) === 0): ?>
        <p class="empty-state">No available items found.</p>
    <?php else: ?>
        <?php foreach ($items as $item): ?>
            <div class="item browse-item"
                 data-owner="<?php echo htmlspecialchars($item['owner_name']); ?>">
                <h2><?php echo htmlspecialchars($item['item_name']); ?></h2>

                <p>
                    <strong>Description:</strong>
                    <?php echo htmlspecialchars($item['description']); ?>
                </p>

                <p>
                    <strong>Owner:</strong>
                    <span class="owner-name"><?php echo htmlspecialchars($item['owner_name']); ?></span>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="status"><?php echo htmlspecialchars($item['status']); ?></span>
                </p>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['user_id'] != $item['user_id']): ?>
                        <a
                            href="borrow.php?id=<?php echo (int)$item['id']; ?>"
                            class="action-btn"
                            onclick="return confirmBorrow(<?php echo htmlspecialchars(json_encode($item['item_name'])); ?>)">
                            Borrow This Item
                        </a>
                    <?php else: ?>
                        <p class="small-text">This is your own item.</p>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="action-btn">Login to Borrow</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="page-actions">
        <a href="dashboard.php" class="dashboard-btn">Back to Dashboard</a>
    </div>
</div>
</body>
</html>