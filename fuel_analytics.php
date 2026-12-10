<?php
require_once "config/database.php";

$data = mysqli_query($conn,"
SELECT destination, SUM(fuel_cost) as total
FROM trips
GROUP BY destination
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Fuel Analytics</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link rel="stylesheet" href="assets/css/app-theme.css">
</head>

<body>

<h2>⛽ Fuel Analytics</h2>

<canvas id="chart"></canvas>

<?php
$labels = [];
$values = [];

while($r = mysqli_fetch_assoc($data)){
    $labels[] = $r['destination'];
    $values[] = $r['total'];
}
?>

<script>
new Chart(document.getElementById('chart'),{
    type:'bar',
    data:{
        labels: <?= json_encode($labels) ?>,
        datasets:[{
            label:'Fuel Cost',
            data: <?= json_encode($values) ?>,
            backgroundColor:'#ef4444'
        }]
    }
});
</script>

</body>
</html>
