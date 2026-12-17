<?php
session_start();

require_once "config/database.php";

// Only admins can access this page
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    die("Access denied. Admins only.");
}
// Handle Approve and Reject actions
// Handle Approve and Reject actions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $claim_id = $_POST["claim_id"] ?? "";
    $action = $_POST["action"] ?? "";

    if (
        ctype_digit((string) $claim_id) &&
        in_array($action, ["approve", "reject"], true)
    ) {

        // Get claim and item information
        $sql = "SELECT claims.item_id, items.status AS item_status
                FROM claims
                INNER JOIN items
                    ON claims.item_id = items.item_id
                WHERE claims.claim_id = :claim_id
                AND claims.status = 'pending'";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":claim_id" => $claim_id
        ]);

        $claim = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($claim) {

            if ($action === "reject") {

                $sql = "UPDATE claims
                        SET status = 'rejected'
                        WHERE claim_id = :claim_id
                        AND status = 'pending'";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    ":claim_id" => $claim_id
                ]);
            } elseif ($claim["item_status"] === "available") {

                $sql = "UPDATE claims
                        SET status = 'approved'
                        WHERE claim_id = :claim_id
                        AND status = 'pending'";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    ":claim_id" => $claim_id
                ]);

                if ($stmt->rowCount() > 0) {

                    $sql = "UPDATE items
                            SET status = 'claimed'
                            WHERE item_id = :item_id
                            AND status = 'available'";

                    $stmt = $conn->prepare($sql);

                    $stmt->execute([
                        ":item_id" => $claim["item_id"]
                    ]);
                }
            }
        }
    }

    header("Location: admin-claims.php");
    exit;
}

// Get all claim requests
$sql = "SELECT
            claims.*,
            items.title,
            items.item_type,
            users.full_name,
            users.email
        FROM claims
        INNER JOIN items
            ON claims.item_id = items.item_id
        INNER JOIN users
            ON claims.user_id = users.user_id
        ORDER BY claims.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$claims = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "includes/header.php";
?>

<section class="browse-section">
    <div class="container">

        <h2>Manage Claim Requests</h2>

        <?php if (count($claims) > 0): ?>

            <div class="items-container">

                <?php foreach ($claims as $claim): ?>

                    <div class="item-card">

                        <h4>
                            <?php echo htmlspecialchars($claim["title"]); ?>
                        </h4>

                        <p>
                            Student:
                            <?php echo htmlspecialchars($claim["full_name"]); ?>
                        </p>

                        <p>
                            Email:
                            <?php echo htmlspecialchars($claim["email"]); ?>
                        </p>

                        <p>
                            Type:
                            <?php echo htmlspecialchars($claim["item_type"]); ?>
                        </p>

                        <p>
                            Claim Message:
                            <?php echo htmlspecialchars($claim["claim_message"]); ?>
                        </p>

                        <p>
                            Status:
                            <?php echo htmlspecialchars($claim["status"]); ?>
                        </p>
                        <?php if ($claim["status"] === "pending"): ?>

                            <form action="admin-claims.php" method="POST">

                                <input
                                    type="hidden"
                                    name="claim_id"
                                    value="<?php echo $claim['claim_id']; ?>">

                                <button type="submit" name="action" value="approve"
                                    class="submit-btn">
                                    Approve
                                </button>

                                <button type="submit" name="action" value="reject"
                                    class="submit-btn">
                                    Reject
                                </button>

                            </form>

                        <?php endif; ?>

                        <p>
                            Submitted At:
                            <?php echo htmlspecialchars($claim["created_at"]); ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p>There are no claim requests yet.</p>

        <?php endif; ?>

    </div>
</section>

<?php include "includes/footer.php"; ?>