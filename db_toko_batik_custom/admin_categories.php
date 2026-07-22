<?php
include 'admin_header.php';

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$name')");
    header("Location: admin_categories.php");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
    header("Location: admin_categories.php");
}

$categories = mysqli_query($conn, "SELECT * FROM categories");
?>
<h2>Manajemen Kategori</h2>
<form method="POST" style="margin-bottom: 20px;">
    <input type="text" name="name" placeholder="Nama Kategori Baru" required style="padding: 8px; width: 250px;">
    <button type="submit" name="add" class="btn-add" style="border:none; cursor:pointer;">+ Tambah Kategori</button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>
    <?php while($c = mysqli_fetch_assoc($categories)): ?>
    <tr>
        <td><?= $c['id']; ?></td>
        <td><?= $c['name']; ?></td>
        <td>
            <a href="admin_categories.php?delete=<?= $c['id']; ?>" class="btn-delete" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>
</body>
</html>