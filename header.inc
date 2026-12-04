<?php

require_once "session_config.php";
require_once "auth.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Techsync | <?= htmlspecialchars($pageTitle ?? "Home") ?></title>

    <link rel="stylesheet" href="styles\styles.css">
    <link rel="icon" type="image/x-icon" href="favicon.ico">