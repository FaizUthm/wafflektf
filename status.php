<?php
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/order_lookup.php';
$code = $_GET['code'] ?? '';
$phone = $_GET['phone'] ?? '';
$order = ($code && $phone) ? find_order($code, $phone) : null;
$page = 'status'; $title = 'Semak Pesanan';
require __DIR__ . '/inc/header.php';
$steps = ['Diterima', 'Sedang Disediakan', 'Siap Diambil', 'Selesai'];
?>
<section class="wrap narrow">
  <h1>Semak Pesanan</h1>
<?php if (!empty($_GET['new']) && $order): ?>
    <div class="success" role="status" data-clear-cart><strong>Pesanan berjaya dihantar!</strong> Kod pesanan anda ialah <strong class="code"><?= e($order['order_code']) ?></strong>. Simpan kod ini.</div>
<?php endif; ?>

  <form method="get" class="panel form inline-form">
    <div><label for="code">Kod pesanan</label><input type="text" id="code" name="code" placeholder="WF1234" value="<?= e($code) ?>" required></div>
    <div><label for="sphone">No. telefon</label><input type="tel" id="sphone" name="phone" inputmode="tel" placeholder="0123456789" value="<?= e($phone) ?>" required></div>
    <button type="submit" class="btn">Semak</button>
  </form>

<?php if ($code && $phone && !$order): ?>
    <p class="alert" role="alert">Pesanan tidak dijumpai. Pastikan kod dan no. telefon betul.</p>
<?php elseif ($order): $idx = array_search($order['status'], $steps, true); ?>
    <div class="panel" data-status-poll data-code="<?= e($order['order_code']) ?>" data-phone="<?= e($order['phone']) ?>">
      <h2>Pesanan <?= e($order['order_code']) ?></h2>
<?php if ($order['status'] === 'Dibatalkan'): ?>
        <p class="alert">Pesanan ini telah dibatalkan oleh peniaga.</p>
<?php else: ?>
      <ol class="tracker" aria-label="Status pesanan">
        <?php foreach ($steps as $i => $s): ?>
          <li class="<?= $i <= $idx ? 'done' : '' ?> <?= $i === $idx ? 'current' : '' ?>" data-step="<?= e($s) ?>"><?= e($s) ?></li>
        <?php endforeach; ?>
      </ol>
<?php endif; ?>
      <p>Status semasa: <strong data-status-text><?= e($order['status']) ?></strong> <span class="muted">(dikemas kini automatik)</span></p>
      <p>Nama: <?= e($order['customer_name']) ?> · Masa ambil: <strong><?= e($order['pickup_time']) ?></strong></p>
      <table class="tbl">
        <thead><tr><th scope="col">Item</th><th scope="col">Kuantiti</th><th scope="col">Harga</th></tr></thead>
        <tbody>
        <?php foreach ($order['items'] as $i): ?>
          <tr><td><?= e($i['item_name']) ?></td><td><?= (int)$i['quantity'] ?></td><td><?= rm($i['unit_price'] * $i['quantity']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot><tr><th scope="row" colspan="2">Jumlah</th><td><strong><?= rm($order['total']) ?></strong></td></tr></tfoot>
      </table>
      <?php if ($order['notes']): ?><p class="muted">Nota: <?= e($order['notes']) ?></p><?php endif; ?>
    </div>
<?php endif; ?>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
