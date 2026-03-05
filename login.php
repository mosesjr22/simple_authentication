<?php
require_once "config.php";
session_start();

$message = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if email exists
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Invalid password!";
        }

    } else {
        $message = "Email not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <form class="form-box" action="login.php" method="POST">
        <h1 style="text-align: center; color: #ec0d0d;"><b>LOGIN</b></h1>

        <?php if($message != ""): ?>
            <p style="color: red; text-align:center;">
                <?php echo $message; ?>
            </p>
        <?php endif; ?>

        <div class="input-group">
            <label style="color: #0dec50;"><b>Email</b></label>
            <input type="email" name="email" required>
        </div>

        <div class="input-group">
            <label style="color: #0dec50;"><b>Password</b></label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="login">Login</button>

        <p class="login-text">
            Don't have account? <a href="register.php">Register</a>
        </p>
    </form>
</div>

</body>
</html>