<?php
// change_password.php
session_start();
require 'db.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = $_POST['new_password'];
    
    // Hash the new password securely
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    // Update the database (assuming there is only one admin user)
    $stmt = $pdo->prepare("UPDATE admin_users SET password_hash = ?");
    if ($stmt->execute([$hashed_password])) {
        $message = "Password updated successfully! Next time you log in, use the new password.";
    } else {
        $message = "Error updating password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password - Khayal Gali</title>
    <style>
        body { background-color: #F4ECD8; color: #2B2B2B; font-family: 'Courier Prime', monospace; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { border: 1px solid #555; padding: 40px; background: #FAF6EE; box-shadow: 5px 5px 0px #2B2B2B; max-width: 400px; width: 100%; }
        input { display: block; width: 100%; margin-bottom: 20px; padding: 10px; font-family: 'Courier Prime', monospace; background: transparent; border: 1px solid #888; box-sizing: border-box; }
        button { background: #2B2B2B; color: #F4ECD8; padding: 10px 20px; border: none; font-family: 'Courier Prime', monospace; cursor: pointer; width: 100%; }
        .message { color: green; margin-bottom: 20px; font-weight: bold; }
        a { color: #2B2B2B; display: block; margin-top: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Change Password</h2>
        <?php if ($message): ?><p class="message"><?= $message ?></p><?php endif; ?>
        <form method="POST">
            <input type="password" name="new_password" placeholder="Enter New Password" required minlength="6">
            <button type="submit">Update Password</button>
        </form>
        <a href="dashboard.php">&larr; Back to Writer's Desk</a>
    </div>
</body>
</html>