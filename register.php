<?php
require_once __DIR__ . '/includes/functions.php';
$errors = []; $f = ['name' => '', 'email' => '', 'phone' => '', 'address' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($f as $k => $_) $f[$k] = trim($_POST[$k] ?? '');
    $pw = $_POST['password'] ?? '';
    if ($f['name'] === '') $errors[] = 'Vui lòng nhập họ tên.';
    if (!filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ.';
    if (strlen($pw) < 6) $errors[] = 'Mật khẩu cần ít nhất 6 ký tự.';
    if ($pw !== ($_POST['password2'] ?? '')) $errors[] = 'Mật khẩu nhập lại không khớp.';
    if (!$errors) {
        $st = db()->prepare('SELECT 1 FROM users WHERE email = ?'); $st->execute([$f['email']]);
        if ($st->fetch()) $errors[] = 'Email này đã được đăng ký.';
    }
    if (!$errors) {
        db()->prepare('INSERT INTO users (name,email,password,phone,address) VALUES (?,?,?,?,?)')
            ->execute([$f['name'], $f['email'], password_hash($pw, PASSWORD_DEFAULT), $f['phone'], $f['address']]);
        flash('Đăng ký thành công. Hãy đăng nhập.');
        redirect('login.php');
    }
}
$page_title = 'Đăng ký';
require __DIR__ . '/includes/header.php';
?>
<section class="auth">
  <h1>Tạo tài khoản</h1>
  <?php foreach ($errors as $er): ?><div class="flash flash-err"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" class="form">
    <?= csrf_field() ?>
    <label>Họ tên<input name="name" value="<?= e($f['name']) ?>" required></label>
    <label>Email<input type="email" name="email" value="<?= e($f['email']) ?>" required></label>
    <label>Số điện thoại<input name="phone" value="<?= e($f['phone']) ?>" inputmode="tel"></label>
    <label>Địa chỉ<input name="address" value="<?= e($f['address']) ?>"></label>
    <label>Mật khẩu<input type="password" name="password" minlength="6" required></label>
    <label>Nhập lại mật khẩu<input type="password" name="password2" required></label>
    <button class="btn" type="submit">Đăng ký</button>
  </form>
  <p class="muted">Đã có tài khoản? <a href="<?= url('login.php') ?>">Đăng nhập</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
