<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "web-app database";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>