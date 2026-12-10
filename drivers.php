<?php
session_start();
require_once "config/database.php";

/* SECURITY */
if (!isset($_SESSION['role'])) {
    header("Location: auth/login.php");
    exit();
}

/* ADD DRIVER */
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $license = $_POST['license'];
    $phone = $_POST['phone'];

    mysqli_query($conn, "
        INSERT INTO drivers (name, license, phone)
        VALUES ('$name', '$license', '$phone')
    ");

    header("Location: drivers.php");
    exit();
}

/* DELETE DRIVER */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    mysqli_query($conn, "
        DELETE FROM drivers WHERE driver_id=$id
    ");

    header("Location: drivers.php");
    exit();
}

/* FETCH DRIVERS */
$result = mysqli_query($conn, "
    SELECT * FROM drivers ORDER BY driver_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Drivers</title>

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
    background: #10b981;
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

<h2>🧑 Drivers Module</h2>

<!-- ADD FORM -->
<div class="add-box">
<form method="POST">

    <input type="text" name="name" placeholder="Driver Name" required>

    <input type="text" name="license" placeholder="License No" required>

    <input type="text" name="phone" placeholder="Phone" required>

    <button type="submit" name="add">Add Driver</button>

</form>
</div>

<!-- TABLE -->
<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>License</th>
    <th>Phone</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?= $row['driver_id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['license'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td>
        <a href="drivers.php?delete=<?= $row['driver_id'] ?>" style="color:red;">
            Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>

