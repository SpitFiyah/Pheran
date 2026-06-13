<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["product_id"])) {
    $product_id = intval($_POST["product_id"]);

    // Fetch product stock from database
    $stmt = $conn->prepare("SELECT name, stock FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $stock = intval($product["stock"]);
        $name = $product["name"];

        if ($stock <= 0) {
            $_SESSION["error"] = "'{$name}' is currently out of stock.";
        } else {
            if (!isset($_SESSION["cart"])) {
                $_SESSION["cart"] = [];
            }

            $current_qty = isset($_SESSION["cart"][$product_id]) ? $_SESSION["cart"][$product_id] : 0;

            if ($current_qty + 1 <= $stock) {
                $_SESSION["cart"][$product_id] = $current_qty + 1;
                $_SESSION["message"] = "Added '{$name}' to your cart.";
            } else {
                $_SESSION["error"] = "Cannot add more '{$name}'. Exceeds available stock ({$stock}).";
            }
        }
    } else {
        $_SESSION["error"] = "Product not found.";
    }
    $stmt->close();
}

// Support AJAX request response
if (isset($_POST["ajax"])) {
    header("Content-Type: application/json");
    $has_error = isset($_SESSION["error"]);
    echo json_encode([
        "success" => !$has_error,
        "message" => $has_error ? $_SESSION["error"] : $_SESSION["message"],
        "cart_count" => isset($_SESSION["cart"]) ? array_sum($_SESSION["cart"]) : 0
    ]);
    unset($_SESSION["error"]);
    unset($_SESSION["message"]);
    exit();
}

header("Location: ../index.php");
exit();
?>
