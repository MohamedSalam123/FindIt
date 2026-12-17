<?php
require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = $_POST["password"];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
    } elseif (strtolower(substr($email, -11)) !== "@nmu.edu.eg") {

        $message = "Registration is only allowed with a New Mansoura University email.";
    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        try {
            $sql = "INSERT INTO users (full_name, email, phone, password)
                    VALUES (:full_name, :email, :phone, :password)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ":full_name" => $full_name,
                ":email" => $email,
                ":phone" => $phone,
                ":password" => $hashed_password
            ]);

            $message = "Account created successfully!";
        } catch (PDOException $e) {

            if ($e->getCode() == 23000) {
                $message = "This email is already registered.";
            } else {
                $message = "Registration failed. Please try again.";
            }
        }
    }
}

include "includes/header.php";
?>

<section class="report-section">
    <div class="container">

        <div class="report-form-container">

            <h2>Create an Account</h2>
            <p>
                Create your New Mansoura University student account
                using your official university email.
            </p>

            <?php if (!empty($message)): ?>
                <p style="color: green; margin-bottom: 15px;">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <form action="#" method="POST">

                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name"
                    placeholder="Enter your full name" required>

                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                    placeholder="Enter your email" required>

                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone"
                    placeholder="Enter your phone number">

                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Create a password" required>

                <button type="submit" class="submit-btn">
                    Register
                </button>

            </form>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>