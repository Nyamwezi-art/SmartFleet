<?php
session_start();
require_once "config/database.php";

/* ADD MAINTENANCE */
if(isset($_POST['save'])){
    $vehicle = $_POST['vehicle'];
    $description = $_POST['description'];

    mysqli_query($conn,"
        INSERT INTO maintenance(vehicle, description, status)
        VALUES('$vehicle','$description','In Progress')
    ");

    header("Location: maintenance.php");
    exit();
}

/* FETCH DATA */
$records = mysqli_query($conn,"SELECT * FROM maintenance ORDER BY maintenance_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Maintenance</title>

<style>
body{font-family:Arial;background:#f4f6f9;margin:0;padding:20px;}

/* FORM */
.form-box{
    background:white;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

input{
    padding:8px;
    margin:5px;
}

button{
    padding:8px 12px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:5px;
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

.btn{
    padding:5px 10px;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.done{background:#10b981;}
</style>


<link rel="stylesheet" href="assets/css/app-theme.css">
</head>

<body>

<h2>🛠 Maintenance</h2>

<!-- ADD FORM -->
<div class="form-box">

<h3>Add Maintenance</h3>

<form method="POST">

<input type="text" name="vehicle" placeholder="Vehicle" required>
<input type="text" name="description" placeholder="Description" required>

<button name="save">Add</button>

</form>

</div>

<!-- TABLE -->
<table>

<tr>
<th>ID</th>
<th>Vehicle</th>
<th>Description</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($m = mysqli_fetch_assoc($records)) { ?>

<tr>
<td><?= $m['maintenance_id'] ?></td>
<td><?= $m['vehicle'] ?></td>
<td><?= $m['description'] ?></td>

<td>
<?= $m['status'] == 'Completed' 
    ? "<span style='color:green;'>Completed</span>" 
    : "<span style='color:orange;'>In Progress</span>" ?>
</td>

<td>

<?php if($m['status'] != 'Completed') { ?>
<a class="btn done" href="complete_maintenance.php?id=<?= $m['maintenance_id'] ?>">
Mark Done
</a>
<?php } else { ?>
✔ Done
<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>
