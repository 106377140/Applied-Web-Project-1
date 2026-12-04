<?php
require_once "session_config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

session_unset();      // Unset all session variables
session_destroy();    // Destroy the session
header("Location: login.php");
exit;
} else {
    header("Location: login.php");
}