<?php
require "data.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $message = "<p style='color:red'>Passwords do not match!</p>";
    } else {
        $sql = "INSERT INTO users (username, email, password)
                VALUES ('$username', '$email', '$password')";

        if ($conn->query($sql)) {
            $message = "<p style='color:green'>Registration successful!</p>";
        } else {
            $message = "<p style='color:red'>Insert failed: ".$conn->error."</p>";
        }
    }
}

$users = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Register</title>
</head>
<body>

<div class="container">
    <h1>Register</h1>

    <?php if (isset($message)) echo $message; ?>

    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Register</button>

        <p class="switch">
            Already have an account?
            <a href="login.php">Login</a>
        </p>
    </form>

</div>
<div class="stdtable">
    <hr>
    <h2>Registered Users</h2>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Password</th>
        </tr>

        <?php
        if ($users && $users->num_rows > 0) {
            while ($row = $users->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['username']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['password']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No users found</td></tr>";
        }
        ?>
    </table>
    </div>
    <script src="index.js"></script>
</body>
   
</html>
