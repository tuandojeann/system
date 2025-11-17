<?php
session_start();

header("Expires: Thu, 01 Jan 1970 00:00:00 GMT");
header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Lists</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>Student List</h2>

    <div class="top-bar">
        <a href="create.php" class="add-btn">+ Add student</a>
    </div>

    <div class="table-container">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>

            <?php
            $result = $conn->query("SELECT * FROM crud");
            while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['course'] ?></td>
                <td>
                    <a href="update.php?id=<?= $row['id'] ?>" class="action-btn edit">Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="action-btn delete" onclick="return confirm('delete this student')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

<script>
window.addEventListener("pageshow", function(event) {
    if (event.persisted) {
        window.location.replace("login.php");
    }
});

history.pushState(null, null, location.href);
window.addEventListener("popstate", function () {
    window.location.replace("login.php");
});
</script>

</body>
</html>
