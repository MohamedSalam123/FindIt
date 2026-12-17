<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FindIt - Campus Lost & Found</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header class="main-header">
        <div class="container">
            <a href="index.php" class="brand">
                <img src="assets/images/nmu-logo.png" alt="New Mansoura University Logo">
                <span>FindIt</span>
            </a>
            <nav>
                <nav>
                    <a href="index.php">Home</a>
                    <a href="browse.php">Browse Items</a>

                    <?php if (isset($_SESSION["user_id"])): ?>

                        <a href="report.php">Report Item</a>
                        <a href="my-claims.php">My Claims</a>
                        <a href="my-reports.php">My Reports</a>

                        <?php if ($_SESSION["role"] === "admin"): ?>

                            <a href="admin-dashboard.php">Admin Dashboard</a>
                            <a href="admin-items.php">Manage Items</a>
                            <a href="admin-claims.php">Manage Claims</a>

                        <?php endif; ?>

                        <a href="logout.php">Logout</a>

                    <?php else: ?>

                        <a href="register.php">Register</a>
                        <a href="login.php">Login</a>

                    <?php endif; ?>
                </nav>

            </nav>
        </div>
    </header>

    <main>