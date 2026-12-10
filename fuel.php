<?php
session_start();
require_once "config/database.php";

/* SECURITY */
if (!isset($_SESSION['role'])) {
    header("Location: auth/login.php");
    exit();
}

/* ADD FUEL RECORD */
if (isset($_POST['add'])) {
    $vehicle = $_POST['vehicle'];
    $litres = $_POST['litres'];
    $cost = $_POST['cost'];

    mysqli_query($conn, "
        INSERT INTO fuel (vehicle, litres, cost)
        VALUES ('$vehicle', '$litres', '$cost')
    ");

    header("Location: fuel.php");
    exit();
}

/* DELETE FUEL */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    mysqli_query($conn, "
        DELETE FROM fuel WHERE fuel_id=$id
    ");

    header("Location: fuel.php");
    exit();
}

/* FETCH FUEL */
$result = mysqli_query($conn, "
    SELECT * FROM fuel ORDER BY fuel_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Fuel Module</title>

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
}

.add-box {
    background: white;
    padding: 15px;
    margin-bottom: 15px;
}

input {
    padding: 8px;
    margin-right: 5px;
}

button {
    padding: 8px 12px;
    background: #ef4444;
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

<!-- MAIN -->
<div class="main">

<h2>⛽ Fuel Module</h2>

<!-- ADD FORM -->
<div class="add-box">
<form method="POST">

    <input type="text" name="vehicle" placeholder="Vehicle Plate" required>

    <input type="number" name="litres" placeholder="Litres" required>

    <input type="number" step="0.01" name="cost" placeholder="Cost" required>

    <button type="submit" name="add">Add Fuel</button>

</form>
</div>

<!-- TABLE -->
<table>

<tr>
    <th>ID</th>
    <th>Vehicle</th>
    <th>Litres</th>
    <th>Cost</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?= $row['fuel_id'] ?></td>
    <td><?= $row['vehicle'] ?></td>
    <td><?= $row['litres'] ?></td>
    <td><?= $row['cost'] ?></td>

    <td>
        <a href="fuel.php?delete=<?= $row['fuel_id'] ?>" style="color:red;">
            Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>

