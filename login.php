<?php
session_start();

require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = :email";
    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":email" => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);


    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["role"] = $user["role"];

        header("Location: index.php");
        exit;
    } else {

        $message = "Invalid email or password.";
    }
}

include "includes/header.php";
?>

<section class="report-section">
    <div class="container">

        <div class="report-form-container">

            <h2>Welcome Back</h2>
            <p>Login to your FindIt account.</p>

            <?php if (!empty($message)): ?>
                <p style="color: red; margin-bottom: 15px;">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <form action="#" method="POST">

                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                    placeholder="Enter your email" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Enter your password" required>

                <button type="submit" class="submit-btn">
                    Login
                </button>

            </form>

            <p style="margin-top: 20px;">
                Don't have an account?
                <a href="register.php">Register here</a>
            </p>

        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>