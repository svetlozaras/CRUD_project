<?php

require_once "db.php";
require_once "auth.php";

// Redirect already authenticated users to the courses page
if (isLoggedIn()) {
    header("Location: courses.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrf();

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

// Retrieve the account associated with the submitted email address
    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

// Verify the password and create a session if authentication succeeds
    if (
        $user &&
        password_verify($password, $user["password"])
    ) {

// Regenerate the session ID after login to reduce session fixation risks
        session_regenerate_id(true);

// Store the authenticated user's ID and username in the session
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];

        header("Location: courses.php");
        exit;

    } else {

        $error = "Invalid email or password.";
    }
}

include "header.php";
?>

<section class="form-section">

    <div class="form-container">

        <h1>Login</h1>

        <p class="form-subtitle">
            Access your Course Manager account.
        </p>

        <?php if (isset($_GET["registered"])): ?>

            <div class="alert alert-success">
                Registration successful. Please log in.
            </div>

        <?php endif; ?>

        <?php if ($error): ?>

            <div class="alert alert-error">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape(csrfToken()) ?>">

            <label>Email</label>

            <input type="email"
                   name="email"
                   required>

            <label>Password</label>

            <input type="password"
                   name="password"
                   required>

            <button type="submit" class="btn btn-primary">
                Login
            </button>

        </form>

        <p class="form-bottom">
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>

    </div>

</section>

<?php include "footer.php"; ?>