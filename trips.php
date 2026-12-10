<?php
session_start();
require_once "config/database.php";

$trips = mysqli_query($conn,"SELECT * FROM trips ORDER BY trip_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Trips</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    margin:0;
}

.container{
    padding:20px;
}

/* TOP BAR */
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th,td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

th{
    background:#111827;
    color:white;
}

/* BUTTONS */
.btn{
    padding:5px 10px;
    text-decoration:none;
    color:white;
    border-radius:5px;
    font-size:12px;
    margin:2px;
    display:inline-block;
}

.start{background:#2563eb;}
.end{background:#10b981;}
.add{background:#111827;padding:8px 12px;font-size:14px;}

.pending{color:#f59e0b;font-weight:bold;}
.ongoing{color:#2563eb;font-weight:bold;}
.completed{color:#10b981;font-weight:bold;}
</style>


<link rel="stylesheet" href="assets/css/app-theme.css">
</head>

<body>

<div class="container">

<!-- HEADER -->
<div class="top-bar">

<h2>🚛 Trips Management</h2>

<!-- ADD TRIP BUTTON -->
<a href="trips_add.php" class="btn add">➕ Add Trip</a>

</div>

<!-- TABLE -->
<table>

<tr>
<th>ID</th>
<th>Vehicle</th>
<th>Driver</th>
<th>Destination</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($t = mysqli_fetch_assoc($trips)) { ?>

<tr>
<td><?= $t['trip_id'] ?></td>
<td><?= $t['vehicle'] ?></td>
<td><?= $t['driver'] ?></td>
<td><?= $t['destination'] ?></td>

<td>
<?php
if($t['status']=='Pending') echo "<span class='pending'>Pending</span>";
elseif($t['status']=='Ongoing') echo "<span class='ongoing'>Ongoing</span>";
else echo "<span class='completed'>Completed</span>";
?>
</td>

<td>

<?php if($t['status']=='Pending') { ?>
    <a class="btn start" href="start_trip.php?id=<?= $t['trip_id'] ?>">Start</a>
<?php } ?>

<?php if($t['status']=='Ongoing') { ?>
    <a class="btn end" href="end_trip.php?id=<?= $t['trip_id'] ?>">End</a>
<?php } ?>

<?php if($t['status']=='Completed') { ?>
    ✔ Done
<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>
