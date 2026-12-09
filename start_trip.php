<?php
require_once "config/database.php";

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE trips 
SET status='Ongoing',
start_time = NOW()
WHERE trip_id=$id
");

header("Location: trips.php");
exit();
?>