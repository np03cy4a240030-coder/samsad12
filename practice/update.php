<?php
include 'db.php';

$id    = $_POST['id'];
$name  = $_POST['name'];
$age   = $_POST['age'];
$grade = $_POST['grade'];

mysqli_query($conn,
    "UPDATE students
     SET name='$name', age=$age, grade=$grade
     WHERE id=$id"
);

header("Location: index.php");
?>
