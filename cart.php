<?php
session_start();
include 'db_connect.php';

// A simple way to handle adding items to cart
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);

    // Initialize cart in session if it doesn't exist
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Add or update the product in the cart session
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        // Fetch product details for the cart
        $sql = "SELECT id, name, price, image_path FROM products WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        $stmt->close();
        
        if ($product) {
            $_SESSION['cart'][$product_id] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $quantity,
                'image' => $product['image_path']
            ];
        }
    }
}

$cart_items = $_SESSION['cart'] ?? [];
$total_price = 0;

// Calculate the total price
foreach ($cart_items as $item) {
    $total_price += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - KisanHaat</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cart-container {
            background-color: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .cart-item {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding: 1rem 0;
        }
        .cart-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            margin-right: 1.5rem;
            border-radius: 4px;
        }
        .item-details {
            flex-grow: 1;
        }
        .item-details h4 {
            margin: 0 0 0.5rem;
            color: #333;
        }
        .cart-summary {
            text-align: right;
            margin-top: 1.5rem;
        }
        .cart-summary h3 {
            font-size: 1.5rem;
            color: #4CAF50;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

    <header>
        <h1>KisanHaat</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="customer_dashboard.php">Shop Now</a>
            <?php if (isset($_SESSION['loggedin'])): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <h2>Your Shopping Cart</h2>
        <div class="cart-container">
            <?php if (count($cart_items) > 0): ?>
                <?php foreach ($cart_items as $product_id => $item): ?>
                    <div class="cart-item">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <div class="item-details">
                            <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                            <p>Price: ₹<?php echo htmlspecialchars($item['price']); ?></p>
                            <p>Quantity: <?php echo htmlspecialchars($item['quantity']); ?></p>
                        </div>
                        <div class="item-total">
                            <p style="font-weight: bold;">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="cart-summary">
                    <h3>Total: ₹<?php echo number_format($total_price, 2); ?></h3>
                    <a href="checkout.php" class="btn">Proceed to Checkout</a>
                </div>
            <?php else: ?>
                <p style="text-align: center;">Your cart is empty.</p>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> KisanHaat. All rights reserved.</p>
    </footer>

</body>
</html>