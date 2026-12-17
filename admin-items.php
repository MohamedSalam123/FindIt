<?php
session_start();

require_once "config/database.php";

// Admin access only
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    die("Access denied. Admins only.");
}

// Get all reported items
$sql = "SELECT
            items.*,
            categories.category_name,
            users.full_name
        FROM items
        INNER JOIN categories
            ON items.category_id = categories.category_id
        INNER JOIN users
            ON items.user_id = users.user_id
        ORDER BY items.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";
?>

<section class="browse-section">
    <div class="container">

        <h2>Manage Reported Items</h2>

        <?php if (count($items) > 0): ?>

            <div class="items-container">

                <?php foreach ($items as $item): ?>

                    <div class="item-card">

                        <h4>
                            <?php echo htmlspecialchars($item["title"]); ?>
                        </h4>

                        <p>
                            Type:
                            <?php echo htmlspecialchars($item["item_type"]); ?>
                        </p>

                        <p>
                            Category:
                            <?php echo htmlspecialchars($item["category_name"]); ?>
                        </p>

                        <p>
                            Reported By:
                            <?php echo htmlspecialchars($item["full_name"]); ?>
                        </p>

                        <p>
                            Location:
                            <?php echo htmlspecialchars($item["location"]); ?>
                        </p>

                        <p>
                            Status:
                            <?php echo htmlspecialchars($item["status"]); ?>
                        </p>

                        <a
                            href="item-details.php?id=<?php echo $item['item_id']; ?>"
                            class="btn-primary">
                            View Details
                        </a>

                        <a
                            href="edit-item.php?id=<?php echo $item['item_id']; ?>"
                            style="display: inline-block; background: #8f1728; color: white; padding: 10px 15px; text-decoration: none; margin: 5px;">
                            Edit Item
                        </a>
                        <form action="delete-item.php" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this item?');">

                            <input
                                type="hidden"
                                name="item_id"
                                value="<?php echo $item['item_id']; ?>">

                            <button type="submit" class="submit-btn">
                                Delete Item
                            </button>

                        </form>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p>No reported items found.</p>

        <?php endif; ?>

    </div>
</section>

<?php include "includes/footer.php"; ?>