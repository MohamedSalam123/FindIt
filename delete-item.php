<?php
session_start();

require_once "config/database.php";

// Admin access only
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    die("Access denied. Admins only.");
}

// POST request only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

// Validate item ID
$item_id = $_POST["item_id"] ?? "";

if (!ctype_digit((string) $item_id)) {
    die("Invalid item ID.");
}

// Get item information
$sql = "SELECT * FROM items WHERE item_id = :item_id";
$stmt = $conn->prepare($sql);
$stmt->execute([":item_id" => $item_id]);

$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die("Item not found.");
}

// Check existing claim requests
$sql = "SELECT COUNT(*) FROM claims WHERE item_id = :item_id";
$stmt = $conn->prepare($sql);
$stmt->execute([":item_id" => $item_id]);

$claims_count = $stmt->fetchColumn();

if ($claims_count > 0) {
    die("This item cannot be deleted because it has claim requests.");
}

// Delete item
$sql = "DELETE FROM items WHERE item_id = :item_id";
$stmt = $conn->prepare($sql);
$stmt->execute([":item_id" => $item_id]);

// Delete uploaded image
if (!empty($item["image"])) {

    $image_path = "assets/uploads/" . basename($item["image"]);

    if (is_file($image_path)) {
        unlink($image_path);
    }
}

header("Location: admin-items.php");
exit;
?>