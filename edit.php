<?php
include 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Student ID. Please select a student from the list.");
}

$id = (int) $_GET['id'];

$sql = "SELECT id, student_name, student_id, department, email
        FROM student WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare Error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Student not found.");
}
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

    <input type="hidden" name="id"
    value="<?php echo htmlspecialchars($row['id']); ?>">

    Student Name:
    <input type="text" name="student_name"
    value="<?php echo htmlspecialchars($row['student_name']); ?>"><br><br>

    Student ID:
    <input type="text" name="student_id"
    value="<?php echo htmlspecialchars($row['student_id']); ?>"><br><br>

    Department:
    <input type="text" name="department"
    value="<?php echo htmlspecialchars($row['department']); ?>"><br><br>

    Email:
    <input type="email" name="email"
    value="<?php echo htmlspecialchars($row['email']); ?>"><br><br>

    <button type="submit" name="update">Update Student</button>

</form>

</body>
</html>