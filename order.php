<?php
require_once __DIR__ . '/inc/db.php';

$errors = [];
$old = ['name' => '', 'phone' => '', 'pickup' => '', 'notes' => ''];
$openTime = setting('open_time', '10:00');
$closeTime = setting('close_time', '22:00');
$shopOpen = setting('shop_open', '1') === '1';

// Pickup slots: every 15 minutes from (now + 15 min) until closing time.
function pickup_slots(string $open, string $close): array {
    $slots = [];
    $start = max(strtotime(date('Y-m-d') . ' ' . $open), time() + 15 * 60);
    $start = (int)(ceil($start / 900) * 900);
    $end = strtotime(date('Y-m-d') . ' ' . $close);
    for ($t = $start; $t <= $end; $t += 900) $slots[] = date('H:i', $t);
    return $slots;
}
$slots = pickup_slots($openTime, $closeTime);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name'] = trim($_POST['name'] ?? '');
    $old['phone'] = preg_replace('/[\s-]/', '', $_POST['phone'] ?? '');
    $old['pickup'] = $_POST['pickup'] ?? '';
    $old['notes'] = trim($_POST['notes'] ?? '');
    $cart = json_decode($_POST['cart'] ?? '[]', true);

    if (!$shopOpen) $errors[] = 'Kedai ditutup. Pesanan tidak dapat diterima sekarang.';
    if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 80) $errors[] = 'Sila masukkan nama (2 hingga 80 aksara).';
    if (!preg_match('/^01\d{8,9}$/', $old['phone'])) $errors[] = 'No. telefon tidak sah. Contoh: 0123456789.';
    if (!in_array($old['pickup'], $slots, true)) $errors[] = 'Sila pilih masa ambil yang tersedia.';
    if (mb_strlen($old['notes']) > 255) $errors[] = 'Nota terlalu panjang (maksimum 255 aksara).';
    if (!is_array($cart) || count($cart) === 0) $errors[] = 'Troli anda kosong.';

    // Recalculate everything from the database: prices sent by the browser are never trusted.
    $lines = []; $total = 0;
    if (!$errors) {
        $st = db()->prepare('SELECT id, name, price, is_available FROM menu_items WHERE id = ?');
        foreach ($cart as $c) {
            $id = (int)($c['id'] ?? 0); $qty = (int)($c['qty'] ?? 0);
            if ($qty < 1 || $qty > 20) { $errors[] = 'Kuantiti setiap item mesti antara 1 dan 20.'; break; }
            $st->execute([$id]);
            $m = $st->fetch();
            if (!$m) { $errors[] = 'Item tidak wujud dalam menu.'; break; }
            if ($m['is_available'] != 1) { $errors[] = e($m['name']) . ' sudah habis. Sila buang dari troli.'; break; }
            $lines[] = ['id' => $id, 'name' => $m['name'], 'price' => $m['price'], 'qty' => $qty];
            $total += $m['price'] * $qty;
        }
    }

    if (!$errors) {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $chk = $pdo->prepare('SELECT 1 FROM orders WHERE order_code = ?');
            do { $code = 'WF' . random_int(1000, 9999); $chk->execute([$code]); } while ($chk->fetchColumn());
            $pdo->prepare('INSERT INTO orders (order_code, customer_name, phone, pickup_time, notes, total, status) VALUES (?,?,?,?,?,?,?)')
                ->execute([$code, $old['name'], $old['phone'], $old['pickup'], $old['notes'], $total, 'Diterima']);
            $oid = $pdo->lastInsertId();
            $ins = $pdo->prepare('INSERT INTO order_items (order_id, menu_item_id, item_name, unit_price, quantity) VALUES (?,?,?,?,?)');
            foreach ($lines as $l) $ins->execute([$oid, $l['id'], $l['name'], $l['price'], $l['qty']]);
            $pdo->commit();
            header('Location: status.php?code=' . urlencode($code) . '&phone=' . urlencode($old['phone']) . '&new=1');
            exit;
        } catch (Throwable $ex) {
            $pdo->rollBack();
            $errors[] = 'Ralat sistem. Sila cuba lagi.';
        }
    }
}

$page = 'order'; $title = 'Troli & Pesanan';
require __DIR__ . '/inc/header.php';
?>
<section class="wrap narrow">
  <h1>Troli &amp; Pesanan</h1>
<?php if ($errors): ?>
    <div class="alert" role="alert"><strong>Pesanan belum dihantar:</strong><ul><?php foreach ($errors as $er) echo '<li>' . $er . '</li>'; ?></ul></div>
<?php endif; ?>

  <div class="panel">
    <h2>Item dalam troli</h2>
    <div data-cart-list><p class="muted">Troli anda kosong. <a href="menu.php">Pilih menu</a>.</p></div>
    <p class="total-row">Jumlah: <strong data-cart-total>RM 0.00</strong></p>
  </div>

<?php if (!$shopOpen): ?>
    <p class="notice">Kedai ditutup buat masa ini. Pesanan tidak diterima.</p>
<?php elseif (!$slots): ?>
    <p class="notice">Tiada lagi slot masa ambil untuk hari ini (kedai tutup jam <?= e($closeTime) ?>). Sila cuba esok.</p>
<?php else: ?>
  <form method="post" class="panel form" data-order-form novalidate>
    <h2>Butiran pengambilan</h2>
    <input type="hidden" name="cart" data-cart-input>
    <label for="name">Nama</label>
    <input type="text" id="name" name="name" required minlength="2" maxlength="80" value="<?= e($old['name']) ?>" autocomplete="name">
    <label for="phone">No. telefon</label>
    <input type="tel" id="phone" name="phone" required inputmode="tel" placeholder="0123456789" value="<?= e($old['phone']) ?>" autocomplete="tel">
    <label for="pickup">Masa ambil</label>
    <select id="pickup" name="pickup" required>
      <?php foreach ($slots as $s): ?><option <?= $old['pickup'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
    </select>
    <label for="notes">Nota (pilihan)</label>
    <textarea id="notes" name="notes" maxlength="255" rows="2" placeholder="cth: kurang manis"><?= e($old['notes']) ?></textarea>
    <p class="muted">Bayaran dibuat semasa mengambil pesanan (tunai atau DuitNow QR).</p>
    <button type="submit" class="btn block" data-submit>Hantar pesanan</button>
  </form>
<?php endif; ?>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
