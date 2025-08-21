<?php
include 'db.php';
session_start();

if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    echo "Unauthorized access.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $review_id = $_POST['review_id'];

    $stmt = $conn->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->execute([$review_id]);

    header('Location: admin_dashboard.php');
}
?>
