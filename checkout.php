<?php
include "backend/db.php";

if (!isset($_SESSION["cart"]) || empty($_SESSION["cart"])) {
    $_SESSION["error"] = "Your cart is empty. Please add items to checkout.";
    header("Location: index.php");
    exit();
}

$cart_items = [];
$grand_total = 0;

foreach ($_SESSION["cart"] as $product_id => $qty) {
    $product_id = intval($product_id);
    $qty = intval($qty);

    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $product["qty"] = $qty;
        $product["subtotal"] = $product["price"] * $qty;
        $grand_total += $product["subtotal"];
        $cart_items[] = $product;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Pheran</title>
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
            <h2>Checkout Details</h2>

            <!-- Session Messages -->
            <?php if (isset($_SESSION["error"])): ?>
                <div class="alert alert-error">
                    <?php 
                    echo htmlspecialchars($_SESSION["error"]); 
                    unset($_SESSION["error"]);
                    ?>
                </div>
            <?php endif; ?>

            <div class="checkout-layout">
                <!-- Billing Details Form -->
                <div class="billing-section card">
                    <form action="backend/place_order.php" method="POST" class="checkout-form">
                        <h3>Billing Details</h3>
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" placeholder="E.g., Ishfaq Ahmad" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="E.g., ishfaq@example.com" required>
                        </div>
                        <div class="form-group">
                            <label for="address">Street Address</label>
                            <input type="text" id="address" name="address" placeholder="E.g., House No. 42, Lal Bazar" required>
                        </div>
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city" placeholder="E.g., Srinagar" required>
                        </div>
                        <div class="form-group">
                            <label for="pincode">Pincode / ZIP Code</label>
                            <input type="text" id="pincode" name="pincode" placeholder="E.g., 190001" required>
                        </div>

                        <div class="form-group">
                            <label>Payment Method</label>
                            <div class="payment-method-box">
                                <input type="radio" id="cod" name="payment_method" checked readonly>
                                <label for="cod" class="cod-label">
                                    <strong>Cash On Delivery (COD)</strong>
                                    <span>Pay with cash upon package arrival.</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="button button-primary place-order-btn">Place Order (COD)</button>
                    </form>
                </div>

                <!-- Order Review Sidebar -->
                <div class="order-review-section">
                    <div class="review-card card">
                        <h3>Review Your Order</h3>
                        <div class="review-items">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="review-item">
                                    <div class="review-item-info">
                                        <p class="review-item-name"><strong><?php echo htmlspecialchars($item['name']); ?></strong></p>
                                        <p class="review-item-qty">Qty: <?php echo $item['qty']; ?> &times; ₹<?php echo number_format($item['price'], 2); ?></p>
                                    </div>
                                    <span class="review-item-price">₹<?php echo number_format($item['subtotal'], 2); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <hr>
                        <div class="review-totals">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span>₹<?php echo number_format($grand_total, 2); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Delivery</span>
                                <span class="free-badge">FREE</span>
                            </div>
                            <hr>
                            <div class="summary-row grand-total-row">
                                <span>Grand Total</span>
                                <span>₹<?php echo number_format($grand_total, 2); ?></span>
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