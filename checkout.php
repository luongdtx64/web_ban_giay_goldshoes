<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$items = cart_items();
if (!$items) { flash('Giỏ hàng đang trống.', 'err'); redirect('cart.php'); }
$user = current_user();
$errors = [];
$f = ['name' => $user['name'], 'phone' => $user['phone'] ?? '', 'address' => $user['address'] ?? '', 'note' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($f as $k => $_) $f[$k] = trim($_POST[$k] ?? '');
    if ($f['name'] === '') $errors[] = 'Vui lòng nhập họ tên người nhận.';
    if (!preg_match('/^0\d{9,10}$/', $f['phone'])) $errors[] = 'Số điện thoại phải gồm 10-11 số và bắt đầu bằng 0.';
    if (strlen($f['address']) < 8) $errors[] = 'Vui lòng nhập địa chỉ giao hàng đầy đủ.';

    if (!$errors) {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $total = 0;
            foreach ($items as $it) {       // khóa dòng sản phẩm và kiểm tra tồn kho
                $st = $pdo->prepare('SELECT stock, price, name FROM products WHERE id = ? FOR UPDATE');
                $st->execute([$it['product']['id']]);
                $p = $st->fetch();
                if (!$p || $p['stock'] < $it['qty']) throw new RuntimeException('Sản phẩm "' . $it['product']['name'] . '" chỉ còn ' . ($p['stock'] ?? 0) . ' đôi.');
                $total += $p['price'] * $it['qty'];
            }
            $pdo->prepare('INSERT INTO orders (user_id, customer_name, phone, address, note, total) VALUES (?,?,?,?,?,?)')
                ->execute([$user['id'], $f['name'], $f['phone'], $f['address'], $f['note'], $total]);
            $oid = (int)$pdo->lastInsertId();
            $ins = $pdo->prepare('INSERT INTO order_items (order_id, product_id, product_name, size, price, quantity) VALUES (?,?,?,?,?,?)');
            $dec = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
            foreach ($items as $it) {
                $ins->execute([$oid, $it['product']['id'], $it['product']['name'], $it['size'], $it['product']['price'], $it['qty']]);
                $dec->execute([$it['qty'], $it['product']['id']]);
            }
            $pdo->commit();
            $_SESSION['cart'] = [];
            redirect('order_success.php?id=' . $oid);
        } catch (RuntimeException $ex) {
            $pdo->rollBack(); $errors[] = $ex->getMessage();
        }
    }
}

$page_title = 'Đặt hàng';
require __DIR__ . '/includes/header.php';
$total = cart_total($items);
?>
<h1 class="page-title">Đặt hàng</h1>
<div class="checkout">
  <form method="post" class="form">
    <?= csrf_field() ?>
    <?php foreach ($errors as $er): ?><div class="flash flash-err"><?= e($er) ?></div><?php endforeach; ?>
    <label>Họ tên người nhận<input name="name" value="<?= e($f['name']) ?>" required></label>
    <label>Số điện thoại<input name="phone" value="<?= e($f['phone']) ?>" inputmode="tel" required></label>
    <label>Địa chỉ giao hàng<input name="address" value="<?= e($f['address']) ?>" required></label>
    <label>Ghi chú (không bắt buộc)<input name="note" value="<?= e($f['note']) ?>" maxlength="255"></label>
    <p class="muted">Hình thức thanh toán: trả tiền mặt khi nhận hàng (COD).</p>
    <button class="btn" type="submit">Xác nhận đặt hàng</button>
  </form>
  <aside class="summary">
    <h2>Đơn hàng của bạn</h2>
    <ul>
      <?php foreach ($items as $it): ?>
        <li><span><?= e($it['product']['name']) ?> <em>size <?= e($it['size']) ?> x<?= $it['qty'] ?></em></span><b><?= money($it['line']) ?></b></li>
      <?php endforeach; ?>
    </ul>
    <p class="sum-line"><span>Tổng cộng</span><strong><?= money($total) ?></strong></p>
    <a href="<?= url('cart.php') ?>">Sửa giỏ hàng</a>
  </aside>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
