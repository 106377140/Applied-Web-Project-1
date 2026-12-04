<!-- header -->
<?php 
$pageTitle = "Management";
$currentPage = "manage.php";

require_once 'auth.php';
if (!isLoggedIn()) {
    header("Location: login.php");
}

include 'header.inc'; 


include 'nav.inc';
?>

</head>

<main>

</main>

<?php include 'footer.inc'; ?>