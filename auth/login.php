<?php
session_start();
require_once __DIR__ . '/../config/database.php';
$error = '';

if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $stmt = $conn->prepare('SELECT user_id, username, password, role FROM users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    $stored = (string)($user['password'] ?? '');
    $verified = $user && (password_verify($password, $stored) || hash_equals($stored, $password));
    if ($verified) {
        if (!password_verify($password, $stored)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare('UPDATE users SET password = ? WHERE user_id = ?');
            $update->bind_param('si', $hash, $user['user_id']);
            $update->execute();
        }
        session_regenerate_id(true);
        $_SESSION['user'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        header('Location: ' . ($user['role'] === 'admin' ? '../admin/dashboard.php' : '../dispatcher/dashboard.php'));
        exit();
    }
    $error = 'Invalid username or password.';
}
?>

<!DOCTYPE html>
<html>
<head>
<title>SmartFleet Login</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: linear-gradient(135deg, #0f172a, #1e3a8a);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-box {
    background: white;
    padding: 35px;
    width: 320px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    text-align: center;
}

.login-box h2 {
    color: #1e3a8a;
    margin-bottom: 20px;
}

input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
}

button {
    width: 100%;
    padding: 10px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background: #1d4ed8;
}

.error {
    color: red;
    font-size: 14px;
    margin-top: 10px;
}
</style>


<link rel="stylesheet" href="../assets/css/app-theme.css">
</head>

<body>

<div class="login-box">

    <h2>🚛 SmartFleet System</h2>

    <form method="POST">

        <input type="text" name="username" placeholder="Email or username" required>
        <input type="password" name="password" placeholder="Password" required>

        <button name="login">Login</button>

    </form>

    <div class="error">
        <?php echo $error; ?>
    </div>

</div>

</body>
</html>


