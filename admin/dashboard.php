<?php
session_start();
require_once "../config/database.php";

if (!isset($_SESSION['role'])) {
    header("Location: ../auth/login.php");
    exit();
}

/* SAFE COUNTER */
function c($conn,$q){
    $r = mysqli_query($conn,$q);
    return $r ? mysqli_num_rows($r) : 0;
}

/* MAIN STATS */
$v = c($conn,"SELECT * FROM vehicles");
$d = c($conn,"SELECT * FROM drivers");
$t = c($conn,"SELECT * FROM trips");
$f = c($conn,"SELECT * FROM fuel");
$m = c($conn,"SELECT * FROM maintenance");

/* TRIP STATUS */
$p = c($conn,"SELECT * FROM trips WHERE status='Pending'");
$o = c($conn,"SELECT * FROM trips WHERE status='Ongoing'");
$cDone = c($conn,"SELECT * FROM trips WHERE status='Completed'");

/* REVENUE DATA (FROM TRIPS) */
$revQuery = mysqli_query($conn,"
SELECT DATE(start_time) as date, SUM(fuel_cost) as total
FROM trips
GROUP BY DATE(start_time)
ORDER BY DATE(start_time)
");

$labels = [];
$values = [];

while($r = mysqli_fetch_assoc($revQuery)){
    $labels[] = $r['date'];
    $values[] = $r['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>SmartFleet Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

/* SIDEBAR */
.sidebar{
    position:fixed;
    width:220px;
    height:100vh;
    background:#111827;
    color:white;
    padding:20px;
}

.sidebar h2{margin-bottom:20px;}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:10px;
    margin:5px 0;
    border-radius:6px;
}

.sidebar a:hover{background:#2563eb;}

/* MAIN */
.main{
    margin-left:240px;
    padding:20px;
}

/* CARDS */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:15px;
}

.card{
    background:white;
    padding:15px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

/* CHART */
.chart-box{
    margin-top:20px;
    background:white;
    padding:20px;
    border-radius:10px;
}
</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
<h2>🚛 SmartFleet</h2>

<a href="dashboard.php">Dashboard</a>
<a href="../vehicles.php">Vehicles</a>
<a href="../drivers.php">Drivers</a>
<a href="../trips.php">Trips</a>
<a href="../fuel.php">Fuel</a>
<a href="../maintenance.php">Maintenance</a>
<a href="../reports/trips_report.php">Reports</a>
<a href="../auth/logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h2>Dashboard Overview</h2>

<!-- STATS -->
<div class="grid">

<div class="card">🚗 Vehicles <h2><?= $v ?></h2></div>
<div class="card">🧑 Drivers <h2><?= $d ?></h2></div>
<div class="card">🚛 Trips <h2><?= $t ?></h2></div>
<div class="card">⛽ Fuel <h2><?= $f ?></h2></div>

</div>

<!-- STATUS -->
<div class="grid">

<div class="card">🟡 Pending <h2><?= $p ?></h2></div>
<div class="card">🔵 Ongoing <h2><?= $o ?></h2></div>
<div class="card">🟢 Completed <h2><?= $cDone ?></h2></div>
<div class="card">🛠 Maintenance <h2><?= $m ?></h2></div>

</div>

<!-- ANALYTICS CHART -->
<div class="chart-box">
<h3>System Analytics</h3>
<canvas id="chart"></canvas>
</div>

<!-- REVENUE CHART -->
<div class="chart-box">
<h3>💰 Revenue (Fuel Cost per Day)</h3>
<canvas id="revenue"></canvas>
</div>

</div>

<!-- CHART JS -->
<script>
/* MAIN OVERVIEW CHART */
new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: ['Vehicles','Drivers','Trips','Fuel','Maintenance'],
        datasets: [{
            label: 'SmartFleet Overview',
            data: [
                <?= $v ?>,
                <?= $d ?>,
                <?= $t ?>,
                <?= $f ?>,
                <?= $m ?>
            ],
            backgroundColor: ['#2563eb','#10b981','#f59e0b','#ef4444','#8b5cf6']
        }]
    }
});

/* REVENUE CHART */
new Chart(document.getElementById('revenue'), {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: 'Revenue',
            data: <?= json_encode($values) ?>,
            borderColor: '#10b981',
            fill: false,
            tension: 0.3
        }]
    }
});
</script>

</body>
</html>