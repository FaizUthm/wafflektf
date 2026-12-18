<?php
require __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $status = $_POST['status'] ?? '';
    if (in_array($status, STATUSES, true)) {
        db()->prepare('UPDATE orders SET status = ?, updated_at = ? WHERE id = ?')
            ->execute([$status, date('Y-m-d H:i:s'), (int)$_POST['order_id']]);
    }
    header('Location: index.php?f=' . urlencode($_GET['f'] ?? 'aktif'));
    exit;
}

$f = $_GET['f'] ?? 'aktif';
$today = date('Y-m-d');
$where = "date(o.created_at) = :d";
if ($f === 'aktif') $where .= " AND o.status IN ('Diterima','Sedang Disediakan','Siap Diambil')";
elseif (in_array($f, STATUSES, true)) $where .= " AND o.status = :s";
$sql = "SELECT o.* FROM orders o WHERE $where ORDER BY o.pickup_time, o.id";
if (DB_DRIVER !== 'sqlite') $sql = str_replace('date(o.created_at)', 'DATE(o.created_at)', $sql);
$st = db()->prepare($sql);
$params = [':d' => $today];
if (in_array($f, STATUSES, true)) $params[':s'] = $f;
$st->execute($params);
$orders = $st->fetchAll();
$items = db()->prepare('SELECT item_name, quantity FROM order_items WHERE order_id = ?');

$sum = db()->prepare("SELECT COUNT(*) AS n, COALESCE(SUM(CASE WHEN status <> 'Dibatalkan' THEN total END),0) AS rev,
  SUM(CASE WHEN status IN ('Diterima','Sedang Disediakan') THEN 1 ELSE 0 END) AS pending
  FROM orders WHERE date(created_at) = ?");
$sum->execute([$today]);
$s = $sum->fetch();

$next = ['Diterima' => 'Sedang Disediakan', 'Sedang Disediakan' => 'Siap Diambil', 'Siap Diambil' => 'Selesai'];
$title = 'Papan Pesanan';
require __DIR__ . '/../inc/header.php';
?>
<section class="wrap" data-admin-refresh>
  <div class="admin-head">
    <h1>Papan Pesanan Hari Ini</h1>
    <p><a href="menu.php" class="btn ghost sm">Urus menu</a> <a href="password.php" class="btn ghost sm">Kata laluan</a> <a href="logout.php" class="btn ghost sm">Log keluar</a></p>
  </div>
  <div class="stats">
    <div class="stat"><span><?= (int)$s['n'] ?></span>pesanan hari ini</div>
    <div class="stat"><span><?= (int)$s['pending'] ?></span>perlu disediakan</div>
    <div class="stat"><span><?= rm($s['rev']) ?></span>jualan hari ini</div>
  </div>
  <nav class="filters" aria-label="Tapis status">
    <?php foreach (array_merge(['aktif' => 'Aktif', 'semua' => 'Semua'], array_combine(STATUSES, STATUSES)) as $k => $label): ?>
      <a class="chip <?= $f === $k ? 'active' : '' ?>" href="?f=<?= urlencode($k) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
  <?php if (!$orders): ?><p class="muted">Tiada pesanan untuk paparan ini. Halaman dimuat semula setiap 20 saat.</p><?php endif; ?>
  <div class="order-board">
  <?php foreach ($orders as $o): $items->execute([$o['id']]); ?>
    <article class="order-card st-<?= e(strtolower(str_replace(' ', '-', $o['status']))) ?>">
      <header><strong><?= e($o['order_code']) ?></strong> <span class="tag"><?= e($o['status']) ?></span></header>
      <p class="pickup">Ambil: <strong><?= e($o['pickup_time']) ?></strong></p>
      <p><?= e($o['customer_name']) ?> · <a href="tel:<?= e($o['phone']) ?>"><?= e($o['phone']) ?></a></p>
      <ul><?php foreach ($items->fetchAll() as $i): ?><li><?= (int)$i['quantity'] ?> × <?= e($i['item_name']) ?></li><?php endforeach; ?></ul>
      <?php if ($o['notes']): ?><p class="muted">Nota: <?= e($o['notes']) ?></p><?php endif; ?>
      <p class="price"><?= rm($o['total']) ?></p>
      <form method="post" class="actions">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
        <?php if (isset($next[$o['status']])): ?>
          <button type="submit" class="btn sm" name="status" value="<?= e($next[$o['status']]) ?>">→ <?= e($next[$o['status']]) ?></button>
        <?php endif; ?>
        <?php if (in_array($o['status'], ['Diterima', 'Sedang Disediakan'], true)): ?>
          <button type="submit" class="btn sm danger" name="status" value="Dibatalkan" data-confirm="Batalkan pesanan <?= e($o['order_code']) ?>?">Batal</button>
        <?php endif; ?>
      </form>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
