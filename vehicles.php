<?php
session_start();
require_once "config/database.php";

/* SECURITY */
if (!isset($_SESSION['role'])) {
    header("Location: auth/login.php");
    exit();
}

/* ADD VEHICLE */
if (isset($_POST['add'])) {
    $plate = $_POST['plate_number'];
    $model = $_POST['model'];
    $status = $_POST['status'];

    mysqli_query($conn, "
        INSERT INTO vehicles (plate_number, model, status)
        VALUES ('$plate', '$model', '$status')
    ");

    header("Location: vehicles.php");
    exit();
}

/* DELETE VEHICLE */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    mysqli_query($conn, "
        DELETE FROM vehicles WHERE vehicle_id=$id
    ");

    header("Location: vehicles.php");
    exit();
}

/* FETCH */
$result = mysqli_query($conn, "
    SELECT * FROM vehicles ORDER BY vehicle_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Vehicles</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f4f6f9;
}

/* SIDEBAR */
.sidebar {
    width: 220px;
    height: 100vh;
    position: fixed;
    background: #111827;
    color: white;
    padding: 20px;
}

.sidebar a {
    display: block;
    color: white;
    padding: 10px;
    text-decoration: none;
}

.sidebar a:hover {
    background: #2563eb;
}

/* MAIN */
.main {
    margin-left: 240px;
    padding: 20px;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: left;
}

.add-box {
    background: white;
    padding: 15px;
    margin-bottom: 15px;
}

input, select {
    padding: 8px;
    margin-right: 5px;
}

button {
    padding: 8px 12px;
    background: #2563eb;
    color: white;
    border: none;
    cursor: pointer;
}
</style>


<link rel="stylesheet" href="assets/css/app-theme.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🚛 SmartFleet</h2>

    <a href="index.php">Dashboard</a>
    <a href="vehicles.php">Vehicles</a>
    <a href="drivers.php">Drivers</a>
    <a href="trips.php">Trips</a>
    <a href="fuel.php">Fuel</a>
    <a href="maintenance.php">Maintenance</a>
    <a href="auth/logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

<h2>🚗 Vehicles Module</h2>

<!-- ADD FORM -->
<div class="add-box">
<form method="POST">

    <input type="text" name="plate_number" placeholder="Plate Number" required>

    <input type="text" name="model" placeholder="Model" required>

    <select name="status">
        <option>Active</option>
        <option>Inactive</option>
    </select>

    <button type="submit" name="add">Add Vehicle</button>
</form>
</div>

<!-- TABLE -->
<table>

<tr>
    <th>ID</th>
    <th>Plate Number</th>
    <th>Model</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?= $row['vehicle_id'] ?></td>
    <td><?= $row['plate_number'] ?></td>
    <td><?= $row['model'] ?></td>
    <td><?= $row['status'] ?></td>
    <td>
        <a href="vehicles.php?delete=<?= $row['vehicle_id'] ?>" style="color:red;">
            Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>

