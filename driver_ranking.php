<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['role'])) {
    header("Location: auth/login.php");
    exit();
}

/* DRIVER PERFORMANCE = average trip score */
$query = mysqli_query($conn,"
SELECT driver,
COUNT(*) as trips,
AVG(performance_score) as avg_score,
SUM(fuel_cost) as fuel_used
FROM trips
GROUP BY driver
ORDER BY avg_score DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Driver Ranking</title>

<style>
body{font-family:Arial;background:#f4f6f9;margin:0;padding:20px;}
table{width:100%;border-collapse:collapse;background:white;}
th,td{border:1px solid #ddd;padding:10px;text-align:center;}
th{background:#111827;color:white;}
.badge{padding:5px 10px;border-radius:5px;color:white;}
</style>

<link rel="stylesheet" href="assets/css/app-theme.css">
</head>

<body>

<h2>🏆 Driver Performance Ranking</h2>

<table>
<tr>
<th>Rank</th>
<th>Driver</th>
<th>Trips</th>
<th>Avg Score</th>
<th>Fuel Used</th>
</tr>

<?php $i=1; while($d = mysqli_fetch_assoc($query)) { ?>

<tr>
<td><?= $i++ ?></td>
<td><?= $d['driver'] ?></td>
<td><?= $d['trips'] ?></td>
<td>
<span class="badge" style="background:<?= $d['avg_score']>=80?'#10b981':'#f59e0b' ?>">
<?= round($d['avg_score']) ?>/100
</span>
</td>
<td><?= $d['fuel_used'] ?></td>
</tr>

<?php } ?>

</table>

</body>
</html>
