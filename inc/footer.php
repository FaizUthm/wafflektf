</main>
<footer class="site-footer">
  <div class="wrap foot">
    <p><strong><?= e(SHOP_NAME) ?></strong> · <?= e(SHOP_LOCATION) ?></p>
    <p>Waktu operasi: <?= e(setting('open_time','10:00')) ?> – <?= e(setting('close_time','22:00')) ?> · Bayaran tunai / QR semasa ambil</p>
    <p class="muted">Projek BIW 30503 Web Project Management · <a href="<?= $base ?>admin/login.php">Log masuk peniaga</a></p>
  </div>
</footer>
<script src="<?= $base ?>assets/app.js"></script>
</body>
</html>
