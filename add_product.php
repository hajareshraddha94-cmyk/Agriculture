<?php
session_start();
include 'db_connect.php';

// Check if the user is a logged-in farmer
if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'farmer') {
    header("Location: login.php");
    exit();
}

$message = '';
$farmer_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = $_POST['product_name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $category = $_POST['category'];

    // Handle image upload
    $target_dir = "uploads/";
    $image_path = $target_dir . basename($_FILES["product_image"]["name"]);
    $image_file_type = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));

    // Check if image file is a actual image
    $check = getimagesize($_FILES["product_image"]["tmp_name"]);
    if($check === false) {
        $message = "File is not an image.";
    } elseif (move_uploaded_file($_FILES["product_image"]["tmp_name"], $image_path)) {
        // Insert product into the database
        $sql = "INSERT INTO products (farmer_id, name, description, price, quantity_available, image_path, category) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isdisss", $farmer_id, $product_name, $description, $price, $quantity, $image_path, $category);

        if ($stmt->execute()) {
            $message = "New product added successfully!";
        } else {
            $message = "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "Sorry, there was an error uploading your file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - KisanHaat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>KisanHaat - Farmer Dashboard</h1>
        <nav>
            <a href="farmer_dashboard.php">Dashboard</a>
            <a href="add_product.php">Add Product</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>
        <h2>Add New Product</h2>
        <div class="form-container">
            <?php if ($message): ?>
                <p class="message"><?php echo $message; ?></p>
            <?php endif; ?>
            <form action="add_product.php" method="POST" enctype="multipart/form-data">
                <label for="product_name">Product Name:</label>
                <input type="text" id="product_name" name="product_name" required>

                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4"></textarea>

                <label for="price">Price (per unit):</label>
                <input type="number" id="price" name="price" step="0.01" min="0" required>

                <label for="quantity">Quantity Available:</label>
                <input type="number" id="quantity" name="quantity" min="0" required>

                <label for="category">Category:</label>
                <input type="text" id="category" name="category">

                <label for="product_image">Product Image:</label>
                <input type="file" id="product_image" name="product_image" required>

                <button type="submit">Add Product</button>
            </form>
        </div>
    </main>
</body>
</html>