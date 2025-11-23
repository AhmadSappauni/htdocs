<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Tambah Barang</title>
</head>
<body>
<h2>Tambah Barang</h2>
<a href="index.php">← Kembali</a>
<br><br>

<form method="POST">
  Nama Barang: <input type="text" name="nama" required><br><br>
  Harga: <input type="number" name="harga" required><br><br>
  Kategori:
  <select name="kategori">
    <?php
    $kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
    while ($row = mysqli_fetch_assoc($kategori)) {
        echo "<option value='{$row['id_kategori']}'>{$row['nama_kategori']}</option>";
    }
    ?>
  </select><br><br>
  <input type="submit" name="simpan" value="Simpan">
</form>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    $query = "INSERT INTO barang (nama_barang, harga, id_kategori)
              VALUES ('$nama', '$harga', '$kategori')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?pesan=Data berhasil disimpan!");
    } else {
        echo "<p style='color:red;'>Terjadi kesalahan saat menyimpan data.</p>";
    }
}
?>
</body>
</html>
