<?php
require_once 'db_config.php';

// Fungsi untuk menambah produk ke keranjang
function addToCart($customer_id, $product_id, $quantity = 1) {
    $conn = getDBConnection();
    $customer_id = intval($customer_id);
    $product_id = intval($product_id);
    $quantity = intval($quantity);
    
    // Cek apakah produk sudah ada di keranjang
    $check_sql = "SELECT * FROM cart WHERE customer_id = $customer_id AND product_id = $product_id";
    $result = $conn->query($check_sql);
    
    if ($result && $result->num_rows > 0) {
        // Update quantity jika sudah ada
        $sql = "UPDATE cart SET quantity = quantity + $quantity WHERE customer_id = $customer_id AND product_id = $product_id";
    } else {
        // Insert baru jika belum ada
        $sql = "INSERT INTO cart (customer_id, product_id, quantity) VALUES ($customer_id, $product_id, $quantity)";
    }
    
    return $conn->query($sql);
}

// Fungsi untuk mendapatkan isi keranjang
function getCartItems($customer_id) {
    $conn = getDBConnection();
    $customer_id = intval($customer_id);
    
    $sql = "SELECT c.id as cart_id, c.quantity, p.* 
            FROM cart c 
            INNER JOIN products p ON c.product_id = p.id 
            WHERE c.customer_id = $customer_id";
    
    $result = $conn->query($sql);
    $items = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
    }
    
    return $items;
}

// Fungsi untuk update quantity di keranjang
function updateCartQuantity($cart_id, $quantity) {
    $conn = getDBConnection();
    $cart_id = intval($cart_id);
    $quantity = intval($quantity);
    
    if ($quantity <= 0) {
        return deleteCartItem($cart_id);
    }
    
    $sql = "UPDATE cart SET quantity = $quantity WHERE id = $cart_id";
    return $conn->query($sql);
}

// Fungsi untuk hapus item dari keranjang
function deleteCartItem($cart_id) {
    $conn = getDBConnection();
    $cart_id = intval($cart_id);
    
    $sql = "DELETE FROM cart WHERE id = $cart_id";
    return $conn->query($sql);
}

// Fungsi untuk menghitung total keranjang
function getCartTotal($customer_id) {
    $items = getCartItems($customer_id);
    $total = 0;
    
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    return $total;
}

// Fungsi untuk mengosongkan keranjang
function clearCart($customer_id) {
    $conn = getDBConnection();
    $customer_id = intval($customer_id);
    
    $sql = "DELETE FROM cart WHERE customer_id = $customer_id";
    return $conn->query($sql);
}

// Fungsi untuk hitung jumlah item di keranjang
function getCartCount($customer_id) {
    $conn = getDBConnection();
    $customer_id = intval($customer_id);
    
    $sql = "SELECT SUM(quantity) as total FROM cart WHERE customer_id = $customer_id";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['total'] ? $row['total'] : 0;
    }
    
    return 0;
}
?>