<?php
include 'admin_header.php';

$id = $_GET['id'] ?? null;
$product = ['name' => '', 'category_id' => '', 'price' => '', 'stock' => '', 'description' => '', 'image' => ''];

if ($id) {
    $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $id"));
}

if (isset($_POST['save'])) {
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $category_id = $_POST['category_id'];
    $price       = $_POST['price'];
    $stock       = $_POST['stock'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $image_name = $product['image']; // Pakai gambar lama jika tidak diubah

    // Cek jika ada file gambar baru yang diunggah
    if (!empty($_FILES['image']['name'])) {
        $filename   = $_FILES['image']['name'];
        $tmp_name   = $_FILES['image']['tmp_name'];
        $ext        = pathinfo($filename, PATHINFO_EXTENSION);
        $allowed    = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array(strtolower($ext), $allowed)) {
            // Beri nama unik agar gambar tidak saling menimpa
            $image_name = time() . '_' . rand(100, 999) . '.' . $ext;
            
            // Buat folder uploads jika belum ada
            if (!is_dir('uploads')) {
                mkdir('uploads', 0777, true);
            }

            // Hapus gambar lama jika ada saat edit
            if ($id && !empty($product['image']) && file_exists('uploads/' . $product['image'])) {
                unlink('uploads/' . $product['image']);
            }

            move_uploaded_file($tmp_name, 'uploads/' . $image_name);
        }
    }

    if ($id) {
        $sql = "UPDATE products SET category_id='$category_id', name='$name', price='$price', stock='$stock', description='$description', image='$image_name' WHERE id=$id";
    } else {
        $sql = "INSERT INTO products (category_id, name, price, stock, description, image) VALUES ('$category_id', '$name', '$price', '$stock', '$description', '$image_name')";
    }
    
    mysqli_query($conn, $sql);
    header("Location: admin_products.php");
    exit;
}

$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<h2><?= $id ? 'Edit' : 'Tambah'; ?> Produk</h2>

<form method="POST" enctype="multipart/form-data" style="max-width: 500px;">
    <label><strong>Nama Produk:</strong></label><br>
    <input type="text" name="name" value="<?= $product['name']; ?>" required style="width:100%; margin-bottom:10px; padding: 8px;"><br>
    
    <label><strong>Kategori:</strong></label><br>
    <select name="category_id" required style="width:100%; margin-bottom:10px; padding: 8px;">
        <option value="">-- Pilih Kategori --</option>
        <?php while($c = mysqli_fetch_assoc($categories)): ?>
            <option value="<?= $c['id']; ?>" <?= $c['id'] == $product['category_id'] ? 'selected' : ''; ?>><?= $c['name']; ?></option>
        <?php endwhile; ?>
    </select><br>

    <label><strong>Harga (Rp):</strong></label><br>
    <input type="number" name="price" value="<?= $product['price']; ?>" required style="width:100%; margin-bottom:10px; padding: 8px;"><br>

    <label><strong>Stok:</strong></label><br>
    <input type="number" name="stock" value="<?= $product['stock']; ?>" required style="width:100%; margin-bottom:10px; padding: 8px;"><br>

    <label><strong>Deskripsi Produk:</strong></label><br>
    <textarea name="description" rows="4" style="width:100%; margin-bottom:10px; padding: 8px;"><?= $product['description']; ?></textarea><br>

    <label><strong>Foto Produk:</strong></label><br>
    <?php if(!empty($product['image']) && file_exists('uploads/'.$product['image'])): ?>
        <div style="margin-bottom: 10px;">
            <img src="uploads/<?= $product['image']; ?>" width="120" style="border-radius: 5px; border: 1px solid #ccc;"><br>
            <small><i>Foto saat ini</i></small>
        </div>
    <?php endif; ?>
    <input type="file" name="image" accept="image/*" style="margin-bottom:15px;"><br>

    <button type="submit" name="save" class="btn-add" style="border:none; cursor:pointer;">Simpan Produk</button>
    <a href="admin_products.php" style="margin-left: 10px; color: #666; text-decoration: none;">Batal</a>
</form>

</div>
</body>
</html>