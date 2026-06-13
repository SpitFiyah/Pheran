<?php
include "backend/db.php";

$cart_items = [];
$grand_total = 0;

if (isset($_SESSION["cart"]) && !empty($_SESSION["cart"])) {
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
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | Pheran</title>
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
                <a href="cart.php" class="active">Cart</a>
                <a href="order_history.php">Order History</a>
            </nav>
        </header>

        <main class="container">
            <h2>Your Shopping Cart</h2>

            <!-- Session Messages -->
            <?php if (isset($_SESSION["message"])): ?>
                <div class="alert alert-success">
                    <?php 
                    echo htmlspecialchars($_SESSION["message"]); 
                    unset($_SESSION["message"]);
                    ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION["error"])): ?>
                <div class="alert alert-error">
                    <?php 
                    echo htmlspecialchars($_SESSION["error"]); 
                    unset($_SESSION["error"]);
                    ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($cart_items)): ?>
                <div class="cart-layout">
                    <!-- Cart Items List -->
                    <div class="cart-items-list">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item card">
                                <div class="cart-item-image">
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                </div>
                                <div class="cart-item-details">
                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <p class="cart-item-price">₹<?php echo number_format($item['price'], 2); ?> each</p>
                                    <p class="cart-item-stock-info">Available Stock: <?php echo $item['stock']; ?></p>
                                    
                                    <div class="cart-item-actions">
                                        <div class="quantity-controls">
                                            <!-- Decrease Button -->
                                            <a href="backend/update_quantity.php?id=<?php echo $item['id']; ?>&action=decrease" class="qty-btn">-</a>
                                            <span class="qty-val"><?php echo $item['qty']; ?></span>
                                            <!-- Increase Button -->
                                            <a href="backend/update_quantity.php?id=<?php echo $item['id']; ?>&action=increase" class="qty-btn">+</a>
                                        </div>
                                        <a href="backend/update_quantity.php?id=<?php echo $item['id']; ?>&action=remove" class="remove-link">Remove</a>
                                    </div>
                                </div>
                                <div class="cart-item-subtotal">
                                    <p>₹<?php echo number_format($item['subtotal'], 2); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Cart Summary Sidebar -->
                    <div class="cart-summary-sidebar">
                        <div class="summary-card card">
                            <h3>Order Summary</h3>
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span class="subtotal-val">₹<?php echo number_format($grand_total, 2); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Delivery</span>
                                <span class="free-badge">FREE</span>
                            </div>
                            <hr>
                            <div class="summary-row grand-total-row">
                                <span>Grand Total</span>
                                <span class="grand-total-val">₹<?php echo number_format($grand_total, 2); ?></span>
                            </div>
                            <a href="checkout.php" class="button button-primary checkout-btn">Proceed to Checkout</a>
                            <a href="index.php" class="button button-secondary continue-shopping-btn">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="empty-cart-state card">
                    <p>Your shopping cart is empty.</p>
                    <a href="index.php" class="button button-primary">Browse Collection</a>
                </div>
            <?php endif; ?>
        </main>

        <footer class="footer">
            <p>Crafted in the spirit of Kashmir</p>
            <p>No rush, only warmth</p>
        </footer>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const main = document.querySelector("main");

        main.addEventListener("click", (e) => {
            const target = e.target;

            // Handle quantity adjusters and remove links
            if (target.classList.contains("qty-btn") || target.classList.contains("remove-link")) {
                e.preventDefault();

                const url = new URL(target.href);
                url.searchParams.append("ajax", "1");

                fetch(url.toString())
                .then(response => response.json())
                .then(data => {
                    // Remove old alerts
                    document.querySelectorAll(".alert").forEach(alert => alert.remove());

                    if (!data.success && data.message) {
                        const alertDiv = document.createElement("div");
                        alertDiv.className = "alert alert-error";
                        alertDiv.textContent = data.message;
                        main.insertBefore(alertDiv, main.firstChild);
                        
                        setTimeout(() => {
                            alertDiv.style.opacity = "0";
                            alertDiv.style.transition = "opacity 0.5s ease";
                            setTimeout(() => alertDiv.remove(), 500);
                        }, 3000);
                        return;
                    }

                    if (data.message) {
                        const alertDiv = document.createElement("div");
                        alertDiv.className = "alert alert-success";
                        alertDiv.textContent = data.message;
                        main.insertBefore(alertDiv, main.firstChild);

                        setTimeout(() => {
                            alertDiv.style.opacity = "0";
                            alertDiv.style.transition = "opacity 0.5s ease";
                            setTimeout(() => alertDiv.remove(), 500);
                        }, 3000);
                    }

                    // Update navigation cart badge
                    const cartBadge = document.querySelector(".cart-badge");
                    if (data.cart_count > 0) {
                        if (cartBadge) {
                            cartBadge.textContent = data.cart_count;
                        } else {
                            const cartLink = document.querySelector("nav.nav-links a[href='cart.php']");
                            if (cartLink) {
                                cartLink.innerHTML = `Cart <span class="cart-badge">${data.cart_count}</span>`;
                            }
                        }
                    } else {
                        if (cartBadge) cartBadge.remove();
                    }

                    // Handle empty cart state
                    if (data.cart_count === 0) {
                        main.innerHTML = `
                            <h2>Your Shopping Cart</h2>
                            <div class="empty-cart-state card">
                                <p>Your shopping cart is empty.</p>
                                <a href="index.php" class="button button-primary">Browse Collection</a>
                            </div>
                        `;
                        return;
                    }

                    // Update item DOM components
                    const cartItems = document.querySelectorAll(".cart-item");
                    cartItems.forEach(item => {
                        // Extract product ID from one of the action links
                        const link = item.querySelector("a[href*='update_quantity.php']");
                        const searchParams = new URL(link.href).searchParams;
                        const pId = searchParams.get("id");

                        if (data.cart_items[pId]) {
                            // Update quantity text
                            item.querySelector(".qty-val").textContent = data.cart_items[pId].qty;
                            // Update line subtotal
                            item.querySelector(".cart-item-subtotal p").textContent = "₹" + data.cart_items[pId].subtotal;
                        } else {
                            // Fade out and remove element from DOM
                            item.style.opacity = "0";
                            item.style.transition = "opacity 0.4s ease";
                            setTimeout(() => item.remove(), 400);
                        }
                    });

                    // Update order summary card
                    const subtotalSpan = document.querySelector(".subtotal-val");
                    if (subtotalSpan) subtotalSpan.textContent = "₹" + data.grand_total;

                    const grandTotalSpan = document.querySelector(".grand-total-val");
                    if (grandTotalSpan) grandTotalSpan.textContent = "₹" + data.grand_total;
                })
                .catch(err => console.error("AJAX Error:", err));
            }
        });
    });
    </script>
</body>
</html>