<?php

require_once "db.php";
require_once "auth.php";

if (isLoggedIn()) {
    header("Location: courses.php");
    exit;
}

$error = "";

// Process registration data only when the form is submitted using POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrf();

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm_password"] ?? "";

// Validate the registration information before creating an account
    if (
        $username === "" ||
        $email === "" ||
        $password === ""
    ) {
        $error = "Please complete all fields.";

    } elseif (strlen($username) > 50) {

        $error = "Username is too long.";

    } elseif (
        strlen($email) > 150 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 6) {

        $error = "Password must contain at least 6 characters.";

// Check whether the password and confirmation password match
    } elseif ($password !== $confirm) {

        $error = "Passwords do not match.";

    } else {

// Check whether the username or email address is already registered
        $check = $pdo->prepare(
            "SELECT id FROM users
             WHERE username = ? OR email = ?"
        );

        $check->execute([$username, $email]);

        if ($check->fetch()) {

            $error = "Username or email already exists.";

        } else {

// Hash the password using Argon2ID before storing it in the database
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_ARGON2ID
            );

// Create a new user account using the validated registration data
            $stmt = $pdo->prepare(
                "INSERT INTO users
                (username, email, password)
                VALUES (?, ?, ?)"
            );

            try {

                $stmt->execute([
                    $username,
                    $email,
                    $hashedPassword
                ]);

                header("Location: login.php?registered=1");
                exit;

            } catch (PDOException $e) {

                $error = "Registration failed. Please try again.";
            }
        }
    }
}

include "header.php";
?>

<section class="form-section">

    <div class="form-container">

        <h1>Create Account</h1>

        <p class="form-subtitle">
            Register to start managing courses.
        </p>

        <?php if ($error): ?>

            <div class="alert alert-error">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape(csrfToken()) ?>">

            <label>Username</label>

            <input type="text"
                   name="username"
                   maxlength="50"
                   required>

            <label>Email</label>

            <input type="email"
                   name="email"
                   maxlength="150"
                   required>

            <label>Password</label>

            <input type="password"
                   name="password"
                   minlength="6"
                   required>

            <label>Confirm Password</label>

            <input type="password"
                   name="confirm_password"
                   minlength="6"
                   required>

            <button type="submit" class="btn btn-primary">
                Register
            </button>

        </form>

        <p class="form-bottom">
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </div>

</section>

<?php include "footer.php"; ?>