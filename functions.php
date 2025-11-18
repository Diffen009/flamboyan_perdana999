<?php
require_once 'db_config.php';

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function getAllProducts() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM products ORDER BY id DESC";
    $result = $conn->query($sql);
    
    $products = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $products[$row['id']] = [
                'name' => $row['name'],
                'description' => $row['description'],
                'price' => $row['price'],
                'image' => $row['image'],
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at']
            ];
        }
    }
    
    return $products;
}

function addProduct($name, $description, $price, $image = null) {
    if (empty($name) || empty($description) || empty($price)) {
        return false;
    }
    
    $conn = getDBConnection();
    
    $name = $conn->real_escape_string($name);
    $description = $conn->real_escape_string($description);
    $price = floatval($price);
    $image = $image ? $conn->real_escape_string($image) : null;
    
    if ($image) {
        $sql = "INSERT INTO products (name, description, price, image) VALUES ('$name', '$description', $price, '$image')";
    } else {
        $sql = "INSERT INTO products (name, description, price) VALUES ('$name', '$description', $price)";
    }
    
    if ($conn->query($sql)) {
        return true;
    }
    
    return false;
}

function deleteProduct($id) {
    $conn = getDBConnection();
    $id = intval($id);
    
    // Hapus gambar jika ada
    $product = getProductById($id);
    if ($product && !empty($product['image'])) {
        $imagePath = 'uploads/' . $product['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }
    
    $sql = "DELETE FROM products WHERE id = $id";
    
    if ($conn->query($sql)) {
        return true;
    }
    
    return false;
}

function updateProduct($id, $name, $description, $price, $image = null) {
    $conn = getDBConnection();
    
    $id = intval($id);
    $name = $conn->real_escape_string($name);
    $description = $conn->real_escape_string($description);
    $price = floatval($price);
    
    if ($image) {
        $product = getProductById($id);
        if ($product && !empty($product['image'])) {
            $oldImagePath = 'uploads/' . $product['image'];
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }
        
        $image = $conn->real_escape_string($image);
        $sql = "UPDATE products SET name = '$name', description = '$description', price = $price, image = '$image' WHERE id = $id";
    } else {
        $sql = "UPDATE products SET name = '$name', description = '$description', price = $price WHERE id = $id";
    }
    
    if ($conn->query($sql)) {
        return true;
    }
    
    return false;
}

function getProductById($id) {
    $conn = getDBConnection();
    $id = intval($id);
    
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

function uploadImage($file) {
    $uploadDir = 'uploads/';
    
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Tipe file tidak diizinkan. Hanya JPG, PNG, dan GIF.'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'Ukuran file terlalu besar. Maksimal 5MB.'];
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $targetPath = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'message' => 'Gagal mengupload file.'];
}

function formatPrice($price) {
    return CURRENCY . ' ' . number_format($price, 0, ',', '.');
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>