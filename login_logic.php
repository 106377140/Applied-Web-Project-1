<?php
require_once "session_config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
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
    $username = $_POST["username"] ?? "";
    $userPwd = $_POST["pwd"] ?? "";

    if (!is_string($username) || !is_string($userPwd)) {
        $_SESSION["login_error"] = "Invalid login data.";
        header("Location: login.php");
        exit;
    }

    $username = trim($username);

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
                $stmt->close();

                session_regenerate_id(true);

                $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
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
