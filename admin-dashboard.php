<?php
session_start();

require_once "config/database.php";

// Admin access only
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    die("Access denied. Admins only.");
}

// Total students
$total_students = $conn->query(
    "SELECT COUNT(*) FROM users WHERE role = 'student'"
)->fetchColumn();

// Total items
$total_items = $conn->query(
    "SELECT COUNT(*) FROM items"
)->fetchColumn();

// Lost items
$total_lost = $conn->query(
    "SELECT COUNT(*) FROM items WHERE item_type = 'lost'"
)->fetchColumn();

// Found items
$total_found = $conn->query(
    "SELECT COUNT(*) FROM items WHERE item_type = 'found'"
)->fetchColumn();

// Pending claims
$pending_claims = $conn->query(
    "SELECT COUNT(*) FROM claims WHERE status = 'pending'"
)->fetchColumn();

// Approved claims
$approved_claims = $conn->query(
    "SELECT COUNT(*) FROM claims WHERE status = 'approved'"
)->fetchColumn();

// Rejected claims
$rejected_claims = $conn->query(
    "SELECT COUNT(*) FROM claims WHERE status = 'rejected'"
)->fetchColumn();

include "includes/header.php";
?>

<section class="browse-section">
    <div class="container">

        <h2>Admin Dashboard</h2>

        <div class="items-container">

            <div class="item-card">
                <h3>Total Students</h3>
                <h2><?php echo $total_students; ?></h2>
            </div>

            <div class="item-card">
                <h3>Total Items</h3>
                <h2><?php echo $total_items; ?></h2>
            </div>

            <div class="item-card">
                <h3>Lost Items</h3>
                <h2><?php echo $total_lost; ?></h2>
            </div>

            <div class="item-card">
                <h3>Found Items</h3>
                <h2><?php echo $total_found; ?></h2>
            </div>

            <div class="item-card">
                <h3>Pending Claims</h3>
                <h2><?php echo $pending_claims; ?></h2>
            </div>

            <div class="item-card">
                <h3>Approved Claims</h3>
                <h2><?php echo $approved_claims; ?></h2>
            </div>

            <div class="item-card">
                <h3>Rejected Claims</h3>
                <h2><?php echo $rejected_claims; ?></h2>
            </div>

        </div>

        <a href="admin-claims.php" class="btn-primary">
            Manage Claim Requests
        </a>

    </div>
</section>

<?php include "includes/footer.php"; ?>