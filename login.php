<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<div class="container">
    <h1>Login</h1>

    <form action="login.php" method="post">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

        <p class="switch">
            Don’t have an account?
            <a href="index.php">Register</a>
        </p>
    </form>
</div>

<script src="index.js"></script>
</body>
</html>

<
<?php
require "data.php"; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        echo "<p style='color:red'>Passwords do not match!</p>";
        exit;
    }

    $sql = "INSERT INTO users (username, email, password) 
            VALUES ('$username', '$email', '$password')";

    $result = $conn->query($sql);

    if ($result) {
        echo "<p style='color:green'>Registration successful!</p>";
    } else {
        echo "<p style='color:red'>Insert failed: " . $conn->error . "</p>";
    }
}
?>