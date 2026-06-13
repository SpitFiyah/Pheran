<?php
include "backend/db.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$order_id = intval($_GET["id"]);

// Fetch main order details
$stmt_order = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt_order->bind_param("i", $order_id);
$stmt_order->execute();
$result_order = $stmt_order->get_result();

if (!$result_order || $result_order->num_rows == 0) {
    header("Location: index.php");
    exit();
}

$order = $result_order->fetch_assoc();
$stmt_order->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed | Pheran</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="page-shell">
        <header class="topbar">
            <div class="brand-lockup">
                <span class="brand-mark" aria-hidden="true">
                    <span class="brand-leaf"></span>
                </span>
                <div>
                    <p class="eyebrow">Kashmir Atelier</p>
                    <h1>Pheran</h1>
                </div>
            </div>
            <nav class="nav-links">
                <a href="index.php">Collection</a>
                <a href="cart.php">Cart</a>
                <a href="order_history.php">Order History</a>
            </nav>
        </header>

        <main class="container">
            <section class="success-panel card">
                <div class="success-icon">✓</div>
                <h2>Order Placed Successfully!</h2>
                <p class="success-message">
                    Thank you for your order, <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong>.
                    Your order ID is <strong>#<?php echo $order['id']; ?></strong>.
                </p>
                <div class="success-details">
                    <h3>Delivery Summary</h3>
                    <p><strong>Payment Method:</strong> Cash On Delivery</p>
                    <p><strong>Total Paid:</strong> ₹<?php echo number_format($order['total_amount'], 2); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($order['address'] . ", " . $order['city'] . " - " . $order['pincode']); ?></p>
                </div>
                <div class="success-actions">
                    <a href="index.php" class="button button-primary">Back to Shop</a>
                    <a href="view_order.php?id=<?php echo $order['id']; ?>" class="button button-secondary">View Order Details</a>
                </div>
            </section>
        </main>

        <footer class="footer">
            <p>Crafted in the spirit of Kashmir</p>
            <p>No rush, only warmth</p>
        </footer>
    </div>
</body>
</html>
