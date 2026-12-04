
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
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// =====================================
// DELETE EOIs BY JOB REFERENCE
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["delete_eoi"])) {

    $jobref = trim($_POST["delete_jobref"] ?? "");

    if (!hash_equals(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? ""
    )) {
        $message = "Invalid security token.";

    } elseif (!preg_match('/^[A-Za-z0-9]{5}$/', $jobref)) {
        $message = "Invalid job reference number.";

    } else {
        $deleteSql = "DELETE FROM eoi WHERE jobref = ?";

        $deleteStmt = mysqli_prepare($conn, $deleteSql);

        mysqli_stmt_bind_param($deleteStmt, "s", $jobref);
        mysqli_stmt_execute($deleteStmt);

        $deletedCount = mysqli_stmt_affected_rows($deleteStmt);

        mysqli_stmt_close($deleteStmt);

        if ($deletedCount > 0) {
            $message = "$deletedCount EOI application(s) deleted successfully.";
        } else {
            $message = "No EOI applications found for this job reference.";
        }
    }
}

// =====================================
// UPDATE EOI STATUS
// =====================================

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_status"])) {

    if (!hash_equals(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? ""
    )) {
        http_response_code(403);
        exit("Invalid security token.");
    }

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

$allowedModes = ["first", "last", "both", "jobref"];

if(!in_array($mode, $allowedModes, true)) {
    $mode = "both";
}

$search = preg_replace('/\s+/', ' ', $search);
$searchLike = "%" . $search . "%";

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

$sql = "SELECT * FROM eoi";

if ($search !== "") {
    switch ($mode) {
        case "first":
            $sql .= " WHERE firstname LIKE ?";
            break;

        case "last":
            $sql .= " WHERE lastname LIKE ?";
            break;

        case "jobref":
            $sql .= " WHERE jobref = ?";
            break;

        default:
            $sql .= " WHERE (
                firstname LIKE ?
                OR lastname LIKE ?
                OR CONCAT(firstname, ' ', lastname) LIKE ?
                OR CONCAT(lastname, ' ', firstname) LIKE ?
            )";
            break;
    }
}

$sql .= " ORDER BY `$sort` $direction";

$stmt = mysqli_prepare($conn, $sql);

if ($search !== "") {
    if ($mode === "both") {
        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $searchLike,
            $searchLike,
            $searchLike,
            $searchLike
        );
    } elseif ($mode === "jobref") {
        mysqli_stmt_bind_param($stmt, "s", $search);
    } else {
        mysqli_stmt_bind_param($stmt, "s", $searchLike);
    }
}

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
                placeholder="Enter applicant name or job reference"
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

                <option value="jobref"
                    <?php echo $mode === "jobref" ? "selected" : ""; ?>>
                    Job Reference
                </option>

            </select>

            <button type="submit">Search</button>

            <a class="show-all-eoi" href="manage.php">Show All EOIs</a>

        </form>

    </section>

    <!-- DELETE EOIs -->

    <section class="management-section">

        <h2>Delete EOIs by Job Reference</h2>

        <form method="POST" action="manage.php"
            onsubmit="return confirm('Are you sure you want to delete all applications for this job reference?');">

            <input type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

            <input type="text"
                name="delete_jobref"
                placeholder="Enter job reference"
                maxlength="5"
                pattern="[A-Za-z0-9]{5}"
                required>

            <button type="submit" name="delete_eoi">
                Delete EOIs
            </button>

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
                        <th>Details</th>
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
                                    <details class="applicant-details">

                                        <summary>View Details</summary>

                                        <p><strong>Date of Birth:</strong>
                                            <?php echo htmlspecialchars(
                                                date("d/m/Y", strtotime($row["dob"]))
                                            ); ?>
                                        </p>

                                        <p><strong>Gender:</strong>
                                            <?php echo htmlspecialchars($row["gender"]); ?>
                                        </p>

                                        <p><strong>Address:</strong>
                                            <?php echo htmlspecialchars($row["address"]); ?>
                                        </p>

                                        <p><strong>Suburb:</strong>
                                            <?php echo htmlspecialchars($row["suburb"]); ?>
                                        </p>

                                        <p><strong>State:</strong>
                                            <?php echo htmlspecialchars($row["state"]); ?>
                                        </p>

                                        <p><strong>Postcode:</strong>
                                            <?php echo htmlspecialchars($row["postcode"]); ?>
                                        </p>

                                        <p><strong>Skills:</strong>
                                            <?php echo htmlspecialchars($row["skills"] ?? ""); ?>
                                        </p>

                                        <p><strong>Other Skills:</strong>
                                            <?php echo htmlspecialchars($row["otherskills"] ?? ""); ?>
                                        </p>

                                    </details>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row["status"]); ?>
                                </td>

                                <td>

                                    <form method="POST" action="manage.php">

                                        <input type="hidden"
                                            name="csrf_token"
                                            value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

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
                            <td colspan="9">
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
