<?php
require_once 'cart.php';
session_start();

// Pastikan user login (opsional)
$customer_id = $_SESSION['customer_id'];
$product_id = $_GET['product_id'];
$quantity = isset($_GET['quantity']) ? $_GET['quantity'] : 1;

if (addToCart($customer_id, $product_id, $quantity)) {
    header("Location: cart_view.php?success=1");
    exit;
} else {
    header("Location: cart_view.php?error=1");
    exit;
}
?>