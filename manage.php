
<?php
$pageTitle = "Management";
$currentPage = "manage.php";

require_once 'auth.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

include 'header.inc';
include 'nav.inc';
?>

<main class="management-container">

    <h1>HR Management</h1>
    <p>Manage Expression of Interest (EOI) applications.</p>

</main>

<?php include 'footer.inc'; ?>
