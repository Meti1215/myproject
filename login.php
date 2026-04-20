<?php
session_start();
require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // check if credentials are provided
    if (empty($username) || empty($password)) {
        $message = "<div class='alert alert-danger'>username or password is no correct</div>";
    } else {
        $sql = "SELECT id, username, password FROM users WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Password is correct, start session
            $_SESSION['loggedin'] = true;
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            // "if it is correct the login succesfully"
            $message = "<div class='alert alert-success'>login succesfully</div>";
            
            // Redirect to welcome page after 2 seconds
            header("refresh:2;url=welcome.php");
        } else {
            // "if either password or username is not correct to say username or password is no correct"
            $message = "<div class='alert alert-danger'>username or password is no correct</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container login-container">
        <h2>Login Form</h2>

        <?php if(!empty($message)) echo $message; ?>

        <form action="login.php" method="POST">
            <div class="form-group" style="margin-bottom: 15px;">
                <label for="username"><strong>Username:</strong></label>
                <input type="text" id="username" name="username">
            </div>
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="password"><strong>Password:</strong></label>
                <input type="password" id="password" name="password">
            </div>

            <div class="buttons">
                <button type="submit" class="btn-primary">Login</button>
                <button type="reset" class="btn-danger">Clear</button>
            </div>
            
            <a href="register.php" class="create-account">Create New Account</a>
        </form>
    </div>
</body>
</html>
