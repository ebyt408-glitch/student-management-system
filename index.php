<?php
include 'db.php';

// Total students
$sql = "SELECT COUNT(*) AS total FROM student";
$result = mysqli_query($conn, $sql);

$total_students = 0;

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $total_students = $row['total'];
}

// Total IT students
$sql2 = "SELECT COUNT(*) AS total_it
         FROM student
         WHERE department = ?";

$stmt = mysqli_prepare($conn, $sql2);

$total_it = 0;

if ($stmt) {
    $department = "Information Technology";

    mysqli_stmt_bind_param($stmt, "s", $department);
    mysqli_stmt_execute($stmt);

    $result2 = mysqli_stmt_get_result($stmt);
    $row2 = mysqli_fetch_assoc($result2);

    $total_it = $row2['total_it'];

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ambo University Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>AMBO UNIVERSITY</h1>
    <p>Student Management System</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="register.php">Register Student</a>
    <a href="view_students.php">View Students</a>
    <a href="search.php">Search Student</a>
    <a href="login.php">Admin Login</a>
</nav>

<main>

    <h2>Welcome to Ambo University</h2>

    <p>
        Welcome to our Student Registration System.
        Manage student information easily and efficiently.
    </p>

    <div class="dashboard">

        <div class="dashboard-card">
            <h3>Register Student</h3>
            <p>Add new student information.</p>
            <a href="register.php">Register Now</a>
        </div>

        <div class="dashboard-card">
            <h3>View Students</h3>
            <p>See registered student information.</p>
            <a href="view_students.php">View Now</a>
        </div>

        <div class="dashboard-card">
            <h3>Search Student</h3>
            <p>Find student by name or ID.</p>
            <a href="search.php">Search Now</a>
        </div>

        <div class="dashboard-card">
            <h3>Total Students</h3>
            <h2><?php echo $total_students; ?></h2>
            <p>Registered Students</p>
        </div>

        <div class="dashboard-card">
            <h3>Information Technology</h3>
            <h2><?php echo $total_it; ?></h2>
            <p>IT Students</p>
        </div>

    </div>

</main>

<footer>
    <p>© 2026 Ambo University | Student Management System</p>
</footer>

</body>
</html>