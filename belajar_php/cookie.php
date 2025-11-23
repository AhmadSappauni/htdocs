<?php
// -------------------- SETUP --------------------
// Set cookie baru jika tombol diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1️⃣ Membuat cookie
    if (isset($_POST['action']) && $_POST['action'] === 'set_cookie') {
        $warna = $_POST['warna'] ?? 'putih';
        // Cookie berlaku 1 jam (3600 detik)
        setcookie('tema', $warna, time() + 3600);
        header("Location: " . $_SERVER['REQUEST_URI']); // refresh
        exit;
    }

    // 2️⃣ Menghapus cookie
    if (isset($_POST['action']) && $_POST['action'] === 'delete_cookie') {
        setcookie('tema', '', time() - 3600); // kadaluarsa
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }
}

// -------------------- DATA --------------------
$warna_tema = $_COOKIE['tema'] ?? 'putih';

// Warna latar belakang menyesuaikan cookie
$bg = match($warna_tema) {
    'biru' => '#dbeafe',
    'hijau' => '#dcfce7',
    'kuning' => '#fef9c3',
    default => '#ffffff',
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cookie Playground</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: <?= $bg ?>;
        transition: background 0.3s;
        padding: 40px;
    }
    .card { background: #fff; border-radius: 10px; padding: 20px; max-width: 400px; margin: auto; box-shadow: 0 0 10px #ccc; }
    button { padding: 8px 12px; margin-top: 8px; }
    select { padding: 6px; }
    .info { font-size: 0.9rem; color: #555; }
</style>
</head>
<body>
<div class="card">
    <h2>Praktik Cookie</h2>
    <p>Pilih warna tema di bawah ini, lalu refresh halaman. Cookie akan menyimpan pilihan kamu di browser.</p>

    <form method="post">
        <select name="warna">
            <option value="putih">Putih (default)</option>
            <option value="biru">Biru</option>
            <option value="hijau">Hijau</option>
            <option value="kuning">Kuning</option>
        </select>
        <input type="hidden" name="action" value="set_cookie">
        <button type="submit">Simpan Tema</button>
    </form>

    <form method="post" style="margin-top: 10px;">
        <input type="hidden" name="action" value="delete_cookie">
        <button type="submit">Hapus Cookie</button>
    </form>

    <h3>Status Cookie:</h3>
    <?php if (isset($_COOKIE['tema'])): ?>
        <p>Cookie <b>tema</b> aktif dengan nilai: <b><?= htmlspecialchars($_COOKIE['tema']) ?></b></p>
    <?php else: ?>
        <p><i>Belum ada cookie yang disimpan.</i></p>
    <?php endif; ?>
</div>
</body>
</html>
