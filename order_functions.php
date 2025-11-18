<?php
require_once 'db_config.php';

// Fungsi untuk membuat customer baru atau mendapatkan existing
function createOrGetCustomer($name, $email, $phone, $address) {
    $conn = getDBConnection();
    
    $email = $conn->real_escape_string($email);
    
    // Cek apakah customer sudah ada
    $check_sql = "SELECT id FROM customers WHERE email = '$email'";
    $result = $conn->query($check_sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Update data customer
        $name = $conn->real_escape_string($name);
        $phone = $conn->real_escape_string($phone);
        $address = $conn->real_escape_string($address);
        
        $update_sql = "UPDATE customers SET name='$name', phone='$phone', address='$address' WHERE email='$email'";
        $conn->query($update_sql);
        
        return $row['id'];
    } else {
        // Insert customer baru
        $name = $conn->real_escape_string($name);
        $phone = $conn->real_escape_string($phone);
        $address = $conn->real_escape_string($address);
        
        $sql = "INSERT INTO customers (name, email, phone, address) VALUES ('$name', '$email', '$phone', '$address')";
        
        if ($conn->query($sql)) {
            return $conn->insert_id;
        }
    }
    
    return false;
}

// Fungsi untuk generate nomor order
function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

// Fungsi untuk membuat order baru
function createOrder($customer_id, $payment_method, $notes = '') {
    $conn = getDBConnection();
    
    $customer_id = intval($customer_id);
    $payment_method = $conn->real_escape_string($payment_method);
    $notes = $conn->real_escape_string($notes);
    
    // Ambil items dari cart
    require_once 'cart_functions.php';
    $cart_items = getCartItems($customer_id);
    
    if (empty($cart_items)) {
        return false;
    }
    
    // Hitung total
    $total = 0;
    foreach ($cart_items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    // Generate order number
    $order_number = generateOrderNumber();
    
    // Insert order
    $sql = "INSERT INTO orders (customer_id, order_number, total_amount, payment_method, notes) 
            VALUES ($customer_id, '$order_number', $total, '$payment_method', '$notes')";
    
    if ($conn->query($sql)) {
        $order_id = $conn->insert_id;
        
        // Insert order items
        foreach ($cart_items as $item) {
            $product_id = $item['id'];
            $product_name = $conn->real_escape_string($item['name']);
            $quantity = $item['quantity'];
            $price = $item['price'];
            $subtotal = $price * $quantity;
            
            $item_sql = "INSERT INTO order_items (order_id, product_id, product_name, quantity, price, subtotal) 
                        VALUES ($order_id, $product_id, '$product_name', $quantity, $price, $subtotal)";
            $conn->query($item_sql);
            
            // Update stock produk
            $update_stock = "UPDATE products SET stock = stock - $quantity WHERE id = $product_id";
            $conn->query($update_stock);
        }
        
        // Kosongkan keranjang
        clearCart($customer_id);
        
        return $order_id;
    }
    
    return false;
}

// Fungsi untuk mendapatkan detail order
function getOrderDetails($order_id) {
    $conn = getDBConnection();
    $order_id = intval($order_id);
    
    $sql = "SELECT o.*, c.name as customer_name, c.email, c.phone, c.address 
            FROM orders o 
            INNER JOIN customers c ON o.customer_id = c.id 
            WHERE o.id = $order_id";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

// Fungsi untuk mendapatkan items order
function getOrderItems($order_id) {
    $conn = getDBConnection();
    $order_id = intval($order_id);
    
    $sql = "SELECT * FROM order_items WHERE order_id = $order_id";
    $result = $conn->query($sql);
    
    $items = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
    }
    
    return $items;
}

// Fungsi untuk mendapatkan semua order customer
function getCustomerOrders($customer_id) {
    $conn = getDBConnection();
    $customer_id = intval($customer_id);
    
    $sql = "SELECT * FROM orders WHERE customer_id = $customer_id ORDER BY created_at DESC";
    $result = $conn->query($sql);
    
    $orders = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
    }
    
    return $orders;
}

// Fungsi untuk update status order
function updateOrderStatus($order_id, $status) {
    $conn = getDBConnection();
    $order_id = intval($order_id);
    $status = $conn->real_escape_string($status);
    
    $sql = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    return $conn->query($sql);
}
?>