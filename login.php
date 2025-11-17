<link rel="stylesheet" href="login.css";>
<?php

session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM form WHERE username='$username'");

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $username;
            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "Username not found!";
    }
}
?>

<form method="POST">
<div class="container">
    <h2>Login</h2>
    <input class="user" type="text" name="username" placeholder="Username:" required><br><br>
    <input class="pass" type="password" name="password" placeholder="Password:" required><br><br>
    <button class="login-btn" type="submit" name="login">Login</button>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<p>
    Don't have an account?  
    <a href="register.php" class="signup-btn">Sign Up</a>
</p>

</div>
</form>
