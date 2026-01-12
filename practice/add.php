<?php
include 'db.php';

$name  = $_POST['name'];
$age   = $_POST['age'];
$grade = $_POST['grade'];

mysqli_query($conn,
    "INSERT INTO students (name, age, grade)
     VALUES ('$name', $age, $grade)"
);

header("Location: index.php");
?>
