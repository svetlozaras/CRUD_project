<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Checks whether the user has an active authenticated session
function isLoggedIn() {
    return isset($_SESSION["user_id"]);
}

// Redirects unauthenticated users to the login page
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

// Escapes dynamic output to prevent HTML injection and XSS
function escape($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}

// Generates a security token to protect forms against CSRF attacks
function csrfToken() {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

// Validates the submitted CSRF token before processing a request
function verifyCsrf() {
    $submitted = $_POST["csrf_token"] ?? "";

    if (
        !is_string($submitted) ||
        !hash_equals(csrfToken(), $submitted)
    ) {
        http_response_code(403);
        exit("Invalid security token.");
    }
}