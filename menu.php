<?php
$page = 'menu'; $title = 'Menu';
require __DIR__ . '/inc/header.php';
$cats = db()->query('SELECT * FROM categories ORDER BY sort_order')->fetchAll();
$items = db()->query('SELECT * FROM menu_items ORDER BY category_id, price, id')->fetchAll();
$open = setting('shop_open', '1') === '1';
?>
<section class="wrap">
  <h1>Menu</h1>
  <?php if (!$open): ?><p class="notice">Kedai ditutup buat masa ini. Anda boleh lihat menu tetapi pesanan tidak diterima.</p><?php endif; ?>
  <div class="filters" role="group" aria-label="Tapis kategori">
    <button type="button" class="chip active" data-filter="all">Semua</button>
    <?php foreach ($cats as $c): ?><button type="button" class="chip" data-filter="c<?= (int)$c['id'] ?>"><?= e($c['name']) ?></button><?php endforeach; ?>
  </div>
  <?php foreach ($cats as $c): ?>
    <div class="menu-cat" data-cat="c<?= (int)$c['id'] ?>">
      <h2><?= e($c['name']) ?></h2>
      <div class="menu-grid">
      <?php foreach ($items as $i): if ($i['category_id'] != $c['id']) continue; $av = $i['is_available'] == 1; ?>
        <article class="menu-item <?= $av ? '' : 'sold-out' ?>">
          <div>
            <h3><?= e($i['name']) ?></h3>
            <p class="muted"><?= e($i['description']) ?></p>
          </div>
          <div class="mi-foot">
            <span class="price"><?= rm($i['price']) ?></span>
            <?php if ($av && $open): ?>
              <button type="button" class="btn sm" data-add="<?= e(json_encode(['id'=>(int)$i['id'],'name'=>$i['name'],'price'=>(float)$i['price']])) ?>" aria-label="Tambah <?= e($i['name']) ?> ke troli">+ Tambah</button>
            <?php elseif (!$av): ?>
              <span class="tag">Habis</span>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</section>
<div class="cart-bar" data-cart-bar hidden>
  <span><strong data-cart-count>0</strong> item · <strong data-cart-total>RM 0.00</strong></span>
  <a class="btn" href="order.php">Semak troli →</a>
</div>
<div class="toast" role="status" aria-live="polite" data-toast></div>
<?php require __DIR__ . '/inc/footer.php'; ?>
