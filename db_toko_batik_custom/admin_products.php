<?php
include 'admin_header.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header("Location: admin_products.php");
}

$query = "SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id";
$products = mysqli_query($conn, $query);
?>
<h2>Manajemen Produk</h2>
<a href="admin_product_form.php" class="btn-add">+ Tambah Produk Baru</a>

<table>
    <tr>
        <th>Foto</th>
        <th>Nama Produk</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php while($p = mysqli_fetch_assoc($products)): ?>
    <tr>
        <td><img src="<?= !empty($p['image']) ? 'uploads/'.$p['image'] : 'https://placehold.co/100x100?text=Foto'; ?>" width="50" height="50" style="object-fit:cover;"></td>
        <td><?= $p['name']; ?></td>
        <td><?= $p['category_name']; ?></td>
        <td>Rp <?= number_format($p['price'], 0, ',', '.'); ?></td>
        <td><?= $p['stock']; ?></td>
        <td>
            <a href="admin_product_form.php?id=<?= $p['id']; ?>" class="btn-edit">Edit</a>
            <a href="admin_products.php?delete=<?= $p['id']; ?>" class="btn-delete" onclick="return confirm('Hapus produk ini?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>
</body>
</html>