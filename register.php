<?php
include 'db.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO form (username, password) VALUES ('$username', '$password')";

 if ($conn->query($sql) === TRUE) {
    header("Location: login.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
     <link rel="stylesheet" href="register.css";>
</head>

<body>

<div class="form-box">
    <h2>Create Account</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Enter username:" required><br>
        <input type="password" name="password" placeholder="Enter password:" required><br>
        <button type="submit" name="register">Sign Up</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

</body>
</html>
