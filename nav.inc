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
                <label for="site-search" class="sr-only">Search site</label>
                <input type="text" id="site-search" placeholder="Search site...">
                <button type="button">Search</button>
            </div>
        </div>

        <nav class="common-nav" aria-label="Main Navigation">
            <ul>
                <!-- active class based on file name -->
                <li><a href="index.php" class="<?=($currentPage == 'index.php') ? 'active' : ''?>">Home</a></li>
                <li><a href="jobs.php" class="<?=($currentPage == 'jobs.php') ? 'active' : ''?>">Jobs</a></li>
                <li><a href="about.php" class="<?=($currentPage == 'about.php') ? 'active' : ''?>">About Us</a></li>
                <li><a href="apply.php" class="<?=($currentPage == 'apply.php') ? 'active' : ''?>">Apply</a></li>
                <li><a href="manage.php" class="<?=($currentPage == 'manage.php') ? 'active' : ''?>">Manage</a></li>
            </ul>
        </nav>
    </header>
