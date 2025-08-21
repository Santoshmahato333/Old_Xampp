<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $review = $_POST['review'];
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, review, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$product_id, $user_id, $rating, $review]);

    header("Location: product.php?id=$product_id");
}
?>
