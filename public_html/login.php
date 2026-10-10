<?php
// login.php
session_start();
require 'db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['logged_in'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khayal Gali - Login</title>
    <style>
        /* Minimalist Vintage Login Styling */
        body { background-color: #F4ECD8; color: #2B2B2B; font-family: 'Courier Prime', monospace; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { border: 1px solid #555; padding: 40px; background: #FAF6EE; box-shadow: 5px 5px 0px #2B2B2B; }
        input { display: block; width: 100%; margin-bottom: 20px; padding: 10px; font-family: 'Courier Prime', monospace; background: transparent; border: 1px solid #888; }
        button { background: #2B2B2B; color: #F4ECD8; padding: 10px 20px; border: none; font-family: 'Courier Prime', monospace; cursor: pointer; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Writer's Desk</h2>
        <?php if ($error): ?><p style="color: red;"><?= $error ?></p><?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Unlock Journal</button>
        </form>
    </div>
</body>
</html>