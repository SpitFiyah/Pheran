<?php
include "backend/db.php";

// Fetch all products
$query = "SELECT * FROM products ORDER BY id ASC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pheran | Kashmiri Autumn Wear</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="page-shell">
        <!-- Top Navbar -->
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
                <a href="index.php" class="active">Collection</a>
                <a href="cart.php">
                    Cart
                    <?php
                    $cart_count = 0;
                    if (isset($_SESSION["cart"])) {
                        foreach ($_SESSION["cart"] as $qty) {
                            $cart_count += $qty;
                        }
                    }
                    if ($cart_count > 0) {
                        echo "<span class='cart-badge'>$cart_count</span>";
                    }
                    ?>
                </a>
                <a href="order_history.php">Order History</a>
            </nav>
        </header>

        <main>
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

            <!-- Hero Section -->
            <section class="hero">
                <div class="hero-copy">
                    <p class="eyebrow">Autumn Edit 2026</p>
                    <h2>Warmth of Kashmir.</h2>
                    <p class="hero-text">
                        Thoughtfully crafted pherans with rich wool, fine embroidery, and the quiet poetry of fall in the valley.
                    </p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="#collection">Shop Collection</a>
                        <a class="button button-secondary" href="#story">Explore Story</a>
                    </div>
                </div>

                <div class="hero-card">
                    <div class="hero-badge">Hand-finished in Kashmir</div>
                    <img
                        src="images/kashmiri.embroideredpheranbrowndark.webp"
                        alt="Woman wearing a Kashmiri pheran in an autumn setting"
                    >
                    <div class="hero-card-footer">
                        <div>
                            <p class="label">Featured Drop</p>
                            <h3>Chinar Dusk Pheran</h3>
                        </div>
                        <p class="price">₹4,899</p>
                    </div>
                </div>
            </section>

            <!-- Feature Strip -->
            <section class="feature-strip" id="story">
                <article>
                    <p class="feature-title">Valley Palette</p>
                    <p>Burnt cedar, walnut bark, saffron amber, and maple red inspired by Kashmir in late autumn.</p>
                </article>
                <article>
                    <p class="feature-title">Comfort First</p>
                    <p>Relaxed silhouettes, warm linings, and soft textures designed for long winter evenings.</p>
                </article>
                <article>
                    <p class="feature-title">Chinar Details</p>
                    <p>Leaf motifs and embroidered accents echo the iconic chinar trees that define the season.</p>
                </article>
            </section>

            <!-- Product Grid Section -->
            <section class="collection" id="collection">
                <div class="section-heading">
                    <p class="eyebrow">Curated Collection</p>
                    <h2>Designed like a boutique lookbook, grounded in Kashmiri autumn.</h2>
                </div>

                <div class="product-grid">
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <article class="product-card">
                                <div class="product-image-wrap">
                                    <?php if ($row['stock'] <= 0): ?>
                                        <span class="tag tag-out">Sold Out</span>
                                    <?php elseif ($row['stock'] <= 3): ?>
                                        <span class="tag tag-warn">Only <?php echo $row['stock']; ?> left!</span>
                                    <?php else: ?>
                                        <span class="tag">In Stock</span>
                                    <?php endif; ?>
                                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                                </div>
                                <div class="product-copy">
                                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                                    
                                    <div class="product-meta">
                                        <span class="price">₹<?php echo number_format($row['price'], 2); ?></span>
                                        
                                        <form action="backend/add_to_cart.php" method="POST">
                                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                            <?php if ($row['stock'] > 0): ?>
                                                <button type="submit" class="button-buy">Add to Cart</button>
                                            <?php else: ?>
                                                <button type="button" class="button-buy disabled" disabled>Out of Stock</button>
                                            <?php endif; ?>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="no-products">No products found in the database. Please make sure to import database.sql.</p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Story Panel -->
            <section class="story-panel">
                <div class="story-copy">
                    <p class="eyebrow">From The Valley</p>
                    <h2>Every fold carries the stillness of wooden homes, crisp air, and leaves turning copper.</h2>
                    <p>
                        Our boutique collection embraces the authentic silhouette of the Pheran, traditionally worn to keep out the winter chill. Each piece is tailored with premium wool blends, featuring hand-finished embroidery inspired by the timeless lines of the maple and chinar leaf.
                    </p>
                </div>
                <div class="story-stat">
                    <span>100%</span>
                    <p>Authentic local designs reflecting the rich heritage, warmth, and slow-fashion ethos of Kashmir.</p>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="footer">
            <p>Crafted in the spirit of Kashmir</p>
            <p>No rush, only warmth &copy; 2026 Pheran Store</p>
        </footer>
    </div>
    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const forms = document.querySelectorAll(".product-meta form");
        forms.forEach(form => {
            form.addEventListener("submit", (e) => {
                e.preventDefault();
                const formData = new FormData(form);
                formData.append("ajax", "1");

                fetch("backend/add_to_cart.php", {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    // Remove old alerts
                    document.querySelectorAll(".alert").forEach(alert => alert.remove());

                    // Create alert at the top of the main container
                    const alertDiv = document.createElement("div");
                    alertDiv.className = data.success ? "alert alert-success" : "alert alert-error";
                    alertDiv.textContent = data.message;
                    
                    const main = document.querySelector("main");
                    main.insertBefore(alertDiv, main.firstChild);

                    // Auto dismiss alert after 3 seconds
                    setTimeout(() => {
                        alertDiv.style.opacity = "0";
                        alertDiv.style.transition = "opacity 0.5s ease";
                        setTimeout(() => alertDiv.remove(), 500);
                    }, 3000);

                    // Update cart badge
                    if (data.cart_count > 0) {
                        const cartBadge = document.querySelector(".cart-badge");
                        if (cartBadge) {
                            cartBadge.textContent = data.cart_count;
                        } else {
                            const cartLink = document.querySelector("nav.nav-links a[href='cart.php']");
                            if (cartLink) {
                                cartLink.innerHTML = `Cart <span class="cart-badge">${data.cart_count}</span>`;
                            }
                        }
                    }
                })
                .catch(err => console.error("AJAX Error:", err));
            });
        });
    });
    </script>
</body>
</html>