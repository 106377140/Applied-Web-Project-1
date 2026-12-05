<?php

require_once "session_config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

if (
    empty($_SESSION["csrf_token"]) ||
    !is_string($_POST["csrf_token"] ?? null) ||
    !hash_equals(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"]
    )
) {
    http_response_code(403);
    exit("Invalid security token.");
}

// Clear session variables
session_unset();

// Remove session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    unset($params["lifetime"]);
    $params["expires"] = time() - 3600;

    setcookie(session_name(), "", $params);
}

// Destroy session
$_SESSION = [];
session_destroy();

header("Location: login.php");
exit;