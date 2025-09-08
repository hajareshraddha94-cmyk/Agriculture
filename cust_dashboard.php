<?php
session_start();
include 'db_connect.php';

// Fetch all products from the database
$sql = "SELECT p.id, p.name, p.description, p.price, p.quantity_available, p.image_path, u.name AS farmer_name 
        FROM products p 
        JOIN users u ON p.farmer_id = u.id";
$result = $conn->query($sql);

$products = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KisanHaat - Marketplace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>KisanHaat - Marketplace</h1>
        <nav>
            <a href="index.php">Home</a>
            <?php if (isset($_SESSION['loggedin'])): ?>
                <a href="cart.php">Cart</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="product-grid">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p>Price: ₹<?php echo htmlspecialchars($product['price']); ?> per unit</p>
                    <p>Available: <?php echo htmlspecialchars($product['quantity_available']); ?> units</p>
                    <p class="farmer-name">By: <?php echo htmlspecialchars($product['farmer_name']); ?></p>
                    <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn">View Details</a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No products available yet.</p>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> KisanHaat</p>
    </footer>
</body>
</html>