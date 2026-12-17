<?php
session_start();

require_once "config/database.php";

// Make sure the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Validate item ID
if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    die("Invalid item ID.");
}

$item_id = (int) $_GET["id"];

// Check if the item exists
$sql = "SELECT * FROM items WHERE item_id = :item_id";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ":item_id" => $item_id
]);

$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die("Item not found.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $claim_message = trim($_POST["claim_message"]);

    if ($claim_message === "") {

        $message = "Please enter your claim message.";
    } elseif ($item["user_id"] == $_SESSION["user_id"]) {

        $message = "You cannot claim your own item.";
    } elseif ($item["status"] !== "available") {

        $message = "This item is no longer available.";
    } else {

        $sql = "INSERT INTO claims
                (item_id, user_id, claim_message)
                VALUES
                (:item_id, :user_id, :claim_message)";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":item_id" => $item_id,
            ":user_id" => $_SESSION["user_id"],
            ":claim_message" => $claim_message
        ]);

        $message = "Your claim request has been submitted successfully!";
    }
}

include "includes/header.php";
?>

<section class="browse-section">
    <div class="container">

        <div class="report-form-container">

            <h2>Claim This Item</h2>

            <?php if (!empty($message)): ?>
                <p class="form-message">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <h3>
                <?php echo htmlspecialchars($item["title"]); ?>
            </h3>

            <form action="claim.php?id=<?php echo $item_id; ?>" method="POST">

                <label for="claim_message">
                    Why do you believe this item belongs to you?
                </label>

                <textarea
                    id="claim_message"
                    name="claim_message"
                    rows="6"
                    required
                    placeholder="Describe the item and explain why it belongs to you..."></textarea>

                <button type="submit" class="submit-btn">
                    Submit Claim Request
                </button>

            </form>

            <a href="item-details.php?id=<?php echo $item_id; ?>">
                Back to Item Details
            </a>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>