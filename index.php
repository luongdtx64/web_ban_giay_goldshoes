<?php
$page_title = 'Cửa hàng giày';
require __DIR__ . '/includes/header.php';

$cats = db()->query('SELECT * FROM categories ORDER BY id')->fetchAll();
$cat  = (int)($_GET['cat'] ?? 0);
$q    = trim($_GET['q'] ?? '');
$sort = $_GET['sort'] ?? 'new';
$page = max(1, (int)($_GET['page'] ?? 1));

$where = ['1=1']; $args = [];
if ($cat) { $where[] = 'category_id = ?'; $args[] = $cat; }
if ($q !== '') { $where[] = '(name LIKE ? OR brand LIKE ?)'; $args[] = "%$q%"; $args[] = "%$q%"; }
$order = ['new' => 'id DESC', 'asc' => 'price ASC', 'desc' => 'price DESC'][$sort] ?? 'id DESC';
$W = implode(' AND ', $where);

$st = db()->prepare("SELECT COUNT(*) FROM products WHERE $W"); $st->execute($args);
$total = (int)$st->fetchColumn();
$pages = max(1, (int)ceil($total / PER_PAGE));
$page  = min($page, $pages);

$st = db()->prepare("SELECT * FROM products WHERE $W ORDER BY $order LIMIT " . PER_PAGE . ' OFFSET ' . (($page - 1) * PER_PAGE));
$st->execute($args);
$products = $st->fetchAll();
$filtering = $cat || $q !== '';
?>
<?php if (!$filtering && $page === 1): ?>
<section class="hero">
  <div class="hero-text">
    <h1>Giày đẹp.<br>Giá rõ ràng.</h1>
    <p>Sneaker, giày chạy bộ, giày da và sandal. Đặt hàng online, nhận hàng rồi mới thanh toán.</p>
    <a class="btn" href="#san-pham">Xem sản phẩm</a>
  </div>
  <div class="hero-img"><img src="<?= url('uploads/shoe-3.svg') ?>" alt="Giày sneaker màu vàng"></div>
</section>
<?php endif; ?>

<section id="san-pham" class="shop">
  <div class="toolbar">
    <div class="chips">
      <a class="chip <?= !$cat ? 'on' : '' ?>" href="<?= e(paginate_url(['cat' => '', 'page' => ''])) ?>#san-pham">Tất cả</a>
      <?php foreach ($cats as $c): ?>
        <a class="chip <?= $cat === (int)$c['id'] ? 'on' : '' ?>" href="<?= e(paginate_url(['cat' => $c['id'], 'page' => ''])) ?>#san-pham"><?= e($c['name']) ?></a>
      <?php endforeach; ?>
    </div>
    <form class="search" method="get" action="#san-pham">
      <?php if ($cat): ?><input type="hidden" name="cat" value="<?= $cat ?>"><?php endif; ?>
      <input type="search" name="q" value="<?= e($q) ?>" placeholder="Tìm tên giày hoặc thương hiệu" aria-label="Tìm kiếm">
      <select name="sort" aria-label="Sắp xếp" onchange="this.form.submit()">
        <option value="new" <?= $sort === 'new' ? 'selected' : '' ?>>Mới nhất</option>
        <option value="asc" <?= $sort === 'asc' ? 'selected' : '' ?>>Giá thấp đến cao</option>
        <option value="desc" <?= $sort === 'desc' ? 'selected' : '' ?>>Giá cao đến thấp</option>
      </select>
      <button class="btn btn-sm" type="submit">Tìm</button>
    </form>
  </div>

  <?php if (!$products): ?>
    <div class="empty"><p>Không tìm thấy sản phẩm phù hợp.</p><a class="btn btn-line" href="<?= url() ?>">Xem tất cả sản phẩm</a></div>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($products as $p) include __DIR__ . '/includes/product_card.php'; ?>
    </div>
    <?php if ($pages > 1): ?>
    <nav class="pager" aria-label="Phân trang">
      <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a class="<?= $i === $page ? 'on' : '' ?>" href="<?= e(paginate_url(['page' => $i])) ?>#san-pham"><?= $i ?></a>
      <?php endfor; ?>
    </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
