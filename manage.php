
<?php
$pageTitle = "Management";
$currentPage = "manage.php";

require_once 'auth.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

require_once 'settings.php';

if (!$conn) {
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");

$message = "";

// =====================================
// UPDATE EOI STATUS
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_status"])) {

    $eoiNumber = filter_var($_POST["eoi_number"] ?? "", FILTER_VALIDATE_INT);
    $newStatus = $_POST["status"] ?? "";

    $allowedStatuses = ["New", "Current", "Final"];

    if ($eoiNumber && in_array($newStatus, $allowedStatuses, true)) {

        $sql = "UPDATE eoi SET status = ? WHERE EOInumber = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "si", $newStatus, $eoiNumber);

        if (mysqli_stmt_execute($stmt)) {

            $returnQuery = $_POST["return_query"] ?? "";

            // Only allow safe query-string characters
            $returnQuery = preg_replace('/[^a-zA-Z0-9_%=&+-]/', '', $returnQuery);

            mysqli_stmt_close($stmt);

            header("Location: manage.php?" . $returnQuery .
                ($returnQuery !== "" ? "&" : "") . "updated=1");
            exit;

        } else {
            $message = "Unable to update status.";
            mysqli_stmt_close($stmt);
        }

    } else {
        $message = "Invalid EOI number or status.";
    }
}

if (isset($_GET["updated"])) {
    $message = "EOI status updated successfully!";
}

// =====================================
// SEARCH APPLICANTS
// =====================================

$search = trim($_GET["search"] ?? "");
$mode = $_GET["mode"] ?? "both";

$firstTerm = "";
$lastTerm = "";

if ($search !== "") {

    if ($mode === "first") {
        $firstTerm = $search;
    } elseif ($mode === "last") {
        $lastTerm = $search;
    } else {
        $firstTerm = $search;
        $lastTerm = $search;
    }
}

$firstLike = "%" . $firstTerm . "%";
$lastLike = "%" . $lastTerm . "%";

// =====================================
// SORT FIELD
// =====================================

$allowedSortFields = [
    "EOInumber",
    "jobref",
    "firstname",
    "lastname",
    "dob",
    "status"
];

$sort = $_GET["sort"] ?? "EOInumber";

if (!in_array($sort, $allowedSortFields, true)) {
    $sort = "EOInumber";
}

$direction = strtoupper($_GET["direction"] ?? "ASC");

if (!in_array($direction, ["ASC", "DESC"], true)) {
    $direction = "ASC";
}

// =====================================
// LIST ALL EOIs
// =====================================

$sql = "SELECT * FROM eoi
        WHERE (? = '' OR firstname LIKE ?)
        AND (? = '' OR lastname LIKE ?)
        ORDER BY `$sort` $direction";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $firstTerm,
    $firstLike,
    $lastTerm,
    $lastLike
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

include 'header.inc';
include 'nav.inc';
?>

<main class="management-container">

    <h1>HR Management</h1>

    <p>Manage Expression of Interest (EOI) applications.</p>

    <?php if ($message !== ""): ?>
        <p class="success-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <!-- SEARCH APPLICANTS -->

    <section class="management-section">

        <h2>Search Applicants</h2>

        <form method="GET" action="manage.php">

            <input
                type="text"
                name="search"
                placeholder="Enter applicant name"
                value="<?php echo htmlspecialchars($search); ?>"
            >

            <select name="mode">

                <option value="first"
                    <?php echo $mode === "first" ? "selected" : ""; ?>>
                    First Name
                </option>

                <option value="last"
                    <?php echo $mode === "last" ? "selected" : ""; ?>>
                    Last Name
                </option>

                <option value="both"
                    <?php echo $mode === "both" ? "selected" : ""; ?>>
                    Both Names
                </option>

            </select>

            <button type="submit">Search</button>

            <a class="show-all-eoi" href="manage.php">Show All EOIs</a>

        </form>

    </section>

    <!-- EOI LIST -->

    <section class="management-section">

        <div class="management-results-sort">
            <div>
                <h2>EOI Applications</h2>

                <p>
                    Total results:
                    <strong><?php echo mysqli_num_rows($result); ?></strong>
                </p>
            </div>

            <form method="GET" action="manage.php">

                <input
                    type="hidden"
                    name="search"
                    value="<?php echo htmlspecialchars($search); ?>"
                >

                <input
                    type="hidden"
                    name="mode"
                    value="<?php echo htmlspecialchars($mode); ?>"
                >

                <label for="sort">Sort by:</label>

                <select name="sort" id="sort">

                    <?php foreach ($allowedSortFields as $field): ?>

                        <option value="<?php echo $field; ?>"
                            <?php echo $sort === $field ? "selected" : ""; ?>>

                            <?php echo htmlspecialchars($field); ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <select name="direction">

                    <option value="ASC"
                        <?php echo $direction === "ASC" ? "selected" : ""; ?>>
                        Ascending
                    </option>

                    <option value="DESC"
                        <?php echo $direction === "DESC" ? "selected" : ""; ?>>
                        Descending
                    </option>

                </select>

                <button type="submit">Sort</button>

            </form>
        </div>

        <div class="table-wrapper">

            <table class="eoi-table">

                <thead>
                    <tr>
                        <th>EOI Number</th>
                        <th>Job Reference</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Update Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (mysqli_num_rows($result) > 0): ?>

                        <?php while ($row = mysqli_fetch_assoc($result)): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($row["EOInumber"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["jobref"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["firstname"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["lastname"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["email"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["phone"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["status"]); ?>
                                </td>

                                <td>

                                    <form method="POST" action="manage.php">

                                        <input
                                            type="hidden"
                                            name="eoi_number"
                                            value="<?php echo (int)$row["EOInumber"]; ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="return_query"
                                            value="<?php echo htmlspecialchars(http_build_query($_GET)); ?>"
                                        >

                                        <select name="status">

                                            <?php
                                            $statuses = ["New", "Current", "Final"];

                                            foreach ($statuses as $status):
                                            ?>

                                                <option
                                                    value="<?php echo $status; ?>"
                                                    <?php echo $row["status"] === $status ? "selected" : ""; ?>
                                                >
                                                    <?php echo $status; ?>
                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                        <button
                                            type="submit"
                                            name="update_status"
                                        >
                                            Update
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8">
                                No EOI applications found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

<?php
mysqli_stmt_close($stmt);
include 'footer.inc';
?>
