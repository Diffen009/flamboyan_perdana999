<form method="POST" action="index.php" class="product-form" enctype="multipart/form-data">
    <input type="hidden" name="action" value="add">
    
    <div class="form-group">
        <label for="name">Nama Produk:</label>
        <input type="text" id="name" name="name" required>
    </div>
    
    <div class="form-group">
        <label for="description">Deskripsi:</label>
        <textarea id="description" name="description" rows="3" required></textarea>
    </div>
    
    <div class="form-group">
        <label for="price">Harga (Rp):</label>
        <input type="number" id="price" name="price" min="0" step="1000" required>
    </div>
    
    <div class="form-group">
        <label for="image">Gambar Produk:</label>
        <input type="file" id="image" name="image" accept="image/*">
        <small style="color: #666; display: block; margin-top: 5px;">Format: JPG, PNG, GIF. Maksimal 5MB.</small>
    </div>
    
    <button type="submit" class="btn btn-primary">Tambah Produk</button>
</form>