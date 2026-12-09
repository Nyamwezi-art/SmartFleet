<?php
session_start();
require_once "../config/database.php";

if ($_SESSION['role'] != "dispatcher") {
    header("Location: ../auth/login.php");
    exit();
}

$trips = mysqli_query($conn,"SELECT * FROM trips WHERE status!='Completed'");
?>

<h2>🚛 Dispatcher Dashboard</h2>

<table border="1">
<tr>
<th>ID</th>
<th>Vehicle</th>
<th>Driver</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($t=mysqli_fetch_assoc($trips)){ ?>
<tr>
<td><?= $t['id'] ?></td>
<td><?= $t['vehicle'] ?></td>
<td><?= $t['driver'] ?></td>
<td><?= $t['status'] ?></td>
<td>

<?php if($t['status']=='Pending'){ ?>
<a href="../trips.php?start=<?= $t['id'] ?>">Start</a>
<?php } ?>

<?php if($t['status']=='Ongoing'){ ?>
<a href="../trips.php?end=<?= $t['id'] ?>">End</a>
<?php } ?>

</td>
</tr>
<?php } ?>

</table>

<a href="../auth/logout.php">Logout</a>