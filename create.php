<?php include 'db.php'; ?>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $conn->query("INSERT INTO crud( name, email, course) VALUES ('$name', '$email', '$course')");
    header("location: index.php");
    
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="create.css";>
</head>
<body>
    <div class="form-container">
        <h2>Add Student</h2>
        <form method="post">
            <label></label>
            <input type="text" placeholder="Name:" name="name" required>

            <label></label>
            <input type="text" placeholder="Email: "name="email" required>

            <label></label>
            <input type="text" placeholder="Course:" name="course" required>

            <button type="submit">Save</button>
        </form>
         <a href="index.php" class="back-link">Back</a>
</div>
       
</body>
</html>