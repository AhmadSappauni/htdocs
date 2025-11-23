<?php
session_start();

if (!isset($_SESSION['names'])) {
    $_SESSION['names'] = ["Yusran"];
}
$message = "";

function clean($s) {
    return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8');
}

$editIndex = isset($_GET['edit']) ? (int) $_GET['edit'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Code untuk Tambah
    if (isset($_POST['name']) && !isset($_POST['update'])) {
        $input = clean($_POST['name']);
        if ($input !== '') {
            $_SESSION['names'][] = $input;
            $message = "Nama berhasil ditambahkan.";
        } else {
            $message = "Nama tidak boleh kosong.";
        }
    }

    // Code untuk Hapus
    if (isset($_POST['delete'])) {
        $index = (int) $_POST['delete'];
        if (isset($_SESSION['names'][$index])) {
            unset($_SESSION['names'][$index]);
            $_SESSION['names'] = array_values($_SESSION['names']);
            $message = "Nama berhasil dihapus.";
        }
    }

    // Code untuk Edit
    if (isset($_POST['update'])) {
        $idx = (int) $_POST['index'];
        $newName = clean($_POST['newname'] ?? '');
        if ($newName === '') {
            $message = "Nama baru tidak boleh kosong.";
            $_SESSION['message'] = $message;
            header("Location: " . strtok($_SERVER['REQUEST_URI'], '?') . "?edit=" . $idx);
            exit;
        }
        if (isset($_SESSION['names'][$idx])) {
            $_SESSION['names'][$idx] = $newName;
            $message = "Nama berhasil diperbarui.";
        }
    }

    $_SESSION['message'] = $message;
    header("Location: " . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

// VIEW DATA
$names = $_SESSION['names'];
$message = $_SESSION['message'] ?? "";
unset($_SESSION['message']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Presensi</title>
<style>

</style>
</head>
<body>

<div class="wrap">
    <h2>Presensi Sederhana</h2>

    <?php if ($message): ?>
        <div class="alert"><?= $message ?></div>
    <?php endif; ?>

    <div class="top-form">
        <form method="post" class="row" autocomplete="off">
            <input type="text" name="name" placeholder="Masukkan nama baru...">
            <button type="submit">Tambah</button>
        </form>
    </div>

    <h2>Daftar Nama</h2>
    <?php if (!empty($names)): ?>
        <ul>
            <?php foreach ($names as $i => $n): ?>
                <li>
                    <?php if ($editIndex !== null && $editIndex === $i): ?>

                        <!-- MODE EDIT -->
                        <form method="post" class="edit-form" autocomplete="off">
                            <input type="hidden" name="index" value="<?= $i ?>">
                            <input type="text" name="newname" value="<?= $n ?>" autofocus>
                            <button type="submit" name="update" value="1">Simpan</button>
                            <a class="link-btn ghost" href="<?= htmlspecialchars(strtok($_SERVER['REQUEST_URI'], '?')) ?>">Batal</a>
                        </form>
                    <?php else: ?>

                        <!-- MODE NORMAL -->
                        <span class="name"><?= $n ?></span>
                        <div class="actions">
                            <a class="link-btn" href="<?= htmlspecialchars(strtok($_SERVER['REQUEST_URI'], '?')) . '?edit=' . $i ?>">Edit</a>
                            <form method="post" onsubmit="return confirm('Yakin hapus <?= $n ?>?');">
                                <button class="danger" type="submit" name="delete" value="<?= $i ?>">Hapus</button>
                            </form>
                        </div>

                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Belum ada input.</p>
    <?php endif; ?>

</div>
</body>
</html>
