<?php
include 'admin_header.php';

$query = "SELECT o.*, p.name as product_name FROM orders o JOIN products p ON o.product_id = p.id ORDER BY o.created_at DESC";
$orders = mysqli_query($conn, $query);
?>
<h2>Daftar Pesanan (Order Masuk)</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Tanggal</th>
        <th>Nama Pemesan</th>
        <th>No. HP</th>
        <th>Alamat</th>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Total Harga</th>
    </tr>
    <?php while($o = mysqli_fetch_assoc($orders)): ?>
    <tr>
        <td>#ORD-<?= $o['id']; ?></td>
        <td><?= $o['created_at']; ?></td>
        <td><?= $o['customer_name']; ?></td>
        <td><?= $o['customer_phone']; ?></td>
        <td><?= $o['customer_address']; ?></td>
        <td><?= $o['product_name']; ?></td>
        <td><?= $o['qty']; ?></td>
        <td>Rp <?= number_format($o['total_price'], 0, ',', '.'); ?></td>
    </tr>
    <?php endwhile; ?>
</table>
</div>
</body>
</html>