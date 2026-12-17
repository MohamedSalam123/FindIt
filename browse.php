<?php
require_once __DIR__ . "/config/database.php";


$search = trim($_GET["search"] ?? "");
$category_id = $_GET["category_id"] ?? "";
$item_type = $_GET["item_type"] ?? "";

$sql = "SELECT
            items.*,
            categories.category_name,
            users.full_name
        FROM items
        INNER JOIN categories
            ON items.category_id = categories.category_id
        INNER JOIN users
            ON items.user_id = users.user_id
        WHERE 1=1";

$params = [];

if ($search !== "") {
    $sql .= " AND (
        items.title LIKE :search
        OR items.description LIKE :search
        OR items.location LIKE :search
    )";

    $params[":search"] = "%" . $search . "%";
}

if ($category_id !== "" && ctype_digit($category_id)) {
    $sql .= " AND items.category_id = :category_id";
    $params[":category_id"] = (int) $category_id;
}

if (in_array($item_type, ["lost", "found"], true)) {
    $sql .= " AND items.item_type = :item_type";
    $params[":item_type"] = $item_type;
}

$sql .= " ORDER BY items.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
include "includes/header.php";
?>

<section class="browse-section">
    <div class="container">

        <h2>Browse Lost & Found Items</h2>

        <p>Search for lost belongings or explore recently found items.</p>

        <form action="browse.php" method="GET" class="browse-filters">

            <div class="search-box">
                <input
                    type="text"
                    name="search"
                    placeholder="Search for an item..."
                    value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">

                <button type="submit">Search</button>
            </div>

            <div class="filter-box">

                <select name="category_id">
                    <option value="">All Categories</option>
                    <option value="1">Electronics</option>
                    <option value="2">Books</option>
                    <option value="3">Personal Items</option>
                    <option value="4">Accessories</option>
                    <option value="5">Clothing</option>
                    <option value="6">Other</option>
                </select>

                <select name="item_type">
                    <option value="">All Items</option>
                    <option value="lost">Lost Items</option>
                    <option value="found">Found Items</option>
                </select>

            </div>

        </form>

        <div class="items-container">
            <h3>Available Items</h3>

            <?php if (count($items) > 0): ?>

                <?php foreach ($items as $item): ?>
                    <div class="item-card">

                        <?php if (!empty($item['image'])): ?>

                            <img
                                src="assets/uploads/<?php echo htmlspecialchars($item['image']); ?>"
                                alt="<?php echo htmlspecialchars($item['title']); ?>"
                                class="item-image">

                        <?php endif; ?>

                        <div class="item-card">
                            <h4><?php echo htmlspecialchars($item['title']); ?></h4>

                            <p><?php echo htmlspecialchars($item['description']); ?></p>

                            <p>
                                Type:
                                <?php echo htmlspecialchars($item['item_type']); ?>
                            </p>

                            <p>
                                Location:
                                <?php echo htmlspecialchars($item['location']); ?>
                            </p>

                            <p>
                                Category:
                                <?php echo htmlspecialchars($item['category_name']); ?>
                            </p>

                            <p>
                                Reported By:
                                <?php echo htmlspecialchars($item['full_name']); ?>
                            </p>

                            <p>
                                Date:
                                <?php echo htmlspecialchars($item['item_date']); ?>
                            </p>

                            <a href="item-details.php?id=<?php echo $item['item_id']; ?>"
                                class="btn-primary">
                                View Details
                            </a>
                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>No items to display yet.</p>

                <?php endif; ?>
                    </div>
        </div>
</section>

<?php include "includes/footer.php"; ?>