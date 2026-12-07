<?php
require_once __DIR__ . '/../../app/config.php';
require_once __DIR__ . '/../../app/helpers.php';
require_once __DIR__ . '/../../app/db.php';
require_once __DIR__ . '/../../app/auth.php';

if (isLoggedIn()) { header('Location: ' . url('admin/index.php')); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf()) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $pegawai = dbOne('SELECT * FROM pegawai WHERE username = ?', [$username]);
        if ($pegawai && password_verify($password, $pegawai['password'])) {
            session_regenerate_id(true);
            $_SESSION['pegawai_id'] = $pegawai['id_pegawai'];
            $_SESSION['pegawai'] = ['id' => $pegawai['id_pegawai'], 'nama' => $pegawai['nama_pegawai'], 'level' => $pegawai['level']];
            header('Location: ' . url('admin/index.php')); exit;
        }
        $error = 'Username atau password salah.';
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<script>document.documentElement.dataset.theme=localStorage.getItem('sava-cell-theme')==='light'?'light':'dark';</script>
<title>Login - Sava Cell</title><script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>"><link rel="stylesheet" href="<?= asset('css/design.css') ?>"></head>
<body class="login-body"><button class="theme-toggle login-theme-toggle" data-theme-toggle type="button" aria-label="Tema terang"><i class="fa-solid fa-sun" aria-hidden="true"></i><span>Tema terang</span></button><main class="login-card">
  <a class="login-brand" href="<?= url('') ?>"><span class="brand-mark">S</span><span>Sava<span class="brand-light">Cell</span></span></a><p class="login-kicker">RUANG KERJA TOKO</p><h1>Selamat datang.</h1><p>Masuk untuk mengelola aktivitas Sava Cell.</p>
  <?php if ($error): ?><div class="login-error"><?= e($error) ?></div><?php endif; ?>
  <form method="post"><?= csrfField() ?>
    <label>Username<input name="username" required value="<?= e($_POST['username'] ?? '') ?>" autocomplete="username"></label>
    <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
    <button class="login-button" type="submit">Masuk ke ruang kerja <i class="fa-solid fa-arrow-right"></i></button>
  </form>
  <a class="login-back" href="<?= url('') ?>"><i class="fa-solid fa-arrow-left"></i> Kembali ke toko</a>
</main><script src="<?= asset('js/theme.js') ?>"></script></body></html>
