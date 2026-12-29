<?php

require_once "db.php";
require_once "auth.php";

requireLogin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

verifyCsrf();

$id = filter_var(
    $_POST["id"] ?? null,
    FILTER_VALIDATE_INT
);

if ($id && $id > 0) {

    $stmt = $pdo->prepare(
        "DELETE FROM courses WHERE id = ?"
    );

    $stmt->execute([$id]);
}

header("Location: courses.php?success=1");
exit;