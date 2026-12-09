<?php
require_once "config/database.php";

$id = $_GET['id'];

mysqli_query($conn,"
UPDATE maintenance 
SET status='Completed'
WHERE maintenance_id=$id
");

header("Location: maintenance.php");
exit();
?>