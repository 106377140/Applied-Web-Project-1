<?php 
$pageTitle = "Login";
$currentPage = "login.php";

require_once "session_config.php";

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

include 'header.inc';
include 'nav.inc';

// gets login error data from 
$error = $_SESSION["login_error"] ?? null;

unset($_SESSION["login_error"]);

?>

<main class="login-container">
    <section class="login-intro">
        <h2>Log into Techsync</h2>
    </section>

    <form class="login-form" action="login_logic.php" method="post">
        <input type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
        <?php if ($error): ?>
            <p class="login-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <div class="form-full">
            <label for="username">
                Username
            </label>
            <input type="text" id="username" name="username" 
                    autocomplete="username" required>
        </div>
        <div class="form-full">
            <label for="pwd">
                Password
            </label>
            <input type="password" id="pwd" name="pwd"
                    autocomplete="current-password" required>
        </div>
        <div class="form-buttons">
            <button type="submit">Log in</button>
        </div>
    </form>


</main>

<?php include 'footer.inc'; ?>