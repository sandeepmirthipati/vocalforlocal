<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "localforvocal"; // Double check this matches exactly!

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

