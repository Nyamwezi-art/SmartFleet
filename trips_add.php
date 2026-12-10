<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['role'])) {
    header("Location: auth/login.php");
    exit();
}

/* SAVE TRIP */
if(isset($_POST['save'])){

    $vehicle = $_POST['vehicle'];
    $driver = $_POST['driver'];
    $destination = $_POST['destination'];

    mysqli_query($conn,"
        INSERT INTO trips(vehicle, driver, destination, status)
        VALUES('$vehicle','$driver','$destination','Pending')
    ");

    header("Location: trips.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Trip</title>

<style>
body{font-family:Arial;background:#f4f6f9;margin:0;padding:20px;}
.box{background:white;padding:20px;border-radius:10px;width:400px;}
input{width:100%;padding:10px;margin:8px 0;}
button{padding:10px;background:#2563eb;color:white;border:none;width:100%;border-radius:5px;}
a{display:inline-block;margin-bottom:10px;text-decoration:none;color:#2563eb;}
</style>

<link rel="stylesheet" href="assets/css/app-theme.css">
</head>

<body>

<a href="trips.php">← Back</a>

<div class="box">

<h2>➕ Add Trip</h2>

<form method="POST">

<input type="text" name="vehicle" placeholder="Vehicle" required>

<input type="text" name="driver" placeholder="Driver" required>

<input type="text" name="destination" placeholder="Destination" required>

<button name="save">Save Trip</button>

</form>

</div>

</body>
</html>
