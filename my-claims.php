<?php
session_start();

require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT
            claims.*,
            items.title,
            items.item_type
        FROM claims
        INNER JOIN items
            ON claims.item_id = items.item_id
        WHERE claims.user_id = :user_id
        ORDER BY claims.created_at DESC";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":user_id" => $_SESSION["user_id"]
]);

$claims = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";
?>

<section class="browse-section">
    <div class="container">

        <h2>My Claim Requests</h2>

        <?php if (count($claims) > 0): ?>

            <div class="items-container">

                <?php foreach ($claims as $claim): ?>

                    <div class="item-card">

                        <h4>
                            <?php echo htmlspecialchars($claim["title"]); ?>
                        </h4>

                        <p>
                            Type:
                            <?php echo htmlspecialchars($claim["item_type"]); ?>
                        </p>

                        <p>
                            Your Message:
                            <?php echo htmlspecialchars($claim["claim_message"]); ?>
                        </p>

                        <p>
                            Status:
                            <?php echo htmlspecialchars($claim["status"]); ?>
                        </p>

                        <p>
                            Submitted At:
                            <?php echo htmlspecialchars($claim["created_at"]); ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p>You have not submitted any claim requests yet.</p>

        <?php endif; ?>

    </div>
</section>

<?php include "includes/footer.php"; ?>