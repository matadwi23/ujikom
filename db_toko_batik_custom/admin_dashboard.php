<?php
include 'admin_header.php';

$total_products = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));
$total_categories = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM categories"));
$total_orders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));
?>
<h2>Dashboard Admin</h2>
<p>Selamat datang, <strong><?= $_SESSION['admin']; ?></strong>!</p>

<div style="display: flex; gap: 20px; margin-top: 20px;">
    <div style="background: #e3f2fd; padding: 20px; flex: 1; border-radius: 5px;">
        <h3>Total Produk</h3>
        <p style="font-size: 28px; font-weight: bold; color: #1976d2; margin: 0;"><?= $total_products; ?></p>
    </div>
    <div style="background: #e8f5e9; padding: 20px; flex: 1; border-radius: 5px;">
        <h3>Total Kategori</h3>
        <p style="font-size: 28px; font-weight: bold; color: #388e3c; margin: 0;"><?= $total_categories; ?></p>
    </div>
    <div style="background: #fff3e0; padding: 20px; flex: 1; border-radius: 5px;">
        <h3>Total Pesanan Masuk</h3>
        <p style="font-size: 28px; font-weight: bold; color: #f57c00; margin: 0;"><?= $total_orders; ?></p>
    </div>
</div>
</div>
</body>
</html>