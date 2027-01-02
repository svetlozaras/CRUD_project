<?php
require_once "auth.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Course Manager</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">

    <div class="container nav-container">

        <a href="index.php" class="logo">
            Course Manager
        </a>

        <nav class="navigation">

            <a href="index.php">Home</a>

            <a href="contact.php">Contact</a>

<!-- Display different navigation options depending on login status. -->
            <?php if (isLoggedIn()): ?>

                <a href="courses.php">Courses</a>

                <span class="welcome-user">
                    Hello, <?= escape($_SESSION["username"]) ?>
                </span>

                <form action="logout.php"
                      method="POST"
                      class="inline-form">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= escape(csrfToken()) ?>">

                    <button type="submit" class="nav-button">
                        Logout
                    </button>

                </form>

            <?php else: ?>

                <a href="login.php">Login</a>

                <a href="register.php" class="nav-button">
                    Register
                </a>

            <?php endif; ?>

        </nav>

    </div>

</header>

<main>