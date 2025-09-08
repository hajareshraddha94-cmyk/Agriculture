<?php
session_start();
include 'db_connect.php';

// Check if a customer is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['user_id'];

// Fetch order history for the logged-in customer
$sql = "SELECT id, total_amount, order_date, order_status FROM orders WHERE customer_id = ? ORDER BY order_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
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
    <title>Order History - KisanHaat</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .order-history-container {
            background-color: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .order-history-item {
            border-bottom: 1px solid #eee;
            padding: 1rem 0;
        }
        .order-history-item:last-child {
            border-bottom: none;
        }
        .order-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .order-details {
            margin-top: 0.5rem;
            font-size: 0.9em;
            color: #777;
        }
        .status-badge {
            font-weight: bold;
            color: #fff;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
        }
        .status-pending { background-color: #ffc107; }
        .status-completed { background-color: #28a745; }
        .status-cancelled { background-color: #dc3545; }
    </style>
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
        <h2>Your Order History</h2>
        <div class="order-history-container">
            <?php if (count($orders) > 0): ?>
                <?php foreach ($orders as $order): ?>
                    <div class="order-history-item">
                        <div class="order-info">
                            <h4>Order ID: #<?php echo htmlspecialchars($order['id']); ?></h4>
                            <span class="status-badge status-<?php echo strtolower($order['order_status']); ?>"><?php echo htmlspecialchars(ucfirst($order['order_status'])); ?></span>
                        </div>
                        <div class="order-details">
                            <p>Total Amount: ₹<?php echo number_format($order['total_amount'], 2); ?></p>
                            <p>Order Date: <?php echo date("F j, Y, g:i a", strtotime($order['order_date'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center;">You have not placed any orders yet.</p>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> KisanHaat. All rights reserved.</p>
    </footer>

</body>
</html>