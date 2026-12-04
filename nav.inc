<?php
    $loggedIn = isLoggedIn();
    $currentPage = $currentPage ?? "";

    if ($loggedIn && empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
?>
</head>

<body>
    <header class="site-header">
        <div class="header-container">
            <div class="brand-identity">
                <a href="index.php">
                    <img src="images/logoipsum-438.png" alt="Techsync Company Logo" class="logo">
                </a>
                <div class="brand-text">
                    <h1 style="letter-spacing: 0.5px;">Techsync</h1>
                    <p class="slogan">Streamlining Web Project Development</p>
                </div>
            </div>

            <div class="search-container">
                <!-- Header search: sends the keyword to the job search on jobs.php -->
                <form class="search-bar" method="get" action="jobs.php" role="search">
                    <label for="site-search" class="sr-only">Search jobs</label>
                    <input type="search" id="site-search" name="search" maxlength="50" placeholder="Search jobs...">
                    <button type="submit">Search</button>
                </form>
                <?php if ($loggedIn): ?>
                    <div>
                        <p class="user-status">
                            Logged in as:
                            <?= htmlspecialchars($_SESSION["username"] ?? "", ENT_QUOTES, "UTF-8") ?>
                        </p>
       
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <nav class="common-nav" aria-label="Main Navigation">
            <ul>
                <!-- active class based on file name -->
                <li><a href="index.php" class="<?=($currentPage == 'index.php') ? 'active' : ''?>">Home</a></li>
                <li><a href="jobs.php" class="<?=($currentPage == 'jobs.php') ? 'active' : ''?>">Jobs</a></li>
                <li><a href="about.php" class="<?=($currentPage == 'about.php') ? 'active' : ''?>">About Us</a></li>
                <li><a href="apply.php" class="<?=($currentPage == 'apply.php') ? 'active' : ''?>">Apply</a></li>
                <?php if ($loggedIn): ?>
                    <li><a href="manage.php" class="<?=($currentPage == 'manage.php') ? 'active' : ''?>">Manage</a></li>
                    <li>
                        <form action="logout.php" method="post">

                            <input type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">

                            <button type="submit">
                                Log out
                            </button>

                        </form>
                    </li>
                <?php else: ?>
                    <li><a href="login.php" class="<?=($currentPage == 'login.php') ? 'active' : ''?>">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
