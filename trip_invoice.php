<?php
require_once "config/database.php";

$id = $_GET['id'];

$t = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM trips WHERE trip_id=$id
"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Trip Invoice</title>

<style>
body{font-family:Arial;padding:30px;}
.box{border:1px solid #ddd;padding:20px;}
h2{text-align:center;}
.row{margin:10px 0;}
</style>

<link rel="stylesheet" href="assets/css/app-theme.css">
</head>

<body onload="window.print()">

<div class="box">

<h2>🚛 TRIP INVOICE</h2>

<div class="row"><b>Vehicle:</b> <?= $t['vehicle'] ?></div>
<div class="row"><b>Driver:</b> <?= $t['driver'] ?></div>
<div class="row"><b>Destination:</b> <?= $t['destination'] ?></div>
<div class="row"><b>Status:</b> <?= $t['status'] ?></div>

<hr>

<div class="row"><b>Start Time:</b> <?= $t['start_time'] ?></div>
<div class="row"><b>End Time:</b> <?= $t['end_time'] ?></div>

<div class="row"><b>Fuel Cost:</b> <?= $t['fuel_cost'] ?></div>
<div class="row"><b>Performance:</b> <?= $t['performance_score'] ?>/100</div>

</div>

</body>
</html>
