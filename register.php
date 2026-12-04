<?php
include 'db.php';

$message = "";

if (isset($_POST['register'])) {

    $student_name = trim($_POST['student_name']);
    $student_id = trim($_POST['student_id']);
    $department = trim($_POST['department']);
    $email = trim($_POST['email']);

    $sql = "INSERT INTO student
            (student_name, student_id, department, email)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $student_name,
            $student_id,
            $department,
            $email
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = "Student Registered Successfully!";
        } else {
            $message = "Registration Failed: " . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "SQL Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration - Ambo University</title>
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
</nav>

<main class="register-main">

    <div class="register-container">

        <h2>Student Registration Form</h2>
        <p>Enter Student Information Below</p>

        <?php if ($message != "") { ?>
            <p class="success-message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <form method="POST">

            <label>Student Name</label>
            <input type="text" name="student_name"
                   placeholder="Enter student name" required>

            <label>Student ID</label>
            <input type="text" name="student_id"
                   placeholder="Enter student ID" required>

            <label>Department</label>
            <input type="text" name="department"
                   placeholder="Enter department" required>

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter email address" required>

            <button type="submit" name="register">
                Register Student
            </button>

        </form>

        <a class="back-home" href="index.php">
            Back to Home
        </a>

    </div>

</main>

<footer>
    <p>© 2026 Ambo University | Student Management System</p>
</footer>

</body>
</html>