<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $address = trim($_POST["address"]);
    $city = trim($_POST["city"]);
    $pincode = trim($_POST["pincode"]);

    if (empty($name) || empty($email) || empty($address) || empty($city) || empty($pincode)) {
        $_SESSION["error"] = "Please fill in all billing fields.";
        header("Location: ../checkout.php");
        exit();
    }

    if (empty($_SESSION["cart"])) {
        $_SESSION["error"] = "Your cart is empty.";
        header("Location: ../index.php");
        exit();
    }

    // Begin database transaction
    $conn->begin_transaction();

    try {
        $total_amount = 0;
        $items_to_process = [];

        // 1. Validate stock levels for all items and calculate grand total
        foreach ($_SESSION["cart"] as $product_id => $qty) {
            $product_id = intval($product_id);
            $qty = intval($qty);

            $stmt = $conn->prepare("SELECT id, name, price, stock FROM products WHERE id = ? FOR UPDATE");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $product = $result->fetch_assoc();
                $stock = intval($product["stock"]);
                $price = floatval($product["price"]);
                $product_name = $product["name"];

                if ($qty > $stock) {
                    throw new Exception("Sorry, there is not enough stock for '{$product_name}'. Available: {$stock}.");
                }

                $total_amount += $price * $qty;
                $items_to_process[] = [
                    'id' => $product_id,
                    'name' => $product_name,
                    'qty' => $qty,
                    'price' => $price,
                    'new_stock' => $stock - $qty
                ];
            } else {
                throw new Exception("One of the products in your cart was not found.");
            }
            $stmt->close();
        }

        // 2. Insert main order record
        $stmt_order = $conn->prepare("INSERT INTO orders (customer_name, email, address, city, pincode, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_order->bind_param("sssssd", $name, $email, $address, $city, $pincode, $total_amount);
        $stmt_order->execute();
        $order_id = $conn->insert_id;
        $stmt_order->close();

        // 3. Insert order items & update product stock
        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt_update_stock = $conn->prepare("UPDATE products SET stock = ? WHERE id = ?");

        foreach ($items_to_process as $item) {
            // Insert line item
            $stmt_item->bind_param("iiid", $order_id, $item['id'], $item['qty'], $item['price']);
            $stmt_item->execute();

            // Deduct stock
            $stmt_update_stock->bind_param("ii", $item['new_stock'], $item['id']);
            $stmt_update_stock->execute();
        }

        $stmt_item->close();
        $stmt_update_stock->close();

        // Commit transaction
        $conn->commit();

        // Clear session cart
        unset($_SESSION["cart"]);

        // Redirect to success page
        header("Location: ../order_success.php?id=" . $order_id);
        exit();

    } catch (Exception $e) {
        // Rollback transaction on failure
        $conn->rollback();
        $_SESSION["error"] = $e->getMessage();
        header("Location: ../cart.php");
        exit();
    }
} else {
    header("Location: ../index.php");
    exit();
}
?>
