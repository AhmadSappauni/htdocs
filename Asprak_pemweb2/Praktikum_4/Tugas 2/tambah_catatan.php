<?php
include 'controller.php';

$database = new Database();
$catatan = new Catatan($database);
$users = $catatan->getUsers();
$categories = $catatan->getCategories();

// Proses Tambah Catatan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $category_id = $_POST['category_id'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];

    if ($catatan->tambahCatatan($user_id, $category_id, $tanggal, $keterangan)) {
        echo "<script>alert('Catatan berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan catatan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Catatan</title>
</head>
<body>
    <h2>Tambah Catatan</h2>
    <a href="index.php">🔙 Kembali ke Catatan Harian</a>
    
    <form method="POST" action="">
        <label for="user">Pengguna:</label>
        <select name="user_id" required>
            <?php while ($user = $users->fetch_assoc()) { ?>
                <option value="<?= htmlspecialchars($user['id']) ?>">
                    <?= htmlspecialchars($user['nama']) ?>
                </option>
            <?php } ?>
        </select>
        <br>

        <label for="category">Kategori:</label>
        <select name="category_id" required>
            <?php while ($category = $categories->fetch_assoc()) { ?>
                <option value="<?= htmlspecialchars($category['id']) ?>">
                    <?= htmlspecialchars($category['nama']) ?>
                </option>
            <?php } ?>
        </select>
        <br>

        <label for="tanggal">Tanggal:</label>
        <input type="date" name="tanggal" required><br>

        <label for="keterangan">Keterangan:</label>
        <input type="text" name="keterangan" required><br>

        <button type="submit">Tambah Catatan</button>
    </form>
</body>
</html>
