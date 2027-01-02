<?php

require_once "db.php";
require_once "auth.php";

$error = "";
$success = "";

// Validate the visitor's contact information and message
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrf();

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (
        $name === "" ||
        $message === "" ||
        mb_strlen($name) > 100 ||
        mb_strlen($name) < 3 ||
        mb_strlen($email) > 150 ||
        mb_strlen($message) > 5000 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {

        $error = "Please complete the form correctly. Some fields contain invalid information!";

    } else {

// Save the contact message in the MySQL database
        $stmt = $pdo->prepare(
            "INSERT INTO messages
            (name, email, message)
            VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $name,
            $email,
            $message
        ]);

        $success = "Your message has been submitted successfully.";
    }
}

include "header.php";
?>

<section class="form-section">

    <div class="form-container">

        <h1>Contact Us</h1>

        <p class="form-subtitle">
            Have a question? Send us a message.
        </p>

        <?php if ($error): ?>

            <div class="alert alert-error">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>

        <?php if ($success): ?>

            <div class="alert alert-success">
                <?= escape($success) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape(csrfToken()) ?>">

            <label>Your Name</label>

            <input type="text"
                   name="name"
                   maxlength="100"
                   required>

            <label>Email Address</label>

            <input type="email"
                   name="email"
                   maxlength="150"
                   required>

            <label>Message</label>

            <textarea name="message"
                      rows="6"
                      maxlength="5000"
                      required></textarea>

            <button type="submit" class="btn btn-primary">
                Send Message
            </button>

        </form>

    </div>

</section>

<?php include "footer.php"; ?>