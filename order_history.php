<?php
include "backend/db.php";

// Fetch all orders, newest first
$query = "SELECT * FROM orders ORDER BY created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History | Pheran</title>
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
            <h2>Order History Dashboard</h2>
            <p class="section-description">A record of all submitted boutique orders. This panel simulates backend order tracking for presentation purposes.</p>

            <?php if ($result && $result->num_rows > 0): ?>
                <div class="order-history-table-wrapper card">
                    <table class="order-history-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer Name</th>
                                <th>Email</th>
                                <th>Order Date</th>
                                <th>Total Amount</th>
                                <th>Payment Method</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><strong>#<?php echo $row['id']; ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo date("F d, Y h:i A", strtotime($row['created_at'])); ?></td>
                                    <td>₹<?php echo number_format($row['total_amount'], 2); ?></td>
                                    <td><span class="cod-badge">COD</span></td>
                                    <td>
                                        <a href="view_order.php?id=<?php echo $row['id']; ?>" class="button-action">View Details</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-orders-state card">
                    <p>No orders have been placed yet.</p>
                    <a href="index.php" class="button button-primary">Start Shopping</a>
                </div>
            <?php endif; ?>
        </main>

        <footer class="footer">
            <p>Crafted in the spirit of Kashmir</p>
            <p>No rush, only warmth</p>
        </footer>
    </div>
</body>
</html>
