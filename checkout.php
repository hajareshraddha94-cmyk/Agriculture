<?php
session_start();
include 'db_connect.php';

// Check if a customer is logged in and the cart is not empty
if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'customer' || !isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$customer_id = $_SESSION['user_id'];
$cart_items = $_SESSION['cart'];
$total_amount = 0;

// Calculate total amount
foreach ($cart_items as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

$message = '';
$is_success = false;

// Handle the order placement
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn->begin_transaction(); // Start a transaction

    try {
        // 1. Insert into orders table
        $sql_order = "INSERT INTO orders (customer_id, total_amount) VALUES (?, ?)";
        $stmt_order = $conn->prepare($sql_order);
        $stmt_order->bind_param("id", $customer_id, $total_amount);
        $stmt_order->execute();
        $order_id = $conn->insert_id;
        $stmt_order->close();

        // 2. Insert into order_items and update product stock
        foreach ($cart_items as $product_id => $item) {
            // Insert into order_items
            $sql_item = "INSERT INTO order_items (order_id, product_id, quantity, price_at_time_of_purchase) VALUES (?, ?, ?, ?)";
            $stmt_item = $conn->prepare($sql_item);
            $stmt_item->bind_param("iiid", $order_id, $product_id, $item['quantity'], $item['price']);
            $stmt_item->execute();
            $stmt_item->close();

            // Update product stock
            $sql_stock = "UPDATE products SET quantity_available = quantity_available - ? WHERE id = ?";
            $stmt_stock = $conn->prepare($sql_stock);
            $stmt_stock->bind_param("ii", $item['quantity'], $product_id);
            $stmt_stock->execute();
            $stmt_stock->close();
        }

        // Commit the transaction
        $conn->commit();
        unset($_SESSION['cart']); // Clear the cart
        $message = "Order placed successfully! Your order ID is #" . $order_id . ".";
        $is_success = true;
    } catch (Exception $e) {
        $conn->rollback(); // Roll back on error
        $message = "Order could not be placed. Please try again. Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - KisanHaat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>KisanHaat</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="customer_dashboard.php">Shop Now</a>
            <a href="cart.php">Cart</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>
        <h2>Checkout</h2>
        <div class="form-container">
            <?php if ($is_success): ?>
                <p class="message success"><?php echo $message; ?></p>
                <a href="order_history.php" class="btn">View Order History</a>
            <?php else: ?>
                <?php if ($message): ?>
                    <p class="message error"><?php echo $message; ?></p>
                <?php endif; ?>
                <h3>Order Summary</h3>
                <ul>
                    <?php foreach ($cart_items as $item): ?>
                        <li><?php echo htmlspecialchars($item['name']); ?> (Qty: <?php echo htmlspecialchars($item['quantity']); ?>) - ₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></li>
                    <?php endforeach; ?>
                </ul>
                <hr>
                <p style="text-align: right; font-weight: bold; font-size: 1.2rem;">Total: ₹<?php echo number_format($total_amount, 2); ?></p>
                
                <form action="checkout.php" method="POST">
                    <button type="submit" class="btn">Confirm Order</button>
                </form>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> KisanHaat. All rights reserved.</p>
    </footer>

</body>
</html>