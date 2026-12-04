<?php

ini_set("session.use_only_cookies", 1);
ini_set("session.use_strict_mode", 1);

session_set_cookie_params([
    // cookies expire after 30 minutes
    "lifetime" => 1800,
    "domain" => "",
    "path" => "/",
    "httponly" => true,
    'samesite' => 'Lax'
]);

session_start();


if (isset($_SESSION["username"])) {

    // Check if session has timed out
    if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] >= 1800)) {
        // Invalidate session
        session_unset();
        session_destroy();
        // Clear cookies
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['httponly']
        );
        // Redirect to logout page
        header('Location: login.php');
        exit();
    }

    // Update last activity time
    $_SESSION['LAST_ACTIVITY'] = time();


}


if (!isset($_SESSION["last_regeneration"])) {
    session_regenerate_id(true);
    $_SESSION["last_regeneration"] = time();

} else {
    $interval = 60 * 30;
    if (time() - $_SESSION["last_regeneration"] >= $interval) {
        session_regenerate_id();
        $_SESSION["last_regeneration"] = time();
    }
}

