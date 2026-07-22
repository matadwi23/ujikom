<?php
include 'config.php';
$id = $_GET['id'];
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = $id"));

if (isset($_POST['order'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $qty = $_POST['qty'];
    $total = $product['price'] * $qty;

    if ($qty <= $product['stock']) {
        mysqli_query($conn, "INSERT INTO orders (product_id, customer_name, customer_phone, customer_address, qty, total_price) VALUES ('$id', '$name', '$phone', '$address', '$qty', '$total')");
        mysqli_query($conn, "UPDATE products SET stock = stock - $qty WHERE id = $id");
        echo "<script>alert('Pesanan Berhasil dikirim!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Stok tidak mencukupi!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail - <?= $product['name']; ?></title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        .box { background: white; max-width: 600px; margin: auto; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .box img { width: 100%; height: 250px; object-fit: cover; border-radius: 5px; }
        input, textarea { width: 100%; margin-bottom: 10px; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #800000; color: white; padding: 10px; border: none; width: 100%; cursor: pointer; font-weight: bold; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="box">
        <a href="index.php">&larr; Kembali ke Katalog</a>
        <h2><?= $product['name']; ?></h2>
        <img src="<?= !empty($product['image']) ? 'uploads/'.$product['image'] : 'https://placehold.co/400x300?text=Foto+Batik'; ?>">
        <p><strong>Harga:</strong> Rp <?= number_format($product['price'], 0, ',', '.'); ?></p>
        <p><strong>Stok Tersedia:</strong> <?= $product['stock']; ?></p>
        <p><strong>Deskripsi:</strong> <?= $product['description']; ?></p>
        <hr>
        <h3>Formulir Pemesanan</h3>
        <form method="POST">
            <input type="text" name="name" placeholder="Nama Lengkap" required>
            <input type="text" name="phone" placeholder="No. WhatsApp/HP" required>
            <textarea name="address" placeholder="Alamat Pengiriman" required></textarea>
            <label>Jumlah Beli:</label>
            <input type="number" name="qty" min="1" max="<?= $product['stock']; ?>" value="1" required>
            <button type="submit" name="order">Kirim Pesanan</button>
        </form>
    </div>
</body>
</html>