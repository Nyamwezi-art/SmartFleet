<?php
require_once "config/database.php";

$id = $_GET['id'];

/* get trip */
$trip = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM trips WHERE trip_id=$id
"));

$start = $trip['start_time'];
$end = date('Y-m-d H:i:s');

/* duration in hours */
$duration = (strtotime($end) - strtotime($start)) / 3600;

/* simple fuel cost logic (demo) */
$fuel_cost = $duration * 120; // 120 per hour (example)

/* performance score (simple logic) */
$score = 100;
if($duration > 5) $score -= 10;
if($fuel_cost > 500) $score -= 10;

mysqli_query($conn,"
UPDATE trips 
SET status='Completed',
end_time='$end',
fuel_cost='$fuel_cost',
performance_score='$score'
WHERE trip_id=$id
");

header("Location: trips.php");
exit();
?>