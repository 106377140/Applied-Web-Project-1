<?php
require_once "session_config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $userPwd = $_POST["pwd"] ?? "";

    require_once "settings.php";

    if (empty($username) || empty($userPwd)) {
        $_SESSION["login_error"] = "Please fill in all fields.";
        header("Location: login.php");
        exit;
    }

    if ($conn != NULL) {

        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($userPwd, $user["pwd"])) {
                session_regenerate_id(true);
                $_SESSION["username"] = $user["username"];
                $_SESSION["last_regeneration"] = time();
                $_SESSION["last_activity"] = time();

                header("Location: manage.php");
                exit;
            }

        }

        $stmt->close();

        $_SESSION["login_error"] = "Invalid username or password.";

        header("Location: login.php");
        exit;
    } else {
        $_SESSION["login_error"] = "Something went wrong. Try again later.";
        header("Location: login.php");
        exit;
    }

} else {
    header("Location: index.php");
    exit;
}
