<?php
include 'db.php';

if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $student_name = $_POST['student_name'];
    $student_id = $_POST['student_id'];
    $department = $_POST['department'];
    $email = $_POST['email'];

    $sql = "UPDATE student SET
        student_name = '$student_name',
        Student_id = '$student_id',
        Department = '$department',
        email = '$email'
        WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo "Student Updated Successfully!";
        echo "<br><a href='/studentregistration/students.php'>Back to Students</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>