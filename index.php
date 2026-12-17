<?php

require_once "config/database.php";

?>
<?php
require_once "config/database.php";
include "includes/header.php";
?>

<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h2>Lost Something on Campus?</h2>

            <p>
                Don't worry! FindIt helps you report lost items,
                discover found belongings, and reconnect with what matters.
            </p>

            <div class="hero-buttons">
                <a href="browse.php" class="btn btn-primary">Browse Items</a>
                <a href="report.php" class="btn btn-secondary">Report an Item</a>
            </div>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <h2>How FindIt Works</h2>

        <div class="features-grid">

            <div class="feature-card">
                <h3>Report Lost Items</h3>
                <p>Tell the campus community about something you lost.</p>
            </div>

            <div class="feature-card">
                <h3>Report Found Items</h3>
                <p>Help someone recover their missing belongings.</p>
            </div>

            <div class="feature-card">
                <h3>Find Your Items</h3>
                <p>Browse reported items and submit a claim request.</p>
            </div>

        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>