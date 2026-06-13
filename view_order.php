<?php
include "backend/db.php";

if (!isset($_GET["id"])) {
    $_SESSION["error"] = "Order ID is required.";
    header("Location: order_history.php");
    exit();
}

$order_id = intval($_GET["id"]);

// Fetch main order details
$stmt_order = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt_order->bind_param("i", $order_id);
$stmt_order->execute();
$result_order = $stmt_order->get_result();

if (!$result_order || $result_order->num_rows == 0) {
    $_SESSION["error"] = "Order #{$order_id} not found.";
    header("Location: order_history.php");
    exit();
}

$order = $result_order->fetch_assoc();
$stmt_order->close();

// Fetch order items joined with products to demonstrate database relationships
$stmt_items = $conn->prepare("
    SELECT 
        oi.id AS item_id,
        oi.quantity,
        oi.price AS purchase_price,
        p.id AS product_id,
        p.name AS product_name,
        p.image AS product_image
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();
$stmt_items->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details #<?php echo $order_id; ?> | Pheran</title>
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
                <a href="order_history.php" class="active">Order History</a>
            </nav>
        </header>

        <main class="container">
            <div class="order-details-header">
                <a href="order_history.php" class="back-link">&larr; Back to History</a>
                <h2>Order Invoice #<?php echo $order['id']; ?></h2>
                <p class="order-date">Placed on: <?php echo date("F d, Y h:i A", strtotime($order['created_at'])); ?></p>
            </div>

            <div class="order-details-layout">
                <!-- Customer & Delivery Card -->
                <div class="details-section">
                    <div class="info-card card">
                        <h3>Customer & Shipping Address</h3>
                        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                        <p><strong>Email Address:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                        <p><strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                        <p><strong>City:</strong> <?php echo htmlspecialchars($order['city']); ?></p>
                        <p><strong>Pincode:</strong> <?php echo htmlspecialchars($order['pincode']); ?></p>
                        <p><strong>Payment Method:</strong> Cash On Delivery (COD)</p>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="items-section">
                    <div class="items-card card">
                        <h3>Items Ordered</h3>
                        <div class="invoice-items">
                            <?php 
                            $calculated_total = 0;
                            while ($item = $result_items->fetch_assoc()): 
                                $subtotal = $item['purchase_price'] * $item['quantity'];
                                $calculated_total += $subtotal;
                            ?>
                                <div class="invoice-item">
                                    <div class="invoice-item-img">
                                        <img src="<?php echo htmlspecialchars($item['product_image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                                    </div>
                                    <div class="invoice-item-info">
                                        <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                        <p>₹<?php echo number_format($item['purchase_price'], 2); ?> &times; <?php echo $item['quantity']; ?></p>
                                    </div>
                                    <div class="invoice-item-total">
                                        ₹<?php echo number_format($subtotal, 2); ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                        <hr>
                        <div class="invoice-totals">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span>₹<?php echo number_format($calculated_total, 2); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Delivery</span>
                                <span class="free-badge">FREE</span>
                            </div>
                            <hr>
                            <div class="summary-row grand-total-row">
                                <span>Grand Total</span>
                                <span>₹<?php echo number_format($order['total_amount'], 2); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="footer">
            <p>Crafted in the spirit of Kashmir</p>
            <p>No rush, only warmth</p>
        </footer>
    </div>
</body>
</html>
