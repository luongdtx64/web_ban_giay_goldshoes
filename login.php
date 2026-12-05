<?php
require_once __DIR__ . '/includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([trim($_POST['email'] ?? '')]);
    $u = $st->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        unset($u['password']);
        $_SESSION['user'] = $u;
        $back = $_SESSION['after_login'] ?? null; unset($_SESSION['after_login']);
        if ($back && strpos($back, BASE_URL) === 0) { header('Location: ' . $back); exit; }
        redirect($u['role'] === 'admin' ? 'admin/' : '');
    }
    $error = 'Email hoặc mật khẩu không đúng.';
}
$page_title = 'Đăng nhập';
require __DIR__ . '/includes/header.php';
?>
<section class="auth">
  <h1>Đăng nhập</h1>
  <?php if ($error): ?><div class="flash flash-err"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="form">
    <?= csrf_field() ?>
    <label>Email<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required autofocus></label>
    <label>Mật khẩu<input type="password" name="password" required></label>
    <button class="btn" type="submit">Đăng nhập</button>
  </form>
  <p class="muted">Chưa có tài khoản? <a href="<?= url('register.php') ?>">Đăng ký</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
