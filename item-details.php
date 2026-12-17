<?php
session_start();

require_once "config/database.php";

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    die("Invalid item ID.");
}

$item_id = (int) $_GET["id"];

$sql = "SELECT
            items.*,
            categories.category_name,
            users.full_name,
            users.email
        FROM items
        INNER JOIN categories
            ON items.category_id = categories.category_id
        INNER JOIN users
            ON items.user_id = users.user_id
        WHERE items.item_id = :item_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":item_id" => $item_id
]);

$item = $stmt->fetch(PDO::FETCH_ASSOC);

include "includes/header.php";
?>

<section class="browse-section">
    <div class="container">

        <?php if ($item): ?>

            <div class="item-card">

                <h2>
                    <?php echo htmlspecialchars($item["title"]); ?>
                </h2>

                <?php if (!empty($item["image"])): ?>
                    <img
                        src="assets/uploads/<?php echo htmlspecialchars($item["image"]); ?>"
                        alt="<?php echo htmlspecialchars($item["title"]); ?>"
                        class="item-image">
                <?php endif; ?>

                <p>
                    Description:
                    <?php echo htmlspecialchars($item["description"]); ?>
                </p>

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
                    Reported By:
                    <?php echo htmlspecialchars($item["full_name"]); ?>
                </p>
                <?php if (isset($_SESSION["user_id"])): ?>

                    <a href="claim.php?id=<?php echo $item['item_id']; ?>"
                        class="btn-primary">
                        Claim This Item
                    </a>

                <?php else: ?>

                    <a href="login.php" class="btn-primary">
                        Login to Claim This Item
                    </a>

                <?php endif; ?>
                <a href="browse.php" class="btn-primary">
                    Back to Browse Items
                </a>

            </div>

        <?php else: ?>

            <p>Item not found.</p>

            <a href="browse.php">Back to Browse Items</a>

        <?php endif; ?>

    </div>
</section>

<?php include "includes/footer.php"; ?>