<?php
include 'db.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="post" action="update.php">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    Name: <input type="text" name="name" value="<?= $row['name'] ?>" required><br><br>
    Age: <input type="number" name="age" value="<?= $row['age'] ?>" required><br><br>
    Grade: <input type="number" name="grade" value="<?= $row['grade'] ?>" required><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
