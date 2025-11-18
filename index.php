<?php
session_start();
require_once 'config.php';
require_once 'db_config.php';
require_once 'functions.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isAdminLoggedIn()) {
        header("Location: login.php");
        exit();
    }
    
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $imageName = null;
                
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $uploadResult = uploadImage($_FILES['image']);
                    if ($uploadResult['success']) {
                        $imageName = $uploadResult['filename'];
                    } else {
                        $message = $uploadResult['message'];
                        $messageType = 'error';
                        break;
                    }
                }
                
                if (addProduct($_POST['name'], $_POST['description'], $_POST['price'], $imageName)) {
                    $message = 'Produk berhasil ditambahkan!';
                    $messageType = 'success';
                } else {
                    $message = 'Gagal menambahkan produk!';
                    $messageType = 'error';
                }
                break;
                
            case 'delete':
                if (deleteProduct($_POST['id'])) {
                    $message = 'Produk berhasil dihapus!';
                    $messageType = 'success';
                } else {
                    $message = 'Gagal menghapus produk!';
                    $messageType = 'error';
                }
                break;
                
            case 'update':
                $imageName = null;
                
                // Handle upload gambar baru
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $uploadResult = uploadImage($_FILES['image']);
                    if ($uploadResult['success']) {
                        $imageName = $uploadResult['filename'];
                    } else {
                        $message = $uploadResult['message'];
                        $messageType = 'error';
                        break;
                    }
                }
                
                if (updateProduct($_POST['id'], $_POST['name'], $_POST['description'], $_POST['price'], $imageName)) {
                    $message = 'Produk berhasil diupdate!';
                    $messageType = 'success';
                } else {
                    $message = 'Gagal mengupdate produk!';
                    $messageType = 'error';
                }
                break;
        }
        
        header("Location: index.php?msg=" . urlencode($message) . "&type=" . $messageType);
        exit();
    }
}

if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
    $messageType = isset($_GET['type']) ? $_GET['type'] : 'info';
}

$products = getAllProducts();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo STORE_NAME; ?></title>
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
        
        <section class="intro">
            <h2>Selamat Datang</h2>
            <p>Kami menyediakan berbagai macam perhiasan khas daerah yang terbuat dari batu permata pilihan, hasil karya tangan pengrajin lokal terbaik.</p>
        </section>

        <?php if (isAdminLoggedIn()): ?>
        <section class="add-product">
            <h2>Tambah Produk Baru</h2>
            <?php include 'form_add.php'; ?>
        </section>
        <?php endif; ?>

        <section class="products" id="products">
            <h2>Koleksi Produk Kami</h2>
            <?php if (count($products) > 0): ?>
                <div class="product-grid">
                    <?php foreach ($products as $id => $product): ?>
                        <?php include 'product_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="no-products">Belum ada produk. Silakan tambahkan produk baru.</p>
            <?php endif; ?>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>