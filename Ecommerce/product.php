<?php
include 'db.php';
session_start();

$product_id = $_GET['id'];

// Fetch product details
$product_stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$product_stmt->execute([$product_id]);
$product = $product_stmt->fetch();

// Fetch reviews
$review_stmt = $conn->prepare("SELECT reviews.*, users.username FROM reviews JOIN users ON reviews.user_id = users.id WHERE product_id = ?");
$review_stmt->execute([$product_id]);
$reviews = $review_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product['name'] ?></title>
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
    <div class="product-details">
        <img src="images/<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
        <h1><?= $product['name'] ?></h1>
        <p><?= $product['description'] ?></p>
        <p>$<?= number_format($product['price'], 2) ?></p>
        <a href="add_to_cart.php?product_id=<?= $product['id'] ?>" class="btn">Add to Cart</a>
    </div>

    <section class="reviews">
        <h2>Reviews</h2>
        <?php foreach ($reviews as $review): ?>
            <div class="review">
                <h3><?= $review['username'] ?> (Rating: <?= $review['rating'] ?>)</h3>
                <p><?= $review['review'] ?></p>
                <small>Reviewed on: <?= $review['created_at'] ?></small>
            </div>
        <?php endforeach; ?>

        <?php if (isset($_SESSION['user_id'])): ?>
            <form method="POST" action="add_review.php">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <label for="rating">Rating:</label>
                <input type="number" name="rating" min="1" max="5" required>
                <label for="review">Review:</label>
                <textarea name="review" required></textarea>
                <button type="submit">Submit Review</button>
            </form>
        <?php else: ?>
            <p><a href="login.php">Login</a> to leave a review.</p>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
