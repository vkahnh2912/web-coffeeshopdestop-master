<?php
$pageTitle = 'Thực đơn — 22COFFEE';
$activePage = 'menu.php';
require_once __DIR__ . '/includes/header.php';

$catId = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$q = trim($_GET['q'] ?? '');
$sort = $_GET['sort'] ?? 'popular';

$categories = db_query_all("SELECT * FROM categories ORDER BY CategoryID ASC");

$where = ['p.Status = 1'];
$types = '';
$params = [];

if ($catId > 0) {
    $where[] = 'p.CategoryID = ?';
    $types .= 'i';
    $params[] = $catId;
}
if ($q !== '') {
    $where[] = '(p.ProductName LIKE ? OR p.Description LIKE ?)';
    $types .= 'ss';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
}

$orderSql = match ($sort) {
    'price_asc' => 'p.Price ASC',
    'price_desc' => 'p.Price DESC',
    'newest' => 'p.ProductID DESC',
    default => 'p.SoldCount DESC, p.IsFeatured DESC',
};

$sql = "SELECT p.*, c.CategoryName
        FROM products p
        LEFT JOIN categories c ON p.CategoryID = c.CategoryID
        WHERE " . implode(' AND ', $where) . "
        ORDER BY $orderSql";
$products = db_query_all($sql, $types, $params);
?>

<section class="page-banner">
  <div class="container page-banner-inner">
    <div>
      <div class="breadcrumb">
        <a href="index.php">Trang chủ</a>
        <span>/</span>
        <span>Thực đơn</span>
      </div>
      <h1>Thực đơn 22COFFEE</h1>
      <p>Từng công thức được cân chỉnh từ hạt cà phê rang mộc, sữa tươi thanh trùng, trà nguyên lá và bánh nướng bơ Pháp.</p>
    </div>
    <div class="banner-meta">
      <div class="banner-chip"><strong><?= count($products) ?> món</strong> Đang hiển thị</div>
      <div class="banner-chip"><strong>Size S / M / L</strong> Kèm topping riêng</div>
    </div>
  </div>
</section>

<main class="section">
  <div class="container">
    <div class="menu-toolbar">
      <!-- Wide Search Bar (h6) -->
      <form method="GET" action="menu.php" class="menu-search-row">
        <?php if ($catId > 0): ?>
          <input type="hidden" name="category" value="<?= $catId ?>" />
        <?php endif; ?>
        <div class="menu-search-input-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" name="q" value="<?= e($q) ?>" placeholder="Tìm món đồ uống, trà trái cây, bánh ngọt..." aria-label="Tìm món đồ uống" />
        </div>
        <select name="sort" class="menu-sort-select" aria-label="Sắp xếp" onchange="this.form.submit()">
          <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Bán chạy nhất</option>
          <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Giá thấp → cao</option>
          <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Giá cao → thấp</option>
          <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Món mới nhất</option>
        </select>
        <button type="submit" class="btn btn-primary menu-filter-btn"><i class="fa-solid fa-sliders"></i> Lọc</button>
      </form>

      <div class="pill-tabs">
        <a href="menu.php<?= $q !== '' ? '?q=' . urlencode($q) : '' ?>" class="pill-tab <?= $catId === 0 ? 'is-active' : '' ?>">Tất cả</a>
        <?php foreach ($categories as $cat): ?>
          <a href="menu.php?category=<?= (int)$cat['CategoryID'] ?><?= $q !== '' ? '&q=' . urlencode($q) : '' ?>"
             class="pill-tab <?= $catId === (int)$cat['CategoryID'] ? 'is-active' : '' ?>">
            <?= e($cat['CategoryName']) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if (empty($products)): ?>
      <div class="empty-state">
        <i class="fa-solid fa-mug-hot"></i>
        <h3>Chưa tìm thấy món phù hợp</h3>
        <p>Thử đổi từ khóa hoặc chọn danh mục khác để khám phá thực đơn của 22COFFEE.</p>
        <a href="menu.php" class="btn btn-primary">Xem tất cả đồ uống</a>
      </div>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($products as $p): ?>
          <article class="product-card">
            <a href="product.php?id=<?= (int)$p['ProductID'] ?>" class="product-media">
              <img src="<?= e(asset_url($p['Image'])) ?>" alt="<?= e($p['ProductName']) ?>" loading="lazy" />
              <?php if (!empty($p['Tag'])): ?>
                <span class="product-tag"><?= e($p['Tag']) ?></span>
              <?php endif; ?>
            </a>
            <div class="product-body">
              <span class="product-cat"><?= e($p['CategoryName'] ?? '22COFFEE') ?></span>
              <h3 class="product-title">
                <a href="product.php?id=<?= (int)$p['ProductID'] ?>"><?= e($p['ProductName']) ?></a>
              </h3>
              <p class="product-desc"><?= e($p['Description']) ?></p>
              <div class="product-foot">
                <span class="product-price"><?= money_vnd($p['Price']) ?></span>
                <div style="display:flex; gap:8px;">
                  <a href="product.php?id=<?= (int)$p['ProductID'] ?>" class="btn btn-outline btn-sm">Chi tiết</a>
                  <form method="POST" action="add_to_cart.php">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$p['ProductID'] ?>" />
                    <input type="hidden" name="quantity" value="1" />
                    <input type="hidden" name="size" value="M" />
                    <input type="hidden" name="redirect" value="cart.php" />
                    <button type="submit" class="btn btn-copper btn-sm" aria-label="Thêm <?= e($p['ProductName']) ?> vào giỏ">
                      <i class="fa-solid fa-cart-plus"></i>
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
