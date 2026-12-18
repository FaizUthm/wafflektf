<?php
require __DIR__ . '/auth.php';
$msg = ''; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare('SELECT password_hash FROM admins WHERE id = ?');
    $st->execute([$_SESSION['admin_id']]);
    $new = $_POST['new'] ?? '';
    if (!password_verify($_POST['current'] ?? '', $st->fetchColumn())) $err = 'Kata laluan semasa salah.';
    elseif (strlen($new) < 8) $err = 'Kata laluan baharu mesti sekurang-kurangnya 8 aksara.';
    elseif ($new !== ($_POST['confirm'] ?? '')) $err = 'Pengesahan kata laluan tidak sama.';
    else {
        db()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
        $msg = 'Kata laluan dikemas kini.';
    }
}
$title = 'Tukar Kata Laluan';
require __DIR__ . '/../inc/header.php';
?>
<section class="wrap narrow">
  <h1>Tukar Kata Laluan</h1>
  <p><a href="index.php">← Papan pesanan</a></p>
<?php if ($err): ?><p class="alert" role="alert"><?= e($err) ?></p><?php endif; ?>
<?php if ($msg): ?><p class="success" role="status"><?= e($msg) ?></p><?php endif; ?>
  <form method="post" class="panel form">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <label for="current">Kata laluan semasa</label><input id="current" type="password" name="current" required autocomplete="current-password">
    <label for="new">Kata laluan baharu</label><input id="new" type="password" name="new" required minlength="8" autocomplete="new-password">
    <label for="confirm">Sahkan kata laluan baharu</label><input id="confirm" type="password" name="confirm" required minlength="8" autocomplete="new-password">
    <button class="btn block">Simpan</button>
  </form>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
