<?php
// -------------------- SETUP --------------------
session_start();

// Flash message sederhana
if (!isset($_SESSION['__flash'])) $_SESSION['__flash'] = null;
function set_flash($msg) { $_SESSION['__flash'] = $msg; }
function get_flash() { $m = $_SESSION['__flash']; $_SESSION['__flash'] = null; return $m; }

// Helper output aman
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function dump_session(array $arr){
    // Pretty-print isi $_SESSION tanpa risiko XSS
    $export = var_export($arr, true);
    return '<pre style="white-space:pre-wrap;margin:0">'.e($export).'</pre>';
}

// -------------------- INISIAL DATA --------------------
if (!isset($_SESSION['visit_count'])) $_SESSION['visit_count'] = 0;
if (!isset($_SESSION['user']))        $_SESSION['user'] = null;     // contoh data login
if (!isset($_SESSION['theme']))       $_SESSION['theme'] = 'light';  // preferensi contoh
if (!isset($_SESSION['last_activity'])) $_SESSION['last_activity'] = time();

// Hitung kunjungan (per request GET)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $_SESSION['visit_count']++;
}

// -------------------- AKSI (POST) --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            set_flash('Nama wajib diisi.');
        } else {
            $_SESSION['user'] = $name;
            set_flash('Login berhasil sebagai: '.$name);
        }
    }

    if ($action === 'logout') {
        $_SESSION['user'] = null;
        set_flash('Kamu sudah logout.');
    }

    if ($action === 'toggle_theme') {
        $_SESSION['theme'] = ($_SESSION['theme'] === 'light') ? 'dark' : 'light';
        set_flash('Tema diubah ke: '.$_SESSION['theme']);
    }

    if ($action === 'regenerate_id') {
        // Praktik baik keamanan: ganti session ID (misal setelah login) untuk cegah fixation
        session_regenerate_id(true);
        set_flash('Session ID telah diperbarui (regenerate).');
    }

    if ($action === 'clear_data') {
        // Bersihkan hanya data (ID tetap)
        foreach ($_SESSION as $k => $v) {
            if ($k !== '__flash') unset($_SESSION[$k]);
        }
        set_flash('Semua data session dikosongkan (ID tetap).');
    }

    if ($action === 'destroy_session') {
        // Hapus total (ID & data)
        session_unset();
        session_destroy();

        // Bersihkan cookie session (opsional tapi disarankan)
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Redirect ke halaman baru untuk sesi baru
        header("Location: " . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    }

    // Update last activity tiap aksi
    $_SESSION['last_activity'] = time();

    // PRG: cegah resubmit saat refresh
    header("Location: " . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

// -------------------- DATA UNTUK TAMPILAN --------------------
$flash = get_flash();
$session_id = session_id();
$visit = $_SESSION['visit_count'] ?? 0;
$user = $_SESSION['user'] ?? null;
$theme = $_SESSION['theme'] ?? 'light';
$last = $_SESSION['last_activity'] ?? time();

// Tema sederhana
$bg = $theme === 'dark' ? '#0f172a' : '#f8fafc';
$fg = $theme === 'dark' ? '#e5e7eb' : '#0f172a';
$card = $theme === 'dark' ? '#111827' : '#ffffff';
$border = $theme === 'dark' ? '#374151' : '#e5e7eb';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Session Playground (PHP)</title>
<style>
    :root { --bg: <?= $bg ?>; --fg: <?= $fg ?>; --card: <?= $card ?>; --border: <?= $border ?>; }
    *{box-sizing:border-box}
    body{margin:0; font-family: system-ui, Arial, sans-serif; background:var(--bg); color:var(--fg);}
    .wrap{max-width: 900px; margin: 32px auto; padding: 0 16px;}
    h1{margin:0 0 16px}
    .grid{display:grid; gap:16px; grid-template-columns: 1fr; }
    @media (min-width: 900px){ .grid{ grid-template-columns: 1fr 1fr; } }
    .card{background:var(--card); border:1px solid var(--border); border-radius:14px; padding:16px;}
    .row{display:flex; gap:8px; align-items:center; flex-wrap:wrap;}
    input[type="text"]{padding:8px 10px; border-radius:8px; border:1px solid var(--border); background:transparent; color:var(--fg); min-width:240px;}
    button{padding:8px 12px; border-radius:8px; border:1px solid var(--border); background:transparent; color:var(--fg); cursor:pointer;}
    button:hover{opacity:.85}
    .danger{border-color:#b91c1c}
    .success{border-color:#16a34a}
    .muted{opacity:.8}
    .flash{border:1px solid #16a34a44; background:#16a34a22; padding:10px 12px; border-radius:10px; margin-bottom:16px;}
    code, pre{font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 0.95rem;}
    .mono{font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;}
    .kv{display:grid; grid-template-columns: 180px 1fr; gap:8px; align-items:center;}
</style>
</head>
<body>
<div class="wrap">
    <h1>PHP Session Playground</h1>
    <p class="muted">Lihat <b>Session ID</b>, isi <b>$_SESSION</b>, counter kunjungan, last activity, dan praktik baik seperti <i>regenerate ID</i> & destroy.</p>

    <?php if ($flash): ?>
        <div class="flash"><?= e($flash) ?></div>
    <?php endif; ?>

    <div class="grid">
        <!-- STATUS SESSION -->
        <div class="card">
            <h2>Status Session</h2>
            <div class="kv">
                <div>Session ID</div><div class="mono"><?= e($session_id) ?></div>
                <div>Visit Count</div><div class="mono"><?= e($visit) ?></div>
                <div>Last Activity</div><div class="mono"><?= date('Y-m-d H:i:s', (int)$last) ?></div>
                <div>Tema</div><div class="mono"><?= e($theme) ?></div>
                <div>User</div><div class="mono"><?= $user ? e($user) : '<i class="muted">Belum login</i>' ?></div>
            </div>
            <div style="margin-top:12px" class="row">
                <form method="post"><input type="hidden" name="action" value="toggle_theme"><button type="submit">Toggle Tema</button></form>
                <form method="post"><input type="hidden" name="action" value="regenerate_id"><button type="submit" class="success">Regenerate ID</button></form>
            </div>
        </div>

        <!-- LOGIN / LOGOUT -->
        <div class="card">
            <h2>Login / Logout (Session)</h2>
            <?php if (!$user): ?>
                <form method="post" class="row" autocomplete="off">
                    <input type="hidden" name="action" value="login">
                    <label>Nama:
                        <input type="text" name="name" placeholder="Misal: Andi Saputra">
                    </label>
                    <button type="submit">Login (simpan di $_SESSION)</button>
                </form>
                <p class="muted">Setelah login, coba klik <b>Regenerate ID</b> untuk praktik keamanan anti session fixation.</p>
            <?php else: ?>
                <p>Halo, <b><?= e($user) ?></b>!</p>
                <form method="post"><input type="hidden" name="action" value="logout"><button type="submit">Logout</button></form>
            <?php endif; ?>
        </div>

        <!-- DUMP SESSION -->
        <div class="card" style="grid-column: 1 / -1;">
            <h2>Isi $_SESSION (Live)</h2>
            <?= dump_session($_SESSION) ?>
            <p class="muted" style="margin-top:8px">Panel ini menampilkan semua pasangan kunci-nilai yang tersimpan di session saat ini.</p>
        </div>

        <!-- RESET / DESTROY -->
        <div class="card" style="grid-column: 1 / -1;">
            <h2>Reset / Destroy</h2>
            <div class="row">
                <form method="post" onsubmit="return confirm('Kosongkan semua data session (ID tetap)?')">
                    <input type="hidden" name="action" value="clear_data">
                    <button type="submit" class="danger">Clear Data (session_unset)</button>
                </form>
                <form method="post" onsubmit="return confirm('Hapus total session & ID, lalu mulai baru?')">
                    <input type="hidden" name="action" value="destroy_session">
                    <button type="submit" class="danger">Destroy Session (session_destroy)</button>
                </form>
            </div>
            <p class="muted" style="margin-top:8px">
                <b>Clear Data</b> hanya mengosongkan isi <code>$_SESSION</code> (ID tetap).  
                <b>Destroy Session</b> menghapus data & ID sekaligus, juga menghapus cookie session; halaman akan memulai sesi baru.
            </p>
        </div>
    </div>
</div>
</body>
</html>
