<?php
session_start();
include 'db_connect.php';

// Check if the user is a logged-in farmer
if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'farmer') {
    header("Location: login.php");
    exit();
}

$farmer_id = $_SESSION['user_id'];

// Fetch the farmer's products
$products_sql = "SELECT * FROM products WHERE farmer_id = ?";
$stmt = $conn->prepare($products_sql);
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$products_result = $stmt->get_result();

$products = [];
if ($products_result->num_rows > 0) {
    while ($row = $products_result->fetch_assoc()) {
        $products[] = $row;
    }
}
$stmt->close();

// Fetch the farmer's orders (simplified example)
$orders_sql = "SELECT o.id, o.order_status, o.order_date, oi.quantity, p.name AS product_name, u.name AS customer_name
               FROM orders o
               JOIN order_items oi ON o.id = oi.order_id
               JOIN products p ON oi.product_id = p.id
               JOIN users u ON o.customer_id = u.id
               WHERE p.farmer_id = ?
               ORDER BY o.order_date DESC";
$stmt = $conn->prepare($orders_sql);
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$orders_result = $stmt->get_result();

$orders = [];
if ($orders_result->num_rows > 0) {
    while ($row = $orders_result->fetch_assoc()) {
        $orders[] = $row;
    }
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Dashboard - KisanHaat</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-section {
            background-color: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        .dashboard-section h2 {
            color: #4CAF50;
            margin-bottom: 1rem;
            border-bottom: 2px solid #eee;
            padding-bottom: 0.5rem;
        }
        .product-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding: 0.75rem 0;
        }
        .order-item {
            border-bottom: 1px solid #eee;
            padding: 0.75rem 0;
        }
    </style>
</head>
<body>

    <header>
        <h1>KisanHaat - Farmer Dashboard</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="add_product.php">Add New Product</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>

        <section class="dashboard-section">
            <h2>Your Products</h2>
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-item">
                        <span><?php echo htmlspecialchars($product['name']); ?></span>
                        <span>₹<?php echo htmlspecialchars($product['price']); ?> | Stock: <?php echo htmlspecialchars($product['quantity_available']); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>You have not listed any products yet. <a href="add_product.php">Add your first product now!</a></p>
            <?php endif; ?>
        </section>

        <section class="dashboard-section">
            <h2>Recent Orders</h2>
            <?php if (count($orders) > 0): ?>
                <?php foreach ($orders as $order): ?>
                    <div class="order-item">
                        <p>Order ID: #<?php echo htmlspecialchars($order['id']); ?></p>
                        <p>Product: <?php echo htmlspecialchars($order['product_name']); ?> (Qty: <?php echo htmlspecialchars($order['quantity']); ?>)</p>
                        <p>Customer: <?php echo htmlspecialchars($order['customer_name']); ?></p>
                        <p>Status: <span style="font-weight: bold; color: <?php echo ($order['order_status'] == 'pending' ? 'orange' : 'green'); ?>;"><?php echo htmlspecialchars(ucfirst($order['order_status'])); ?></span></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No new orders at the moment.</p>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> KisanHaat. All rights reserved.</p>
    </footer>

</body>
</html>