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
:root{--fleet-ink:#192b39;--fleet-muted:#72818e;--fleet-paper:#f2f6f8;--fleet-line:#e1e9ed;--fleet-blue:#2d7892;--fleet-green:#2a8a73;--fleet-navy:#152d3a;--fleet-shadow:0 14px 36px rgba(21,45,58,.08)}*{box-sizing:border-box}body{margin:0;background:var(--fleet-paper);color:var(--fleet-ink);font:15px/1.55 Inter,Segoe UI,Arial,sans-serif}.sidebar{position:fixed;inset:0 auto 0 0;width:244px;height:100vh;background:var(--fleet-navy);color:#edf4f5;padding:25px 16px;display:flex;flex-direction:column;overflow:auto}.sidebar h2{font-size:20px;letter-spacing:-.5px;margin:2px 10px 26px}.sidebar a{display:flex;align-items:center;gap:10px;color:#d8e6e9;text-decoration:none;padding:11px 12px;margin:3px 0;border-radius:10px;font-size:14px}.sidebar a:first-of-type,.sidebar a:hover{background:#ffffff19;color:white}.sidebar a:last-of-type{margin-top:auto;color:#f0b7ab}.main{margin-left:244px;padding:36px clamp(20px,4vw,52px);max-width:1600px}.main>h2{font-size:clamp(27px,3vw,38px);letter-spacing:-1px;margin:0 0 3px}.main>p{color:var(--fleet-muted);margin:0 0 23px}.grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin:0 0 18px}.card{background:white;padding:19px 20px;border:1px solid var(--fleet-line);border-radius:16px;text-align:left;box-shadow:var(--fleet-shadow);color:var(--fleet-muted);font-size:13px;font-weight:650}.card h2{font-size:29px;color:var(--fleet-ink);margin:7px 0 0;letter-spacing:-.6px}.chart-box{margin-top:15px;background:white;padding:20px 22px;border:1px solid var(--fleet-line);border-radius:17px;box-shadow:var(--fleet-shadow)}.chart-box h3{font-size:16px;margin:0 0 16px}.chart-box canvas{max-height:300px}.main .grid:nth-of-type(2) .card{padding:15px 18px}.main .grid:nth-of-type(2) .card h2{font-size:24px}@media(max-width:1100px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:720px){.sidebar{position:sticky;inset:0 0 auto;width:100%;height:auto;padding:11px 12px;display:block;z-index:3}.sidebar h2{font-size:17px;margin:0 3px 8px}.sidebar a{display:inline-flex;white-space:nowrap;padding:8px 9px;margin:0;font-size:12px}.main{margin:0;padding:22px 15px}.main>h2{font-size:28px}.grid{gap:9px}.card{padding:14px}.card h2{font-size:23px}.chart-box{padding:16px;margin-top:11px}}
</style>


<link rel="stylesheet" href="../assets/css/app-theme.css">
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

<h2>Operations overview</h2>
<p>Fleet, driver and trip activity at a glance.</p>

<!-- STATS -->
<div class="grid">

<div class="card">VEHICLES <h2><?= $v ?></h2></div>
<div class="card">DRIVERS <h2><?= $d ?></h2></div>
<div class="card">TRIPS <h2><?= $t ?></h2></div>
<div class="card">FUEL RECORDS <h2><?= $f ?></h2></div>

</div>

<!-- STATUS -->
<div class="grid">

<div class="card">PENDING <h2><?= $p ?></h2></div>
<div class="card">IN PROGRESS <h2><?= $o ?></h2></div>
<div class="card">COMPLETED <h2><?= $cDone ?></h2></div>
<div class="card">MAINTENANCE <h2><?= $m ?></h2></div>

</div>

<!-- ANALYTICS CHART -->
<div class="chart-box">
<h3>System Analytics</h3>
<canvas id="chart"></canvas>
</div>

<!-- REVENUE CHART -->
<div class="chart-box">
<h3>Fuel spend by day</h3>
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
            label: 'Fuel spend',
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



