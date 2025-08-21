<?php
$lname="localhost";
$root='root';
$password='';
$db="gscrud";
$mysqli=mysqli_connect($lname,$root,$password,$db);
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Add Grade
if (isset($_POST['add'])) {
    $studentName = $mysqli->real_escape_string($_POST['studentName']);
    $subject = $mysqli->real_escape_string($_POST['subject']);
    $grade = $_POST['grade'];
    
    $insert = "INSERT INTO grades (student_name, subject, grade) VALUES ('$studentName', '$subject', $grade)";
    if ($mysqli->query($insert)) {
        echo "<p>Grade added!</p>";
    } else {
        echo "<p>Error: " . $mysqli->error . "</p>";
    }
}

// Update Grade
if (isset($_POST['update'])) {
    $gradeId = $_POST['gradeId'];
    $newGrade = $_POST['newGrade'];
    $update = "UPDATE grades SET grade = $newGrade WHERE gid = $gradeId";
    if ($mysqli->query($update)) {
        echo "<p>Grade updated!</p>";
    } else {
        echo "<p>Error: " . $mysqli->error . "</p>";
    }
}

// Delete Grade
if (isset($_POST['delete'])) {
    $gradeId = $_POST['gradeId'];
    $delete = "DELETE FROM grades WHERE gid = $gradeId";
    if ($mysqli->query($delete)) {
        echo "<p>Grade deleted!</p>";
    } else {
        echo "<p>Error: " . $mysqli->error . "</p>";
    }
}
// Fetch Grades
$result = $mysqli->query("SELECT * FROM grades");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Gradebook</title>
</head>
<body>
   <h1>Student Gradebook</h1>
	<hr>
	<br>
    <!-- Add New Grade -->
    <form method="post">
        <input type="text" name="studentName" placeholder="Student Name" required>
        <input type="text" name="subject" placeholder="Subject" required>
        <input type="number" step="0.1" name="grade" placeholder="Grade" required>
        <button type="submit" name="add">Add Grade</button>
    </form>

    <!-- List of Grades -->
    <?php while($row = $result->fetch_assoc()): ?>
        <div>
            <p><?= htmlspecialchars($row['student_name']) ?> - <?= htmlspecialchars($row['subject']) ?>: <?= $row['grade'] ?></p>
            <form method="post">
                <input type="hidden" name="gradeId" value="<?= $row['gid'] ?>">
                <input type="number" step="0.1" name="newGrade" placeholder="New Grade" required>
                <button type="submit" name="update">Update Grade</button>
                <button type="submit" name="delete">Delete Grade</button>
            </form>
        </div>
    <?php endwhile; ?>
    <?php $mysqli->close(); ?>
	<br>
	<hr>
	<p><i>Copyright &copy; Santosh Kumar Mahato</i></p>
</body>
</html>
