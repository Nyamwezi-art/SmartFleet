<?php
session_start();

/* If user already logged in → go to dashboard */
if (isset($_SESSION['role'])) {

    if ($_SESSION['role'] == "admin") {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: dispatcher/dashboard.php");
    }
    exit();
}

/* Otherwise go to login */
header("Location: auth/login.php");
exit();
?>