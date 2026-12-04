<?php

require_once "session_config.php";

function isLoggedIn(): bool {
    return isset($_SESSION["username"]);
}