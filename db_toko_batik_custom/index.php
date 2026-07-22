<?php
include 'config.php';
$query = "SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Batik Online - Katalog</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f4f4; }
        header { background: #800000; color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
        header a { color: white; text-decoration: none; font-weight: bold; }
        .container { width: 90%; margin: 20px auto; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 20px; }
        .card { background: white; border-radius: 8px; padding: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        .card img { width: 100%; height: 180px; object-fit: cover; border-radius: 5px; }
        .price { color: #800000; font-weight: bold; font-size: 1.1em; margin: 10px 0; }
        .btn { display: inline-block; padding: 8px 15px; background: #27ae60; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>
    <header>
        <h2>Toko Batik Online</h2>
        <a href="login.php">Login Admin</a>
    </header>
    <div class="container">
        <h3>Katalog Produk Batik</h3>
        <div class="grid">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <img src="<?= (!empty($row['image']) && file_exists('uploads/'.$row['image'])) ? 'uploads/'.$row['image'] : 'https://placehold.co/400x300?text=Foto+Belum+Ada'; ?>" alt="<?= $row['name']; ?>">
                <p><small>Kategori: <?= $row['category_name']; ?></small></p>
                <div class="price">Rp <?= number_format($row['price'], 0, ',', '.'); ?></div>
                <p>Stok: <?= $row['stock']; ?></p>
                <a href="detail.php?id=<?= $row['id']; ?>" class="btn">Lihat Detail & Beli</a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>