<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "foodycam";

$conn = mysqli_connect($host, $username, $password, $database);
mysqli_set_charset($conn, 'utf8mb4');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
