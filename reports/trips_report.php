<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION['role'])) {
    header("Location: ../auth/login.php");
    exit();
}

/* GET TRIPS */
$trips = mysqli_query($conn,"SELECT * FROM trips ORDER BY trip_id DESC");

/* STATS */
$totalTrips = mysqli_num_rows($trips);

/* reset pointer for reuse */
mysqli_data_seek($trips, 0);

$completed = 0;
$ongoing = 0;
$pending = 0;
$totalFuel = 0;
$totalScore = 0;

while($r = mysqli_fetch_assoc($trips)){
    if($r['status'] == 'Completed') $completed++;
    if($r['status'] == 'Ongoing') $ongoing++;
    if($r['status'] == 'Pending') $pending++;

    $totalFuel += $r['fuel_cost'] ?? 0;
    $totalScore += $r['performance_score'] ?? 0;
}

$avgScore = $totalTrips ? round($totalScore / $totalTrips) : 0;

/* reset again for table */
mysqli_data_seek($trips, 0);
?>

<!DOCTYPE html>
<html>
<head>
<title>Trips Report</title>

<style>
body{
    font-family:Arial;
    margin:0;
    background:#f4f6f9;
}

.container{padding:20px;}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.btn{
    padding:8px 12px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:5px;
    border:none;
    cursor:pointer;
}

.summary{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:10px;
    margin:15px 0;
}

.box{
    background:#111827;
    color:white;
    padding:15px;
    border-radius:10px;
    text-align:center;
}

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

.status{
    padding:4px 8px;
    border-radius:5px;
    color:white;
    font-size:12px;
}

@media print{
    .btn{display:none;}
}
</style>


<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body>

<div class="container">

<!-- HEADER -->
<div class="header">
<h2>🚛 Trips Report</h2>

<div>
<a class="btn" href="../admin/dashboard.php">Back</a>
<button class="btn" onclick="window.print()">Print</button>
</div>
</div>

<!-- SUMMARY -->
<div class="summary">

<div class="box">
Total Trips<br><h2><?= $totalTrips ?></h2>
</div>

<div class="box">
Completed<br><h2><?= $completed ?></h2>
</div>

<div class="box">
Ongoing<br><h2><?= $ongoing ?></h2>
</div>

<div class="box">
Pending<br><h2><?= $pending ?></h2>
</div>

<div class="box">
Fuel Cost<br><h2><?= $totalFuel ?></h2>
</div>

<div class="box">
Avg Score<br><h2><?= $avgScore ?>/100</h2>
</div>

</div>

<!-- TABLE -->
<table>

<tr>
<th>#</th>
<th>Vehicle</th>
<th>Driver</th>
<th>Destination</th>
<th>Status</th>
<th>Fuel</th>
<th>Score</th>
<th>Start</th>
<th>End</th>
</tr>

<?php
$i = 1;
while($t = mysqli_fetch_assoc($trips)) {

$status = strtolower($t['status']);

if($status == 'completed') $color = '#10b981';
elseif($status == 'ongoing') $color = '#2563eb';
else $color = '#f59e0b';
?>

<tr>
<td><?= $i++ ?></td>
<td><?= $t['vehicle'] ?></td>
<td><?= $t['driver'] ?></td>
<td><?= $t['destination'] ?></td>

<td>
<span class="status" style="background:<?= $color ?>">
<?= ucfirst($t['status']) ?>
</span>
</td>

<td><?= $t['fuel_cost'] ?? 0 ?></td>
<td><?= $t['performance_score'] ?? 0 ?></td>
<td><?= $t['start_time'] ?? '-' ?></td>
<td><?= $t['end_time'] ?? '-' ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>
