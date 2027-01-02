<?php

require_once "db.php";
require_once "auth.php";

requireLogin();

$id = filter_var(
    $_GET["id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    header("Location: courses.php");
    exit;
}

$stmt = $pdo->prepare(
    "SELECT * FROM courses WHERE id = ?"
);

$stmt->execute([$id]);

$course = $stmt->fetch();

if (!$course) {
    header("Location: courses.php");
    exit;
}

$error = "";

// Validate the updated course information before saving changes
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

// Update the selected course with the submitted information
        $update = $pdo->prepare(
            "UPDATE courses
             SET title = ?,
                 instructor = ?,
                 description = ?,
                 credits = ?
             WHERE id = ?"
        );

        $update->execute([
            $title,
            $instructor,
            $description,
            $credits,
            $id
        ]);

        header("Location: courses.php?success=1");
        exit;
    }

    $course["title"] = $title;
    $course["instructor"] = $instructor;
    $course["description"] = $description;
    $course["credits"] = $_POST["credits"] ?? "";
}

include "header.php";
?>

<section class="form-section">

    <div class="form-container">

        <h1>Edit Course</h1>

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
                   value="<?= escape($course["title"]) ?>"
                   required>

            <label>Instructor</label>

            <input type="text"
                   name="instructor"
                   maxlength="100"
                   value="<?= escape($course["instructor"]) ?>"
                   required>

            <label>Description</label>

            <textarea name="description"
                      rows="5"
                      required><?= escape($course["description"]) ?></textarea>

            <label>Credits</label>

            <input type="number"
                   name="credits"
                   min="1"
                   max="30"
                   value="<?= escape($course["credits"]) ?>"
                   required>

            <button type="submit" class="btn btn-primary">
                Update Course
            </button>

            <a href="courses.php" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</section>

<?php include "footer.php"; ?>