<!-- header -->
<?php 
$pageTitle = "Login";
$currentPage = "login.php";
include 'header.inc'; 
include 'nav.inc';

// gets login error data from 
$error = $_SESSION["login_error"] ?? null;

unset($_SESSION["login_error"]);

?>

</head>

<main class="login-container">
    <section class="login-intro">
        <h2>Log into Techsync</h2>
    </section>

    <form class="login-form" action="login_logic.php" method="post">
        <?php if ($error): ?>
            <p class="login-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <div class="form-full">
            <label for="username">
                Username
            </label>
            <input type="text" id="username" name="username">
        </div>
        <div class="form-full">
            <label for="pwd">
                Password
            </label>
            <input type="password" id="pwd" name="pwd">
        </div>
        <div class="form-buttons">
            <button type="submit">Log in</button>
        </div>
    </form>


</main>

<?php include 'footer.inc'; ?>