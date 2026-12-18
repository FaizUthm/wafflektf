<?php
require __DIR__ . '/auth.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $a = $_POST['action'] ?? '';
    if ($a === 'toggle') {
        db()->prepare('UPDATE menu_items SET is_available = 1 - is_available WHERE id = ?')->execute([(int)$_POST['id']]);
    } elseif ($a === 'price') {
        $p = (float)$_POST['price'];
        if ($p > 0 && $p < 100) db()->prepare('UPDATE menu_items SET price = ? WHERE id = ?')->execute([$p, (int)$_POST['id']]);
    } elseif ($a === 'add') {
        $n = trim($_POST['name'] ?? ''); $p = (float)($_POST['price'] ?? 0);
        if ($n !== '' && $p > 0 && $p < 100) {
            db()->prepare('INSERT INTO menu_items (category_id, name, description, price, is_available) VALUES (?,?,?,?,1)')
                ->execute([(int)$_POST['category_id'], mb_substr($n, 0, 80), mb_substr(trim($_POST['description'] ?? ''), 0, 255), $p]);
        }
    } elseif ($a === 'shop') {
        db()->prepare("UPDATE settings SET value = ? WHERE name = 'shop_open'")->execute([setting('shop_open') === '1' ? '0' : '1']);
    } elseif ($a === 'hours') {
        foreach (['open_time', 'close_time'] as $k) {
            if (preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $_POST[$k] ?? '')) db()->prepare('UPDATE settings SET value = ? WHERE name = ?')->execute([$_POST[$k], $k]);
        }
    }
    header('Location: menu.php?ok=1');
    exit;
}
$cats = db()->query('SELECT * FROM categories ORDER BY sort_order')->fetchAll();
$items = db()->query('SELECT m.*, c.name AS cat FROM menu_items m JOIN categories c ON c.id = m.category_id ORDER BY c.sort_order, m.id')->fetchAll();
$open = setting('shop_open') === '1';
$title = 'Urus Menu';
require __DIR__ . '/../inc/header.php';
?>
<section class="wrap">
  <div class="admin-head">
    <h1>Urus Menu &amp; Kedai</h1>
    <p><a href="index.php" class="btn ghost sm">← Papan pesanan</a></p>
  </div>
  <?php if (!empty($_GET['ok'])): ?><p class="success" role="status">Perubahan disimpan.</p><?php endif; ?>
  <div class="panel shop-panel">
    <form method="post"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="shop">
      <p>Status kedai: <strong><?= $open ? 'DIBUKA' : 'DITUTUP' ?></strong>
      <button type="submit" class="btn sm <?= $open ? 'danger' : '' ?>"><?= $open ? 'Tutup pesanan' : 'Buka pesanan' ?></button></p>
    </form>
    <form method="post" class="inline-form"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="hours">
      <div><label for="ot">Buka</label><input id="ot" type="time" name="open_time" value="<?= e(setting('open_time')) ?>"></div>
      <div><label for="ct">Tutup</label><input id="ct" type="time" name="close_time" value="<?= e(setting('close_time')) ?>"></div>
      <button type="submit" class="btn sm">Simpan waktu</button>
    </form>
  </div>
  <table class="tbl">
    <thead><tr><th scope="col">Item</th><th scope="col">Kategori</th><th scope="col">Harga (RM)</th><th scope="col">Status</th></tr></thead>
    <tbody>
    <?php foreach ($items as $i): ?>
      <tr>
        <td><?= e($i['name']) ?></td><td><?= e($i['cat']) ?></td>
        <td><form method="post" class="row-form"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="price"><input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
          <input type="number" step="0.10" min="0.10" max="99" name="price" value="<?= e(number_format((float)$i['price'], 2, '.', '')) ?>" aria-label="Harga <?= e($i['name']) ?>"><button type="submit" class="btn sm ghost">Simpan</button></form></td>
        <td><form method="post"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
          <button type="submit" class="btn sm <?= $i['is_available'] ? '' : 'danger' ?>"><?= $i['is_available'] ? 'Ada' : 'Habis' ?></button></form></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <form method="post" class="panel form">
    <h2>Tambah item baharu</h2>
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="action" value="add">
    <label for="nname">Nama item</label><input type="text" id="nname" name="name" required maxlength="80">
    <label for="ncat">Kategori</label><select id="ncat" name="category_id"><?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select>
    <label for="ndesc">Penerangan</label><input type="text" id="ndesc" name="description" maxlength="255">
    <label for="nprice">Harga (RM)</label><input id="nprice" name="price" type="number" step="0.10" min="0.10" max="99" required>
    <button type="submit" class="btn">Tambah</button>
  </form>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
