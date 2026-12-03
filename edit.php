<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM student WHERE id = $id";
$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Student Information</h1>

<form method="POST" action="update.php">

    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    Student Name:
    <input type="text" name="student_name"
    value="<?php echo $row['student_name']; ?>"><br><br>

    Student ID:
    <input type="text" name="student_id"
    value="<?php echo $row['Student_id']; ?>"><br><br>

    Department:
    <input type="text" name="department"
    value="<?php echo $row['Department']; ?>"><br><br>

    Email:
    <input type="email" name="email"
    value="<?php echo $row['email']; ?>"><br><br>

    <button type="submit" name="update">Update Student</button>

</form>

</body>
</html>