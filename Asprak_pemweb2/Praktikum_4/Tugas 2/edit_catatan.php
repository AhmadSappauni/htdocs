<?php
include 'controller.php';

$database = new Database();
$catatan = new Catatan($database);
$users = $catatan->getUsers();
$categories = $catatan->getCategories();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = $database->conn->query("SELECT * FROM catatan WHERE id = '$id'");
    $data = $query->fetch_assoc();
}

// Proses update data setelah form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $user_id = $_POST['user_id'];
    $category_id = $_POST['category_id'];
    $tanggal = $_POST['tanggal'];
    $keterangan = $_POST['keterangan'];

    if ($catatan->editCatatan($id, $user_id, $category_id, $tanggal, $keterangan)) {
        echo "<script>alert('Catatan berhasil diperbarui!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui catatan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Catatan</title>
</head>
<body>
    <h2>Edit Catatan</h2>
    <a href="index.php">🔙 Kembali ke Catatan Harian</a>

    <form method="POST" action="">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">

        <label for="user">Pengguna:</label>
        <select name="user_id" required>
            <?php while ($user = $users->fetch_assoc()) { ?>
                <option value="<?= $user['id'] ?>" <?= ($data['user_id'] == $user['id']) ? 'selected' : '' ?>><?= $user['nama'] ?></option>
            <?php } ?>
        </select>
        <br>

        <label for="category">Kategori:</label>
        <select name="category_id" required>
            <?php while ($category = $categories->fetch_assoc()) { ?>
                <option value="<?= $category['id'] ?>" <?= ($data['category_id'] == $category['id']) ? 'selected' : '' ?>><?= $category['nama'] ?></option>
            <?php } ?>
        </select>
        <br>

        <label for="tanggal">Tanggal:</label>
        <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" required><br>

        <label for="keterangan">Keterangan:</label>
        <input type="text" name="keterangan" value="<?= $data['keterangan'] ?>" required><br>

        <button type="submit">Simpan Perubahan</button>
    </form>
</body>
</html>
