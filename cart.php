<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $_SESSION['cart'] = $_SESSION['cart'] ?? [];

    if ($action === 'add') {
        $id = (int)$_POST['id']; $size = trim($_POST['size'] ?? ''); $qty = max(1, min(10, (int)($_POST['qty'] ?? 1)));
        $st = db()->prepare('SELECT sizes, stock FROM products WHERE id = ?'); $st->execute([$id]); $p = $st->fetch();
        if (!$p || !in_array($size, array_map('trim', explode(',', $p['sizes'])), true)) {
            flash('Sản phẩm hoặc size không hợp lệ.', 'err'); redirect('');
        }
        $key = "$id-$size";
        $_SESSION['cart'][$key] = min($p['stock'], ($_SESSION['cart'][$key] ?? 0) + $qty);
        if (($_POST['go'] ?? '0') === '1') redirect('checkout.php');
        flash('Đã thêm vào giỏ hàng.');
        redirect('cart.php');
    }
    if ($action === 'update') {
        foreach ($_POST['qty'] ?? [] as $key => $q) {
            if (!isset($_SESSION['cart'][$key])) continue;
            $q = (int)$q;
            if ($q <= 0) unset($_SESSION['cart'][$key]); else $_SESSION['cart'][$key] = min($q, 10);
        }
        flash('Đã cập nhật giỏ hàng.');
    }
    if ($action === 'remove') { unset($_SESSION['cart'][$_POST['key'] ?? '']); flash('Đã xóa sản phẩm khỏi giỏ.'); }
    redirect('cart.php');
}

$page_title = 'Giỏ hàng';
require __DIR__ . '/includes/header.php';
$items = cart_items();
$total = cart_total($items);
?>
<h1 class="page-title">Giỏ hàng</h1>
<?php if (!$items): ?>
  <div class="empty"><p>Giỏ hàng đang trống.</p><a class="btn" href="<?= url() ?>">Chọn giày ngay</a></div>
<?php else: ?>
<form method="post" action="<?= url('cart.php') ?>" class="cart">
  <?= csrf_field() ?><input type="hidden" name="action" value="update">
  <div class="table-scroll">
  <table class="table">
    <thead><tr><th>Sản phẩm</th><th>Size</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($items as $it): $p = $it['product']; ?>
      <tr>
        <td class="prod"><img src="<?= e(product_img($p['image'])) ?>" alt=""><a href="<?= url('product.php?id=' . $p['id']) ?>"><?= e($p['name']) ?></a></td>
        <td><?= e($it['size']) ?></td>
        <td><?= money($p['price']) ?></td>
        <td><input class="qty-in" type="number" name="qty[<?= e($it['key']) ?>]" value="<?= $it['qty'] ?>" min="0" max="10" aria-label="Số lượng"></td>
        <td><strong><?= money($it['line']) ?></strong></td>
        <td><button class="link-btn" form="rm-<?= e($it['key']) ?>" type="submit">Xóa</button></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  </div>
  <div class="cart-foot">
    <button class="btn btn-line" type="submit">Cập nhật giỏ hàng</button>
    <div class="sum"><span>Tổng tiền</span><strong><?= money($total) ?></strong>
      <a class="btn" href="<?= url('checkout.php') ?>">Tiến hành đặt hàng</a></div>
  </div>
</form>
<?php foreach ($items as $it): ?>
  <form id="rm-<?= e($it['key']) ?>" method="post" action="<?= url('cart.php') ?>"><?= csrf_field() ?>
    <input type="hidden" name="action" value="remove"><input type="hidden" name="key" value="<?= e($it['key']) ?>"></form>
<?php endforeach; ?>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
