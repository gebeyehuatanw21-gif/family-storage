<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "family_storage";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed!");
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>