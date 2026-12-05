<?php
require_once __DIR__ . '/includes/functions.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = db()->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([trim($_POST['email'] ?? '')]);
    $u = $st->fetch();
    $input = (string)($_POST['password'] ?? '');
    $ok = false;
    if ($u && $input !== '') {
        $stored = (string)$u['password'];
        if (password_get_info($stored)['algo'] !== null) {          // đã mã hóa bằng password_hash (đăng ký qua web)
            $ok = password_verify($input, $stored);
        } elseif (preg_match('/^[a-f0-9]{32}$/i', $stored)) {       // mật khẩu MD5 nhập tay trong phpMyAdmin
            $ok = hash_equals(strtolower($stored), md5($input));
        } else {                                                    // mật khẩu chữ thường nhập tay trong phpMyAdmin
            $ok = hash_equals($stored, $input);
        }
        // Nếu mật khẩu đang lưu dạng yếu (chữ thường/MD5) thì đổi sang password_hash ngay sau khi đăng nhập đúng
        if ($ok && (password_get_info($stored)['algo'] === null || password_needs_rehash($stored, PASSWORD_DEFAULT))) {
            db()->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([password_hash($input, PASSWORD_DEFAULT), $u['id']]);
        }
    }
    if ($ok) {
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
