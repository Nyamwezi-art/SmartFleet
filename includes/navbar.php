<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>

<style>
.navbar {
    background: #222;
    padding: 12px;
    color: white;
}

.navbar a {
    color: white;
    margin-right: 15px;
    text-decoration: none;
    font-weight: bold;
}

.navbar a:hover {
    color: #00c3ff;
}
</style>

<div class="navbar">
    🚛 SmartFleet02 |

    <a href="/SmartFleet02/admin/dashboard.php">Dashboard</a>
    <a href="/SmartFleet02/vehicles.php">Vehicles</a>
    <a href="/SmartFleet02/drivers.php">Drivers</a>
    <a href="/SmartFleet02/trips.php">Trips</a>
    <a href="/SmartFleet02/fuel.php">Fuel</a>
    <a href="/SmartFleet02/auth/logout.php">Logout</a>
</div>