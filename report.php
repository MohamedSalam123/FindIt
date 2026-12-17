<?php
session_start();

require_once "config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $item_type = $_POST["item_type"];
    $category_id = $_POST["category_id"];
    $location = trim($_POST["location"]);
    $item_date = $_POST["item_date"];

    $image_name = null;

    // Validate required fields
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

        $message = "Invalid report type.";
    } else {

        // Upload image
        if (
            isset($_FILES["image"]) &&
            $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES["image"]["error"] === UPLOAD_ERR_OK) {

                $allowed_types = [
                    "image/jpeg",
                    "image/png",
                    "image/webp"
                ];

                $file_type = mime_content_type($_FILES["image"]["tmp_name"]);

                if (
                    in_array($file_type, $allowed_types, true) &&
                    $_FILES["image"]["size"] <= 2 * 1024 * 1024
                ) {

                    $extension = [
                        "image/jpeg" => "jpg",
                        "image/png" => "png",
                        "image/webp" => "webp"
                    ][$file_type];

                    $image_name = uniqid("item_", true) . "." . $extension;

                    $upload_path = "assets/uploads/" . $image_name;

                    if (!move_uploaded_file(
                        $_FILES["image"]["tmp_name"],
                        $upload_path
                    )) {
                        $message = "Failed to upload image.";
                    }
                } else {

                    $message = "Please upload a JPG, PNG, or WEBP image (maximum 2 MB).";
                }
            } else {

                $message = "An error occurred while uploading the image.";
            }
        }

        // Save report in database
        if ($message === "") {

            try {

                $sql = "INSERT INTO items
                        (user_id, category_id, title, description, item_type, location, item_date, image)
                        VALUES
                        (:user_id, :category_id, :title, :description, :item_type, :location, :item_date, :image)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    ":user_id" => $_SESSION["user_id"],
                    ":category_id" => $category_id,
                    ":title" => $title,
                    ":description" => $description,
                    ":item_type" => $item_type,
                    ":location" => $location,
                    ":item_date" => $item_date,
                    ":image" => $image_name
                ]);

                $message = "Your item report has been submitted successfully!";
            } catch (PDOException $e) {

                $message = "Failed to submit report. Please try again.";
            }
        }
    }
}

include "includes/header.php";
?>


<section class="report-section">
    <div class="container">

        <div class="report-form-container">

            <h2>Report a Lost or Found Item</h2>
            <?php if (!empty($message)): ?>
                <p class="form-message">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>
            <p>Fill in the information below to report an item.</p>

            <form action="report.php" method="POST" enctype="multipart/form-data">

                <label for="title">Item Name</label>
                <input type="text" id="title" name="title"
                    placeholder="Enter item name" required>

                <label for="description">Description</label>
                <textarea id="description" name="description"
                    placeholder="Describe the item..." required></textarea>

                <label for="item_type">Report Type</label>
                <select id="item_type" name="item_type" required>
                    <option value="">Select report type</option>
                    <option value="lost">Lost Item</option>
                    <option value="found">Found Item</option>
                </select>

                <label for="category">Category</label>
                <select id="category" name="category_id" required>
                    <option value="">Select category</option>
                    <option value="1">Electronics</option>
                    <option value="2">Books</option>
                    <option value="3">Personal Items</option>
                    <option value="4">Accessories</option>
                    <option value="5">Clothing</option>
                    <option value="6">Other</option>
                </select>

                <label for="location">Location</label>
                <input type="text" id="location" name="location"
                    placeholder="Where was it lost or found?" required>

                <label for="item_date">Date</label>
                <input type="date" id="item_date" name="item_date" required>

                <label for="image">Upload Image</label>
                <input type="file" id="image" name="image" accept="image/*">

                <button type="submit" class="submit-btn">
                    Submit Report
                </button>

            </form>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>