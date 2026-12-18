<?php
$page = 'home'; $title = 'Utama';
require __DIR__ . '/inc/header.php';
$open = setting('shop_open', '1') === '1';
$popular = db()->query("SELECT mi.name, mi.price, COALESCE(SUM(oi.quantity),0) AS sold
  FROM menu_items mi JOIN categories c ON c.id = mi.category_id
  LEFT JOIN order_items oi ON oi.menu_item_id = mi.id
  WHERE c.name = 'Waffle' AND mi.is_available = 1
  GROUP BY mi.id, mi.name, mi.price ORDER BY sold DESC, mi.id LIMIT 3")->fetchAll();
?>
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <p class="badge <?= $open ? 'ok' : 'closed' ?>"><?= $open ? '● Kedai dibuka, pesanan diterima' : '● Kedai ditutup buat masa ini' ?></p>
      <h1>Waffle panas, tanpa beratur.</h1>
      <p class="lead">Pesan waffle kegemaran anda dari bilik, pilih masa ambil, dan terus ambil di kaunter <?= e(SHOP_LOCATION) ?> bila siap.</p>
      <p><a class="btn" href="menu.php">Lihat menu &amp; pesan</a> <a class="btn ghost" href="status.php">Semak pesanan</a></p>
    </div>
    <div class="hero-art" aria-hidden="true"><div class="waffle"></div></div>
  </div>
</section>

<section class="wrap steps">
  <h2>Cara pesan</h2>
  <ol class="step-list">
    <li><strong>Pilih menu</strong><span>Tambah waffle, topping dan minuman ke troli.</span></li>
    <li><strong>Isi butiran</strong><span>Nama, no. telefon dan masa ambil.</span></li>
    <li><strong>Dapat kod pesanan</strong><span>Simpan kod, contohnya WF1234.</span></li>
    <li><strong>Ambil &amp; bayar</strong><span>Datang bila status "Siap Diambil".</span></li>
  </ol>
</section>

<section class="wrap">
  <h2>Paling laris</h2>
  <div class="cards">
    <?php foreach ($popular as $p): ?>
      <div class="card"><h3><?= e($p['name']) ?></h3><p class="price"><?= rm($p['price']) ?></p></div>
    <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
