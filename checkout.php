<?php
session_start();
require_once 'config.php';
require_once 'db_config.php';
require_once 'functions.php';
require_once 'cart_functions.php';
require_once 'order_functions.php';

// Cek apakah ada item di keranjang
$cart_items = [];
$cart_total = 0;

if (isset($_SESSION['is_guest']) && isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        $product = getProductById($product_id);
        if ($product) {
            $product['quantity'] = $quantity;
            $cart_items[] = $product;
            $cart_total += $product['price'] * $quantity;
        }
    }
}

if (empty($cart_items)) {
    header("Location: cart.php");
    exit();
}

$message = '';
$messageType = '';

// Handle checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'checkout') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $payment_method = $_POST['payment_method'];
    $notes = trim($_POST['notes']);
    
    // Validasi
    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($payment_method)) {
        $message = 'Mohon lengkapi semua data!';
        $messageType = 'error';
    } else {
        // Buat atau ambil customer
        $customer_id = createOrGetCustomer($name, $email, $phone, $address);
        
        if ($customer_id) {
            // Pindahkan cart dari session ke database
            $conn = getDBConnection();
            foreach ($cart_items as $item) {
                $product_id = $item['id'];
                $quantity = $item['quantity'];
                
                $check = $conn->query("SELECT * FROM cart WHERE customer_id = $customer_id AND product_id = $product_id");
                if ($check && $check->num_rows > 0) {
                    $conn->query("UPDATE cart SET quantity = quantity + $quantity WHERE customer_id = $customer_id AND product_id = $product_id");
                } else {
                    $conn->query("INSERT INTO cart (customer_id, product_id, quantity) VALUES ($customer_id, $product_id, $quantity)");
                }
            }
            
            // Update session
            $_SESSION['customer_id'] = $customer_id;
            $_SESSION['is_guest'] = false;
            unset($_SESSION['cart']);
            
            // Buat order
            $order_id = createOrder($customer_id, $payment_method, $notes);
            
            if ($order_id) {
                header("Location: order_success.php?order_id=$order_id");
                exit();
            } else {
                $message = 'Gagal membuat pesanan!';
                $messageType = 'error';
            }
        } else {
            $message = 'Gagal menyimpan data customer!';
            $messageType = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo STORE_NAME; ?></title>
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
        
        <section class="checkout-section">
            <h2>📝 Checkout Pesanan</h2>
            
            <div class="checkout-container">
                <div class="checkout-form">
                    <h3>Data Pembeli</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="checkout">
                        
                        <div class="form-group">
                            <label>Nama Lengkap *</label>
                            <input type="text" name="name" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" required>
                        </div>
                        
                        <div class="form-group">
                            <label>No. WhatsApp *</label>
                            <input type="text" name="phone" placeholder="08xxxx" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Alamat Lengkap *</label>
                            <textarea name="address" rows="3" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Metode Pembayaran *</label>
                            <select name="payment_method" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="cod">COD (Bayar di Tempat)</option>
                                <option value="ewallet">E-Wallet (OVO/GoPay/Dana)</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Catatan (Opsional)</label>
                            <textarea name="notes" rows="2" placeholder="Catatan untuk pesanan..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">Buat Pesanan</button>
                        <a href="cart.php" class="btn btn-secondary btn-block">Kembali ke Keranjang</a>
                    </form>
                </div>
                
                <div class="order-summary">
                    <h3>Ringkasan Pesanan</h3>
                    
                    <?php foreach ($cart_items as $item): ?>
                        <div class="summary-item">
                            <div>
                                <p class="item-name"><?php echo htmlspecialchars($item['name']); ?></p>
                                <p class="item-qty"><?php echo $item['quantity']; ?> x <?php echo formatPrice($item['price']); ?></p>
                            </div>
                            <p class="item-total"><?php echo formatPrice($item['price'] * $item['quantity']); ?></p>
                        </div>
                    <?php endforeach; ?>
                    
                    <hr>
                    
                    <div class="summary-row total">
                        <span>Total Pembayaran:</span>
                        <span><?php echo formatPrice($cart_total); ?></span>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include 'footer.php'; ?>
</body>
</html>