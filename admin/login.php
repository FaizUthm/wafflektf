<?php
require_once __DIR__ . '/../inc/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $_SESSION['tries'] = ($_SESSION['tries'] ?? 0) + 1;
    if ($_SESSION['tries'] > 5) {
        $error = 'Terlalu banyak cubaan. Tutup pelayar dan cuba lagi kemudian.';
    } else {
        $st = db()->prepare('SELECT * FROM admins WHERE username = ?');
        $st->execute([trim($_POST['username'] ?? '')]);
        $a = $st->fetch();
        if ($a && password_verify($_POST['password'] ?? '', $a['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $a['id'];
            $_SESSION['admin_name'] = $a['username'];
            $_SESSION['tries'] = 0;
            header('Location: index.php');
            exit;
        }
        $error = 'Nama pengguna atau kata laluan salah.';
    }
}
$base = '../'; $title = 'Log Masuk Peniaga';
require __DIR__ . '/../inc/header.php';
?>
<section class="wrap narrow">
  <h1>Log Masuk Peniaga</h1>
  <?php if ($error): ?><p class="alert" role="alert"><?= e($error) ?></p><?php endif; ?>
  <form method="post" class="panel form">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <label for="username">Nama pengguna</label>
    <input type="text" id="username" name="username" required autocomplete="username">
    <label for="password">Kata laluan</label>
    <input id="password" name="password" type="password" required autocomplete="current-password">
    <button type="submit" class="btn block">Log masuk</button>
  </form>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
