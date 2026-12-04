<?php

ini_set("session.use_only_cookies", 1);
ini_set("session.use_strict_mode", 1);

session_set_cookie_params([
    // cookies expire after 20 minutes
    "lifetime" => 1200,
    "domain" => "",
    "path" => "/",
    "httponly" => true,
    "secure" => !empty($_SERVER["HTTPS"])
            && $_SERVER["HTTPS"] !== "off",
    'samesite' => 'Lax'
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (isset($_SESSION["username"])) {
    // get default cookie paramaters
    $params = session_get_cookie_params();

    // Check if session has timed out
    if (isset($_SESSION["last_activity"]) && (time() - $_SESSION["last_activity"] >= 1200)) {
        // Invalidate session
        session_unset();
        session_destroy();
        // Clear cookies
        unset($params["lifetime"]);
        $params["expires"] = time() - 42000;
        setcookie(session_name(), '', $params);
        // Redirect to logout page
        header('Location: login.php');
        exit();
    }

    // Update last activity time
    $_SESSION["last_activity"] = time();

    // cookie id regeneration
    if (!isset($_SESSION["last_regeneration"])) {
        session_regenerate_id(true);
        $_SESSION["last_regeneration"] = time();

    } else {
        if (time() - $_SESSION["last_regeneration"] >= 1200) {
            session_regenerate_id(true);
            $_SESSION["last_regeneration"] = time();
        }
    }

    // refresh cookie expiration
    $params["expires"] = time() + 1200;
    unset($params["lifetime"]);
    setcookie(session_name(), session_id(), $params);

}




