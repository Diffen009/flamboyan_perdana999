<?php
session_start();
require_once 'config.php';
require_once 'db_config.php';
require_once 'functions.php';
require_once 'order_functions.php';

if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = intval($_GET['order_id']);
$order = getOrderDetails($order_id);
$order_items = getOrderItems($order_id);

if (!$order) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - <?php echo STORE_NAME; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <main class="container">
        <section class="success-section">
            <div class="success-icon">✅</div>
            <h2>Pesanan Berhasil Dibuat!</h2>
            <p class="success-message">Terima kasih telah berbelanja di <?php echo STORE_NAME; ?></p>
            
            <div class="order-details-box">
                <h3>Detail Pesanan</h3>
                
                <div class="detail-row">
                    <span>Nomor Pesanan:</span>
                    <strong><?php echo $order['order_number']; ?></strong>
                </div>
                
                <div class="detail-row">
                    <span>Tanggal:</span>
                    <span><?php echo date('d F Y H:i', strtotime($order['created_at'])); ?></span>
                </div>
                
                <div class="detail-row">
                    <span>Status:</span>
                    <span class="status-badge <?php echo $order['status']; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </div>
                
                <hr>
                
                <h4>Data Pembeli</h4>
                <p><strong>Nama:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                <p><strong>No. HP:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($order['address'])); ?></p>
                
                <hr>
                
                <h4>Produk yang Dipesan</h4>
                <?php foreach ($order_items as $item): ?>
                    <div class="order-item-row">
                        <div>
                            <p class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></p>
                            <p class="item-qty"><?php echo $item['quantity']; ?> x <?php echo formatPrice($item['price']); ?></p>
                        </div>
                        <p class="item-subtotal"><?php echo formatPrice($item['subtotal']); ?></p>
                    </div>
                <?php endforeach; ?>
                
                <hr>
                
                <div class="detail-row total-row">
                    <span>Total Pembayaran:</span>
                    <strong><?php echo formatPrice($order['total_amount']); ?></strong>
                </div>
                
                <div class="detail-row">
                    <span>Metode Pembayaran:</span>
                    <strong><?php echo ucfirst($order['payment_method']); ?></strong>
                </div>
                
                <?php if (!empty($order['notes'])): ?>
                    <div class="notes-box">
                        <strong>Catatan:</strong>
                        <p><?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="contact-info-box">
                <h4>📞 Informasi Pembayaran</h4>
                <p>Silakan hubungi kami via WhatsApp untuk konfirmasi pembayaran:</p>
                <a href="https://wa.me/<?php echo str_replace(['-', ' ', '+'], '', STORE_PHONE); ?>?text=Halo, saya ingin konfirmasi pesanan <?php echo $order['order_number']; ?>" 
                   target="_blank" 
                   class="btn btn-success btn-block">
                    💬 Chat via WhatsApp
                </a>
                <p class="store-phone">atau hubungi: <?php echo STORE_PHONE; ?></p>
            </div>
            
            <a href="index.php" class="btn btn-primary">Kembali ke Beranda</a>
        </section>
    </main>
    
    <?php include 'footer.php'; ?>
</body>
</html>