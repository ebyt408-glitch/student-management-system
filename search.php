<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'db.php';

$result = null;
$searched = false;
$keyword = "";

if (isset($_POST['search'])) {

    $keyword = trim($_POST['keyword']);
    $searched = true;

    $sql = "SELECT * FROM student
            WHERE student_name LIKE ?
            OR Student_id LIKE ?";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        $search_term = "%" . $keyword . "%";

        mysqli_stmt_bind_param(
            $stmt,
            "ss",
            $search_term,
            $search_term
        );

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Student - Ambo University</title>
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

<main class="search-main">

    <div class="search-container">

        <h2>Search Student</h2>

        <p>Find student information by Name or Student ID</p>

        <form method="POST">

            <input
                type="text"
                name="keyword"
                placeholder="Enter Student Name or ID"
                value="<?php echo htmlspecialchars($keyword); ?>"
                required
            >

            <button type="submit" name="search">
                Search Student
            </button>

        </form>

    </div>

    <?php if ($searched) { ?>

        <div class="search-results">

            <h2>Search Results</h2>

            <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <div class="student-result-card">

                        <h3>
                            <?php echo htmlspecialchars($row['student_name']); ?>
                        </h3>

                        <p>
                            <strong>Student ID:</strong>
                            <?php echo htmlspecialchars($row['Student_id']); ?>
                        </p>

                        <p>
                            <strong>Department:</strong>
                            <?php echo htmlspecialchars($row['Department']); ?>
                        </p>

                        <p>
                            <strong>Email:</strong>
                            <?php echo htmlspecialchars($row['email']); ?>
                        </p>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p class="not-found">Student Not Found!</p>

            <?php } ?>

        </div>

    <?php } ?>

</main>

<footer>
    <p>© 2026 Ambo University | Student Management System</p>
</footer>

</body>
</html>