<?php
session_start();

require_once "config/database.php";

// Admin access only
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    die("Access denied. Admins only.");
}

// Validate item ID
if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    die("Invalid item ID.");
}

$item_id = (int) $_GET["id"];

// Get item data
$sql = "SELECT * FROM items WHERE item_id = :item_id";
$stmt = $conn->prepare($sql);

$stmt->execute([
    ":item_id" => $item_id
]);

$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die("Item not found.");
}
// Handle update form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $item_type = $_POST["item_type"];
    $category_id = $_POST["category_id"];
    $location = trim($_POST["location"]);
    $item_date = $_POST["item_date"];

    if (
        empty($title) ||
        empty($description) ||
        empty($item_type) ||
        empty($category_id) ||
        empty($location) ||
        empty($item_date)
    ) {
        $message = "Please fill in all required fields.";
    } elseif (!in_array($item_type, ["lost", "found"], true)) {
        $message = "Invalid item type.";
    } else {

        $sql = "UPDATE items
                SET title = :title,
                    description = :description,
                    item_type = :item_type,
                    category_id = :category_id,
                    location = :location,
                    item_date = :item_date
                WHERE item_id = :item_id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ":title" => $title,
            ":description" => $description,
            ":item_type" => $item_type,
            ":category_id" => $category_id,
            ":location" => $location,
            ":item_date" => $item_date,
            ":item_id" => $item_id
        ]);

        header("Location: admin-items.php");
        exit;
    }
}

// Get all categories
$categories = $conn->query(
    "SELECT * FROM categories ORDER BY category_name"
)->fetchAll(PDO::FETCH_ASSOC);

// Get updated item data
$stmt = $conn->prepare(
    "SELECT * FROM items WHERE item_id = :item_id"
);

$stmt->execute([
    ":item_id" => $item_id
]);

$item = $stmt->fetch(PDO::FETCH_ASSOC);

include "includes/header.php";
?>
<section class="browse-section">
    <div class="container">

        <div class="report-form-container">

            <h2>Edit Item</h2>

            <?php if (!empty($message)): ?>
                <p class="form-message">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <form action="edit-item.php?id=<?php echo $item_id; ?>" method="POST">

                <label>Item Title</label>
                <input
                    type="text"
                    name="title"
                    value="<?php echo htmlspecialchars($item['title']); ?>"
                    required>

                <label>Description</label>
                <textarea name="description" required><?php
                                                        echo htmlspecialchars($item['description']);
                                                        ?></textarea>

                <label>Item Type</label>
                <select name="item_type" required>
                    <option value="lost" <?php echo $item['item_type'] === 'lost' ? 'selected' : ''; ?>>
                        Lost
                    </option>
                    <option value="found" <?php echo $item['item_type'] === 'found' ? 'selected' : ''; ?>>
                        Found
                    </option>
                </select>

                <label>Category</label>
                <select name="category_id" required>

                    <?php foreach ($categories as $category): ?>

                        <option
                            value="<?php echo $category['category_id']; ?>"
                            <?php echo $item['category_id'] == $category['category_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['category_name']); ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <label>Location</label>
                <input
                    type="text"
                    name="location"
                    value="<?php echo htmlspecialchars($item['location']); ?>"
                    required>

                <label>Item Date</label>
                <input
                    type="date"
                    name="item_date"
                    value="<?php echo htmlspecialchars($item['item_date']); ?>"
                    required>

                <button type="submit" class="submit-btn">
                    Update Item
                </button>

            </form>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>