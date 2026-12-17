<?php
session_start();

require_once "config/database.php";

// Login required
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Get current user's reports
$sql = "SELECT
            items.*,
            categories.category_name
        FROM items
        INNER JOIN categories
            ON items.category_id = categories.category_id
        WHERE items.user_id = :user_id
        ORDER BY items.created_at DESC";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":user_id" => $_SESSION["user_id"]
]);

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";
?>
<section class="browse-section">
    <div class="container">

        <h2>My Reports</h2>

        <?php if (count($items) > 0): ?>

            <div class="items-container">

                <?php foreach ($items as $item): ?>

                    <div class="item-card">

                        <?php if (!empty($item["image"])): ?>
                            <img
                                src="assets/uploads/<?php echo htmlspecialchars($item["image"]); ?>"
                                alt="<?php echo htmlspecialchars($item["title"]); ?>"
                                class="item-image">
                        <?php endif; ?>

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
                            Location:
                            <?php echo htmlspecialchars($item["location"]); ?>
                        </p>

                        <p>
                            Date:
                            <?php echo htmlspecialchars($item["item_date"]); ?>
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

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p>You haven't submitted any reports yet.</p>

            <a href="report.php" class="btn-primary">
                Report an Item
            </a>

        <?php endif; ?>

    </div>
</section>

<?php include "includes/footer.php"; ?>