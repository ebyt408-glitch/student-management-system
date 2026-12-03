<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: /studentregistration/login.php");
    exit();
}

include 'db.php';

$sql = "SELECT * FROM student";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Students - Ambo University</title>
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
    <a href="students.php">View Students</a>
    <a href="search.php">Search Student</a>
</nav>

<main class="students-main">

    <div class="students-heading">
        <h2>Registered Students</h2>
        <p>Manage all registered student information</p>
    </div>

    <div class="students-actions">
        <a href="register.php" class="add-student">
            + Add New Student
        </a>

        <a href="logout.php" class="logout-button">
            Logout
        </a>
    </div>

    <div class="table-container">

        <table>
            <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Student ID</th>
                <th>Department</th>
                <th>Email</th>
                <th>Action</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>

                <td><?php echo htmlspecialchars($row['student_name']); ?></td>

                <td><?php echo htmlspecialchars($row['Student_id']); ?></td>

                <td><?php echo htmlspecialchars($row['Department']); ?></td>

                <td><?php echo htmlspecialchars($row['email']); ?></td>

                <td class="action-links">
                    <a class="edit-button"
                       href="edit.php?id=<?php echo $row['id']; ?>">
                       Edit
                    </a>

                    <a class="delete-button"
                       href="delete.php?id=<?php echo $row['id']; ?>"
                       onclick="return confirm('Are you sure you want to delete this student?');">
                       Delete
                    </a>
                </td>
            </tr>

            <?php } ?>

        </table>

    </div>

</main>

<footer>
    <p>© 2026 Ambo University | Student Management System</p>
</footer>

</body>
</html>