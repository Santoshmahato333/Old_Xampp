<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}
include 'db.php';

// Fetch user info
$user_id = $_SESSION['user_id'];
$sql = "SELECT firstname, lastname, email FROM users WHERE id='$user_id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Facebook</title>
    <link rel="stylesheet" href="dashboard_style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Facebook</h2>
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Profile</a></li>
                <li><a href="#">Messages</a></li>
                <li><a href="#">Settings</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navigation -->
            <div class="top-nav">
                <span>Welcome, <?php echo htmlspecialchars($user['firstname']); ?></span>
            </div>

            <!-- Content Area -->
            <div class="content">
                <h1>News Feed</h1>
                <div class="post">
                    <h3>User's Post</h3>
                    <p>This is an example post.</p>
                </div>
                <div class="post">
                    <h3>Another Post</h3>
                    <p>This is another example post.</p>
                </div>
                <!-- Add more content as needed -->
            </div>
        </div>
    </div>
</body>
</html>
