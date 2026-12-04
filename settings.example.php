<?php
$host = "localhost";
$user = "root";
$databasePwd = "YOUR_DATABASE_PASSWORD";
$sql_db = "project2";

$conn = new mysqli($host, $user, $databasePwd, $sql_db);

if ($conn->connect_error) {
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");
?>
