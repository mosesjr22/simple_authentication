<?php
require_once "config.php";

$message = "";

if (isset($_POST['register'])) {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (fullname, email, password)
            VALUES ('$fullname', '$email', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        $message = "Registration successful!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
<div class="container">
    <form class="form-box" action="register.php" method="POST">
        <h2 style="text-align: center; color: #ec0d0d;"><b>WELCOME TO SIMPLE AUTHENTICATION SYSTEM</b></h2>

        <h3 style="text-align: center; color: #0dec3d;"><b>CREATE ACCOUNT</b></h3>

        <?php if($message != ""): ?>
            <p style="color: green; text-align:center;">
                <?php echo $message; ?>
            </p>
        <?php endif; ?>

        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="fullname" placeholder="Enter your full name" required>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>
        </div>

        <button type="submit" name="register">Register</button>

        <p class="login-text">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </form>
</div>

</body>
</html>