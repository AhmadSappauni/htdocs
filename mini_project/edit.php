<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Barang</title>
</head>
<body>
<h2>Edit Barang</h2>
<a href="index.php">← Kembali</a>
<br><br>

<?php
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang='$id'");
$row = mysqli_fetch_assoc($data);
?>

<form method="POST">
  Nama Barang: <input type="text" name="nama" value="<?= $row['nama_barang'] ?>" required><br><br>
  Harga: <input type="number" name="harga" value="<?= $row['harga'] ?>" required><br><br>
  Kategori:
  <select name="kategori">
    <?php
    $kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
    while ($k = mysqli_fetch_assoc($kategori)) {
        $selected = ($k['id_kategori'] == $row['id_kategori']) ? 'selected' : '';
        echo "<option value='{$k['id_kategori']}' $selected>{$k['nama_kategori']}</option>";
    }
    ?>
  </select><br><br>
  <input type="submit" name="update" value="Update">
</form>

<?php
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    $query = "UPDATE barang SET nama_barang='$nama', harga='$harga', id_kategori='$kategori' WHERE id_barang='$id'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?pesan=Data berhasil diperbarui!");
    } else {
        echo "<p style='color:red;'>Gagal memperbarui data.</p>";
    }
}
?>
</body>
</html>
