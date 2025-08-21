<?php
include 'db.php';
session_start();

if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    echo "Unauthorized access.";
    exit;
}

// Fetch orders
$order_stmt = $conn->prepare("SELECT orders.*, users.username FROM orders JOIN users ON orders.user_id = users.id");
$order_stmt->execute();
$orders = $order_stmt->fetchAll();

// Fetch reviews
$review_stmt = $conn->prepare("SELECT reviews.*, products.name, users.username FROM reviews JOIN products ON reviews.product_id = products.id JOIN users ON reviews.user_id = users.id");
$review_stmt->execute();
$reviews = $review_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="logo">Home Decor Shop</div>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="logout.php">Logout</a></li>
            <li><a href="admin_dashboard.php">Admin</a></li>
        </ul>
    </nav>
</header>

<main>
    <h2>Admin Dashboard</h2>
    <section>
        <h3>Orders</h3>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= $order['id'] ?></td>
                        <td><?= $order['username'] ?></td>
                        <td>$<?= number_format($order['total_amount'], 2) ?></td>
                        <td><?= $order['status'] ?></td>
                        <td>
                            <form method="POST" action="admin_update_order.php">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <select name="status">
                                    <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="shipped" <?= $order['status'] == 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                    <option value="delivered" <?= $order['status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                </select>
                                <button type="submit">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>

    <section>
        <h3>Reviews</h3>
        <?php foreach ($reviews as $review): ?>
            <div class="review">
                <h4><?= $review['username'] ?> (Product: <?= $review['name'] ?>)</h4>
                <p>Rating: <?= $review['rating'] ?></p>
                <p><?= $review['review'] ?></p>
                <small>Reviewed on: <?= $review['created_at'] ?></small>
                <form method="POST" action="delete_review.php">
                    <input type="hidden" name="review_id" value="<?= $review['id'] ?>">
                    <button type="submit">Delete Review</button>
                </form>
            </div>
        <?php endforeach; ?>
    </section>
</main>
</body>
</html>
