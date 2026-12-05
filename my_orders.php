<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$uid = current_user()['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $oid = (int)($_POST['order_id'] ?? 0);
    $st = db()->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ? AND status = 'pending'");
    $st->execute([$oid, $uid]);
    if ($st->fetch() && set_order_status($oid, 'cancelled')) flash("Đã hủy đơn #$oid."); else flash('Không thể hủy đơn này.', 'err');
    redirect('my_orders.php');
}

$st = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC'); $st->execute([$uid]);
$orders = $st->fetchAll();
$page_title = 'Đơn hàng của tôi';
require __DIR__ . '/includes/header.php';
?>
<h1 class="page-title">Đơn hàng của tôi</h1>
<?php if (!$orders): ?>
  <div class="empty"><p>Bạn chưa có đơn hàng nào.</p><a class="btn" href="<?= url() ?>">Mua giày ngay</a></div>
<?php endif; ?>
<?php foreach ($orders as $order):
  $ls = db()->prepare('SELECT * FROM order_items WHERE order_id = ?'); $ls->execute([$order['id']]); $lines = $ls->fetchAll(); ?>
  <section class="order-box">
    <header>
      <div><strong>Đơn #<?= $order['id'] ?></strong> <span class="muted"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span></div>
      <?= status_badge($order['status']) ?>
    </header>
    <?php include __DIR__ . '/includes/order_view.php'; ?>
    <?php if ($order['status'] === 'pending'): ?>
      <form method="post" onsubmit="return confirm('Bạn chắc chắn muốn hủy đơn này?')">
        <?= csrf_field() ?><input type="hidden" name="order_id" value="<?= $order['id'] ?>">
        <button class="btn btn-line btn-sm" type="submit">Hủy đơn</button>
      </form>
    <?php endif; ?>
  </section>
<?php endforeach; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
