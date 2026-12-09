<?php

$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "smartfleet02";

$conn = mysqli_connect($host, $user, $password, $database, 3308);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>
