<?php
include 'db.php';
session_start();

$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : null;

$query = "SELECT * FROM products";
if ($category_id) {
    $query .= " WHERE category_id = ?";
}
$stmt = $conn->prepare($query);
if ($category_id) {
    $stmt->execute([$category_id]);
} else {
    $stmt->execute();
}
$products = $stmt->fetchAll();

$category_stmt = $conn->prepare("SELECT * FROM categories");
$category_stmt->execute();
$categories = $category_stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Decor Shop</title>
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
    <aside>
        <h2>Categories</h2>
        <ul>
            <?php foreach ($categories as $category): ?>
                <li><a href="index.php?category_id=<?= $category['id'] ?>"><?= $category['name'] ?></a></li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <section class="product-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-item">
                <img src="images/<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
                <h3><?= $product['name'] ?></h3>
                <p>$<?= number_format($product['price'], 2) ?></p>
                <a href="product.php?id=<?= $product['id'] ?>" class="btn">View Details</a>
            </div>
        <?php endforeach; ?>
    </section>
</main>
</body>
</html>
