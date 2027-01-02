<?php

require_once "db.php";
require_once "auth.php";

// Restrict access to the course management page to logged-in users
requireLogin();

// Retrieve all courses, displaying the oldest records first
$stmt = $pdo->query(
    "SELECT * FROM courses ORDER BY id ASC"
);

$courses = $stmt->fetchAll();

include "header.php";

?>

<section class="content-section">

    <div class="container">

        <div class="page-heading">

            <div>

                <span class="section-label">
                    ✦ YOUR LEARNING SPACE
                </span>

                <h1>My Courses 📚</h1>

                <p>
                    A colorful little space
                    to keep your courses organized.
                </p>

            </div>

            <a href="add_course.php"
               class="btn btn-primary">
                + Add New Course
            </a>

        </div>

        <?php if (isset($_GET["success"])): ?>

            <div class="alert alert-success">
                Your changes have been saved successfully!
            </div>

        <?php endif; ?>

        <?php if (empty($courses)): ?>

            <div class="empty-message">

                <h3>No courses yet!</h3>

                <p>
                    Let's get started by adding
                    your first course.
                </p>

            </div>

        <?php else: ?>

            <div class="course-grid">

                <?php foreach ($courses as $course): ?>

                    <div class="course-card">

                        <span class="course-badge">
                            <?= escape($course["credits"]) ?>
                            Credits
                        </span>

                        <h3>
                            <?= escape($course["title"]) ?>
                        </h3>

                        <p class="course-instructor">
                            👤 <?= escape($course["instructor"]) ?>
                        </p>

                        <p class="course-description">
                            <?= nl2br(escape($course["description"])) ?>
                        </p>

                        <div class="course-actions">

                            <a
                                href="edit_course.php?id=<?= escape($course["id"]) ?>"
                                class="btn btn-edit">
                                ✏️ Edit
                            </a>

                            <form
                                action="delete_course.php"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this course?');">

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= escape(csrfToken()) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="id"
                                    value="<?= escape($course["id"]) ?>"
                                >

                                <button
                                    type="submit"
                                    class="btn btn-delete">
                                    🗑️ Delete
                                </button>

                            </form>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

</section>

<?php include "footer.php"; ?>