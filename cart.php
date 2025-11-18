<?php
session_start();
require_once 'config.php';
require_once 'db_config.php';
require_once 'functions.php';
require_once 'cart_functions.php';

// Cek customer_id di session, kalau belum ada buat temporary
if (!isset($_SESSION['customer_id'])) {
    $_SESSION['customer_id'] = 'guest_' . uniqid();
    $_SESSION['is_guest'] = true;
}

$customer_id = $_SESSION['customer_id'];
$message = '';
$messageType = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_to_cart':
                // Untuk guest, simpan di session dulu
                if ($_SESSION['is_guest']) {
                    if (!isset($_SESSION['cart'])) {
                        $_SESSION['cart'] = [];
                    }
                    $product_id = $_POST['product_id'];
                    if (isset($_SESSION['cart'][$product_id])) {
                        $_SESSION['cart'][$product_id]++;
                    } else {
                        $_SESSION['cart'][$product_id] = 1;
                    }
                    $message = 'Produk berhasil ditambahkan ke keranjang!';
                    $messageType = 'success';
                }
                break;
                
            case 'update_quantity':
                if ($_SESSION['is_guest']) {
                    $product_id = $_POST['product_id'];
                    $quantity = intval($_POST['quantity']);
                    if ($quantity > 0) {
                        $_SESSION['cart'][$product_id] = $quantity;
                    } else {
                        unset($_SESSION['cart'][$product_id]);
                    }
                } else {
                    updateCartQuantity($_POST['cart_id'], $_POST['quantity']);
                }
                $message = 'Keranjang berhasil diupdate!';
                $messageType = 'success';
                break;
                
            case 'remove_item':
                if ($_SESSION['is_guest']) {
                    $product_id = $_POST['product_id'];
                    unset($_SESSION['cart'][$product_id]);
                } else {
                    deleteCartItem($_POST['cart_id']);
                }
                $message = 'Produk berhasil dihapus dari keranjang!';
                $messageType = 'success';
                break;
        }
        
        header("Location: cart.php?msg=" . urlencode($message) . "&type=" . $messageType);
        exit();
    }
}

// Ambil message dari URL
if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
    $messageType = isset($_GET['type']) ? $_GET['type'] : 'info';
}

// Ambil cart items
$cart_items = [];
$cart_total = 0;

if ($_SESSION['is_guest'] && isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $product = getProductById($product_id);
        if ($product) {
            $product['quantity'] = $quantity;
            $product['cart_id'] = $product_id;
            $cart_items[] = $product;
            $cart_total += $product['price'] * $quantity;
        }
    }
} else {
    $cart_items = getCartItems($customer_id);
    $cart_total = getCartTotal($customer_id);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - <?php echo STORE_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <main class="container">
        <?php if (!empty($message)): ?>
            <div class="notification <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
                <button onclick="this.parentElement.style.display='none'" class="close-btn">&times;</button>
            </div>
        <?php endif; ?>
        
        <section class="cart-section">
            <h2>🛒 Keranjang Belanja</h2>
            
            <?php if (empty($cart_items)): ?>
                <div class="empty-cart">
                    <p>Keranjang belanja Anda masih kosong</p>
                    <a href="index.php" class="btn btn-primary">Mulai Belanja</a>
                </div>
            <?php else: ?>
                <div class="cart-container">
                    <div class="cart-items">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item">
                                <div class="item-info">
                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <p class="item-description"><?php echo htmlspecialchars($item['description']); ?></p>
                                    <p class="item-price"><?php echo formatPrice($item['price']); ?></p>
                                </div>
                                
                                <div class="item-actions">
                                    <form method="POST" class="quantity-form">
                                        <input type="hidden" name="action" value="update_quantity">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                        <label>Jumlah:</label>
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="99" onchange="this.form.submit()">
                                    </form>
                                    
                                    <p class="item-subtotal">Subtotal: <?php echo formatPrice($item['price'] * $item['quantity']); ?></p>
                                    
                                    <form method="POST" class="remove-form">
                                        <input type="hidden" name="action" value="remove_item">
                                        <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="cart-summary">
                        <h3>Ringkasan Belanja</h3>
                        <div class="summary-row">
                            <span>Total Item:</span>
                            <span><?php echo count($cart_items); ?> item</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total Harga:</span>
                            <span><?php echo formatPrice($cart_total); ?></span>
                        </div>
                        <a href="checkout.php" class="btn btn-primary btn-block">Lanjut ke Checkout</a>
                        <a href="index.php" class="btn btn-secondary btn-block">Lanjut Belanja</a>
                    </div>
                </div>
            <?php endif; ?>
        </section>
    </main>
    
    <?php include 'footer.php'; ?>
</body>
</html>