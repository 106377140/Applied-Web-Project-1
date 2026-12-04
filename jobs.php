<?php
/*
    Jobs page - Techsync
    Author: Phạm Phước Văn
*/

$pageTitle = "Jobs";
$currentPage = "jobs.php";

require_once 'settings.php';

// Make database errors throw exceptions so they can be caught below
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Keyword from the search form (GET), e.g. jobs.php?search=designer
$search = trim($_GET["search"] ?? "");

// Escape the LIKE wildcards so a "%" or "_" typed by the user is searched literally
$searchPattern = "%" . addcslashes($search, "%_\\") . "%";

$jobs = [];
$errorMessage = "";

try {
    // Search all text fields of each job. An empty search ("%%") matches every job.
    // Prepared statement: the keyword is sent separately, so it cannot change the SQL (no SQL injection).
    $sql = "SELECT * FROM jobs
            WHERE CONCAT_WS(' ', job_ref, title, category, tagline, description,
                            reports_to, responsibilities, essential_reqs, preferable_reqs)
                  LIKE ?
            ORDER BY job_ref";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $searchPattern);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $jobs = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_stmt_close($stmt);
} catch (mysqli_sql_exception $e) {
    // e.g. jobs.sql has not been imported yet: log the details, show a friendly message
    error_log("jobs.php: " . $e->getMessage());
    $errorMessage = "Job listings are unavailable right now. Please try again later.";
}

mysqli_close($conn);

$jobCount = count($jobs);

// Prints a list field (one item per line in the database) as <li> items
function printListItems($text)
{
    foreach (explode("\n", $text ?? "") as $item) {
        $item = trim($item);

        if ($item !== "") {
            echo "<li>" . htmlspecialchars($item) . "</li>\n";
        }
    }
}

include 'header.inc';
?>

  <style>
    /* Embedded CSS for the Jobs page */

    /* Make <main> grow to contain the floated aside, so it never
       overlaps the footer when there are few or no job cards */
    .jobs-page {
      display: flow-root;
    }

    .jobs-intro {
      margin-bottom: 30px;
    }

    .jobs-intro h2 {
      color: #2368a8;
    }

    .job-ref {
      color: #2368a8;
      font-weight: bold;
    }

    .jobs-search {
      margin-bottom: 15px;
    }

    .jobs-message {
      margin-bottom: 25px;
    }
  </style>
</head>

<!-- nav section -->
<?php include 'nav.inc'; ?>

  <!-- Main Content -->
  <main class="jobs-page">
    <!-- Jobs Introduction -->
    <section class="jobs-intro">
      <h2>Careers at Techsync</h2>

      <p>
        Techsync is growing and we are looking for people who enjoy building
        websites and want to learn with a friendly and supportive team.
      </p>

      <!-- Inline CSS -->
      <p style="color: #555">
        Read the job descriptions below and use the reference number when you
        submit your application.
      </p>
    </section>

    <!-- Why Join Us (Aside) -->
    <aside class="jobs-aside">
      <h3>Why Join Techsync?</h3>

      <ul>
        <li>Work from home two days a week</li>
        <li>Free training and online courses</li>
        <li>Support from experienced team members</li>
      </ul>

      <h3>Inclusive Employment</h3>

      <p>
        Techsync supports reconciliation. We encourage Aboriginal and Torres
        Strait Islander Peoples to apply for our positions, and we are happy
        to provide flexible arrangements for cultural and community
        responsibilities.
      </p>
    </aside>

    <!-- Job Search (GET, so a search can be bookmarked or shared) -->
    <form class="search-container jobs-search" method="get" action="jobs.php" role="search">
      <label for="job-search">Search jobs by title, reference number, skill or keyword</label>

      <div class="search-bar">
        <input type="search" id="job-search" name="search" maxlength="50"
               placeholder="e.g. Figma, FED01, developer"
               value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
      </div>
    </form>

    <!-- Search result summary -->
    <?php if ($errorMessage !== ""): ?>
      <p class="jobs-message" role="alert"><?= htmlspecialchars($errorMessage) ?></p>
    <?php elseif ($search !== "" && $jobCount === 0): ?>
      <p class="jobs-message">
        No jobs match "<?= htmlspecialchars($search) ?>".
        Try another keyword or <a href="jobs.php">show all jobs</a>.
      </p>
    <?php elseif ($search !== ""): ?>
      <p class="jobs-message">
        <?= $jobCount ?> <?= $jobCount === 1 ? "job" : "jobs" ?> found for
        "<?= htmlspecialchars($search) ?>".
        <a href="jobs.php">Show all jobs</a>
      </p>
    <?php elseif ($jobCount === 0): ?>
      <p class="jobs-message">There are no open positions at the moment.</p>
    <?php endif; ?>

    <?php if ($jobCount > 0): ?>
    <div class="jobs-grid">
      <!-- One job card per row of the jobs table -->
      <?php foreach ($jobs as $job): ?>
      <article class="job-section job-card">
        <div class="job-card-header">
          <div>
            <span class="job-category"><?= htmlspecialchars($job["category"]) ?></span>
            <h3><?= htmlspecialchars($job["title"]) ?></h3>
            <p class="job-tagline"><?= htmlspecialchars($job["tagline"]) ?></p>
          </div>

          <span class="job-reference-badge"><?= htmlspecialchars($job["job_ref"]) ?></span>
        </div>

        <div class="job-card-body">

          <!-- Job Description -->
          <section>
            <h4>Job Description</h4>

            <p><?= htmlspecialchars($job["description"]) ?></p>
          </section>

          <!-- Salary and Reporting Line -->
          <section>
            <h4>Salary and Reporting Line</h4>

            <p>
              Salary: $<?= number_format($job["salary_min"]) ?>
              - $<?= number_format($job["salary_max"]) ?> per year
            </p>
            <p>Reports to: <?= htmlspecialchars($job["reports_to"]) ?></p>
          </section>

          <!-- Key Responsibilities -->
          <section>
            <h4>Key Responsibilities</h4>

            <ol>
              <?php printListItems($job["responsibilities"]); ?>
            </ol>
          </section>

          <!-- Requirements -->
          <section>
            <h4>Essential Requirements</h4>

            <ul>
              <?php printListItems($job["essential_reqs"]); ?>
            </ul>

            <?php if (trim($job["preferable_reqs"] ?? "") !== ""): ?>
            <h4>Preferable Requirements</h4>

            <ul>
              <?php printListItems($job["preferable_reqs"]); ?>
            </ul>
            <?php endif; ?>
          </section>

        </div>

        <footer class="job-card-footer">
          <a href="apply.php" class="apply-button">Apply for this Role &rarr;</a>
        </footer>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </main>

<?php include 'footer.inc'; ?>
