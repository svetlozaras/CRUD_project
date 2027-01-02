<?php

require_once "auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

verifyCsrf();

// Clear session data and terminate the authenticated session
$_SESSION = [];

session_destroy();

header("Location: index.php");
exit;