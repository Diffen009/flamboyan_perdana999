<header class="header">
    <div class="container">
        <h1><?php echo STORE_NAME; ?></h1>
        <p class="tagline">Kerajinan Batu Permata Dan Khas Daerah</p>
    </div>
</header>

<nav class="navbar">
    <div class="container">
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="#products">Produk</a></li>
            <li><a href="#contact">Kontak</a></li>
            <?php if (isAdminLoggedIn()): ?>
                <li style="margin-left: auto;"><a href="logout.php">Logout (<?php echo $_SESSION['admin_username']; ?>)</a></li>
            <?php else: ?>
                <li style="margin-left: auto;"><a href="login.php">Login Admin</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>