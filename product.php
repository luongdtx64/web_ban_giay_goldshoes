<?php
require_once __DIR__ . '/includes/functions.php';
$st = db()->prepare('SELECT p.*, c.name AS cat_name FROM products p JOIN categories c ON c.id = p.category_id WHERE p.id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$p = $st->fetch();
if (!$p) { http_response_code(404); $page_title = 'Không tìm thấy'; require 'includes/header.php';
  echo '<div class="empty"><p>Sản phẩm không tồn tại.</p><a class="btn" href="' . url() . '">Về cửa hàng</a></div>'; require 'includes/footer.php'; exit; }

$page_title = $p['name'];
require __DIR__ . '/includes/header.php';
$sizes = array_filter(array_map('trim', explode(',', $p['sizes'])));
$rel = db()->prepare('SELECT * FROM products WHERE category_id = ? AND id <> ? ORDER BY id DESC LIMIT 4');
$rel->execute([$p['category_id'], $p['id']]);
?>
<nav class="crumbs"><a href="<?= url() ?>">Cửa hàng</a> / <a href="<?= url('?cat=' . $p['category_id']) ?>"><?= e($p['cat_name']) ?></a> / <?= e($p['name']) ?></nav>
<section class="detail">
  <div class="detail-img"><img src="<?= e(product_img($p['image'])) ?>" alt="<?= e($p['name']) ?>"></div>
  <div class="detail-info">
    <small><?= e($p['brand']) ?></small>
    <h1><?= e($p['name']) ?></h1>
    <p class="price big"><?= money($p['price']) ?>
      <?php if ($p['old_price'] && $p['old_price'] > $p['price']): ?><s><?= money($p['old_price']) ?></s><?php endif; ?></p>
    <p class="desc"><?= nl2br(e($p['description'])) ?></p>

    <?php if ($p['stock'] > 0): ?>
    <form method="post" action="<?= url('cart.php') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="id" value="<?= $p['id'] ?>">
      <fieldset class="sizes">
        <legend>Chọn size</legend>
        <?php foreach ($sizes as $i => $s): ?>
          <label><input type="radio" name="size" value="<?= e($s) ?>" required <?= $i === 0 ? 'checked' : '' ?>><span><?= e($s) ?></span></label>
        <?php endforeach; ?>
      </fieldset>
      <div class="buy-row">
        <label class="qty">Số lượng
          <input type="number" name="qty" value="1" min="1" max="<?= min(10, (int)$p['stock']) ?>">
        </label>
        <button class="btn" name="go" value="0" type="submit">Thêm vào giỏ</button>
        <button class="btn btn-dark" name="go" value="1" type="submit">Mua ngay</button>
      </div>
      <p class="muted">Còn <?= (int)$p['stock'] ?> đôi trong kho.</p>
    </form>
    <?php else: ?>
      <p class="out">Sản phẩm tạm hết hàng.</p>
    <?php endif; ?>
  </div>
</section>

<?php $related = $rel->fetchAll(); if ($related): ?>
<section class="shop"><h2>Sản phẩm cùng loại</h2>
  <div class="grid"><?php foreach ($related as $p) include __DIR__ . '/includes/product_card.php'; ?></div>
</section>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
