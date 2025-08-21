<?php
include 'db.php';
session_start();

$order_id = $_GET['order_id'];

$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="logo">Home Decor Shop</div>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="cart.php">Cart</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
            <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                <li><a href="admin_dashboard.php">Admin</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main>
    <h2>Order Confirmation</h2>
    <p>Thank you for your order! Your order ID is <?= $order['id'] ?>.</p>
    <p>Total Amount: $<?= number_format($order['total_amount'], 2) ?></p>
    <p>Status: <?= $order['status'] ?></p>
</main>
</body>
</html>
