<?php
include 'db.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $sql = "DELETE FROM student WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo "Student Deleted Successfully!";
        echo "<br><a href='/studentregistration/students.php'>Back to Students</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>