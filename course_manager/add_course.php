<?php

require_once "db.php";
require_once "auth.php";

requireLogin();

$error = "";

// Validate the course fields before inserting a new database record
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrf();

    $title = trim($_POST["title"] ?? "");
    $instructor = trim($_POST["instructor"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $credits = filter_var(
        $_POST["credits"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (
        $title === "" ||
        $instructor === "" ||
        $description === "" ||
        $credits === false ||
        $credits === null ||
        $credits < 1 ||
        $credits > 30 ||
        strlen($title) > 150 ||
        strlen($instructor) > 100
    ) {

        $error = "Please enter valid course information.";

    } else {

// Insert the validated course information into the database
        $stmt = $pdo->prepare(
            "INSERT INTO courses
            (title, instructor, description, credits)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([
            $title,
            $instructor,
            $description,
            $credits
        ]);

// Return to the course list after successfully creating the record
        header("Location: courses.php?success=1");
        exit;
    }
}

include "header.php";
?>

<section class="form-section">

    <div class="form-container">

        <h1>Add New Course</h1>

        <?php if ($error): ?>

            <div class="alert alert-error">
                <?= escape($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escape(csrfToken()) ?>">

            <label>Course Title</label>

            <input type="text"
                   name="title"
                   maxlength="150"
                   required>

            <label>Instructor</label>

            <input type="text"
                   name="instructor"
                   maxlength="100"
                   required>

            <label>Description</label>

            <textarea name="description"
                      rows="5"
                      required></textarea>

            <label>Credits</label>

            <input type="number"
                   name="credits"
                   min="1"
                   max="30"
                   required>

            <button type="submit" class="btn btn-primary">
                Save Course
            </button>

            <a href="courses.php" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</section>

<?php include "footer.php"; ?>