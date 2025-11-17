<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM crud WHERE id=$id");
$user = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $conn->query("UPDATE crud SET name='$name', email='$email' WHERE id=$id");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit</title>
  <link rel="stylesheet" href="update.css";>
</head>
<body>
  <div class="container">
    <h2>Edit User</h2>
    <form method="POST">
      <div class="input-container">
      <input type="text" name="name" placeholder="Name:" value="<?= $user['name']  ?>" required><br><br>

      <div class="input-container">
      <input type="email" name="email" placeholder="Email:" value="<?= $user['email'] ?>" required><br><br>

      <button type="submit" name="update" class="btn">Update</button><br><br>
      <a href="index.php">Cancel</a>
    </form>
  </div>

</body>
</html>