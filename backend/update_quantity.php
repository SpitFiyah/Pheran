<?php
include "db.php";

if (isset($_GET["id"]) && isset($_GET["action"])) {
    $product_id = intval($_GET["id"]);
    $action = $_GET["action"];

    if (isset($_SESSION["cart"][$product_id])) {
        // Fetch product details for verification
        $stmt = $conn->prepare("SELECT name, stock FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $product = $result->fetch_assoc();
            $stock = intval($product["stock"]);
            $name = $product["name"];
            $current_qty = $_SESSION["cart"][$product_id];

            if ($action === "increase") {
                if ($current_qty + 1 <= $stock) {
                    $_SESSION["cart"][$product_id] = $current_qty + 1;
                } else {
                    $_SESSION["error"] = "Cannot increase quantity of '{$name}'. Stock limit is {$stock}.";
                }
            } elseif ($action === "decrease") {
                $new_qty = $current_qty - 1;
                if ($new_qty <= 0) {
                    unset($_SESSION["cart"][$product_id]);
                    $_SESSION["message"] = "Removed '{$name}' from cart.";
                } else {
                    $_SESSION["cart"][$product_id] = $new_qty;
                }
            } elseif ($action === "remove") {
                unset($_SESSION["cart"][$product_id]);
                $_SESSION["message"] = "Removed '{$name}' from cart.";
            }
        } else {
            $_SESSION["error"] = "Product not found.";
        }
        $stmt->close();
    }
}

// Support AJAX request response
if (isset($_GET["ajax"])) {
    header("Content-Type: application/json");
    $has_error = isset($_SESSION["error"]);
    
    // Calculate new subtotals and grand total for AJAX response
    $cart_items = [];
    $grand_total = 0;
    if (isset($_SESSION["cart"]) && !empty($_SESSION["cart"])) {
        foreach ($_SESSION["cart"] as $p_id => $qty) {
            $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->bind_param("i", $p_id);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && $res->num_rows > 0) {
                $prod = $res->fetch_assoc();
                $sub = $prod["price"] * $qty;
                $grand_total += $sub;
                $cart_items[$p_id] = [
                    "qty" => $qty,
                    "subtotal" => number_format($sub, 2)
                ];
            }
            $stmt->close();
        }
    }
    
    echo json_encode([
        "success" => !$has_error,
        "message" => $has_error ? $_SESSION["error"] : $_SESSION["message"],
        "cart_items" => $cart_items,
        "grand_total" => number_format($grand_total, 2),
        "cart_count" => isset($_SESSION["cart"]) ? array_sum($_SESSION["cart"]) : 0
    ]);
    unset($_SESSION["error"]);
    unset($_SESSION["message"]);
    exit();
}

header("Location: ../cart.php");
exit();
?>
