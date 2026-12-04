<?php
$host = "localhost";
$user = "root";
$databasePwd = "";
$sql_db = "project2";

try {
    
    $conn = mysqli_connect($host, $user, $databasePwd, $sql_db);

} catch (mysqli_sql_exception $error) { 
    error_log($error->getMessage());
    $conn = NULL;
}
