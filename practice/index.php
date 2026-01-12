<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
   <link rel="stylesheet" href="style.css">

</head>
<body>

<h2>Add Student</h2>
<form method="post" action="add.php">
    Name: <input type="text" name="name" required>
    Age: <input type="number" name="age" required>
    Grade: <input type="number" name="grade" required>
    <button type="submit">Add</button>
</form>

<h2>Student List</h2>
<table>
<tr>
    <th>ID</th><th>Name</th><th>Age</th><th>Grade</th><th>Actions</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM students");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['age']}</td>
        <td>{$row['grade']}</td>
        <td>
            <a href='edit.php?id={$row['id']}'>Edit</a> |
            <a href='delete.php?id={$row['id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

</body>
</html>
