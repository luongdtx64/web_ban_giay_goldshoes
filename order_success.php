<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$st = db()->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$st->execute([(int)($_GET['id'] ?? 0), current_user()['id']]);
$order = $st->fetch();
if (!$order) redirect('my_orders.php');
$ls = db()->prepare('SELECT * FROM order_items WHERE order_id = ?'); $ls->execute([$order['id']]); $lines = $ls->fetchAll();
$page_title = 'Đặt hàng thành công';
require __DIR__ . '/includes/header.php';
?>
<section class="success">
  <h1>Đặt hàng thành công</h1>
  <p>Mã đơn <strong>#<?= $order['id'] ?></strong>. Cửa hàng sẽ gọi xác nhận qua số <strong><?= e($order['phone']) ?></strong> và giao đến <?= e($order['address']) ?>.</p>
  <?php include __DIR__ . '/includes/order_view.php'; ?>
  <p class="muted">Thanh toán tiền mặt khi nhận hàng.</p>
  <a class="btn" href="<?= url() ?>">Tiếp tục mua sắm</a>
  <a class="btn btn-line" href="<?= url('my_orders.php') ?>">Xem đơn của tôi</a>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
