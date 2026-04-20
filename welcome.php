<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container login-container" style="text-align: center;">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p style="margin-bottom: 20px;">You have successfully logged in.</p>
        <div class="buttons">
            <a href="logout.php" class="btn-danger" style="text-decoration: none;">Logout</a>
        </div>
    </div>
</body>
</html>
