<div class="product-card">
    <div class="product-info">
        <h3><?php echo $product['name']; ?></h3>
        <p class="product-description"><?php echo $product['description']; ?></p>
        <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
    </div>
    
    <div class="product-actions">
        <form method="POST" action="cart.php" style="display:inline;">
            <input type="hidden" name="action" value="add_to_cart">
            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
            <button type="submit" class="btn btn-cart">🛒 Tambah ke Keranjang</button>
        </form>
        
        <button onclick="showEditForm(<?php echo $id; ?>, '<?php echo addslashes($product['name']); ?>', '<?php echo addslashes($product['description']); ?>', <?php echo $product['price']; ?>)" class="btn btn-edit">Edit</button>
        
        <form method="POST" action="index.php" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <button type="submit" class="btn btn-delete">Hapus</button>
        </form>
    </div>
    
    <div id="edit-form-<?php echo $id; ?>" class="edit-form" style="display:none;">
        <form method="POST" action="index.php">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            
            <div class="form-group">
                <label>Nama Produk:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Deskripsi:</label>
                <textarea name="description" rows="2" required><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Harga (Rp):</label>
                <input type="number" name="price" value="<?php echo $product['price']; ?>" min="0" step="1000" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan</button>
            <button type="button" onclick="hideEditForm(<?php echo $id; ?>)" class="btn btn-secondary">Batal</button>
        </form>
    </div>
</div>

<script>
function showEditForm(id, name, desc, price) {
    document.getElementById('edit-form-' + id).style.display = 'block';
}

function hideEditForm(id) {
    document.getElementById('edit-form-' + id).style.display = 'none';
}
</script>