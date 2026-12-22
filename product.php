<?php
require_once __DIR__ . '/includes/bootstrap.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = db_query_one(
    "SELECT p.*, c.CategoryName
     FROM products p
     LEFT JOIN categories c ON p.CategoryID = c.CategoryID
     WHERE p.ProductID = ? AND p.Status = 1",
    'i',
    [$id]
);

if (!$product) {
    set_flash('warning', 'Không tìm thấy sản phẩm này.');
    header('Location: menu.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!verify_csrf()) {
        set_flash('error', 'Phiên làm việc không hợp lệ.');
    } else {
        $author = trim($_POST['author_name'] ?? '');
        if ($author === '' && is_logged_in()) {
            $author = $_SESSION['DisplayName'] ?? $_SESSION['Username'];
        }
        $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
        $comment = trim($_POST['comment'] ?? '');
        $username = is_logged_in() ? $_SESSION['Username'] : null;

        if ($author !== '' && $comment !== '') {
            db_execute(
                "INSERT INTO reviews (ProductID, Username, AuthorName, Rating, Comment, IsApproved)
                 VALUES (?, ?, ?, ?, ?, 1)",
                'issis',
                [$id, $username, $author, $rating, $comment]
            );
            set_flash('success', 'Cảm ơn bạn đã gửi đánh giá cho ' . $product['ProductName'] . '!');
            header('Location: product.php?id=' . $id . '#reviews');
            exit;
        }
        set_flash('error', 'Vui lòng nhập tên và nội dung đánh giá.');
    }
}

$reviews = db_query_all(
    "SELECT * FROM reviews WHERE ProductID = ? AND IsApproved = 1 ORDER BY CreatedAt DESC",
    'i',
    [$id]
);

$avgRating = 5.0;
if (!empty($reviews)) {
    $sum = array_sum(array_map(fn($r) => (int)$r['Rating'], $reviews));
    $avgRating = round($sum / count($reviews), 1);
}

$related = db_query_all(
    "SELECT p.*, c.CategoryName
     FROM products p
     LEFT JOIN categories c ON p.CategoryID = c.CategoryID
     WHERE p.Status = 1 AND p.ProductID != ?
     ORDER BY (p.CategoryID = ?) DESC, p.SoldCount DESC
     LIMIT 3",
    'ii',
    [$id, (int)$product['CategoryID']]
);

$pageTitle = $product['ProductName'] . ' — 22COFFEE';
$activePage = 'product.php';
require_once __DIR__ . '/includes/header.php';
?>

<section class="section" style="padding-top: 28px;">
  <div class="container">
    <div class="breadcrumb" style="color: var(--muted); margin-bottom:18px;">
      <a href="index.php">Trang chủ</a>
      <span>/</span>
      <a href="menu.php">Thực đơn</a>
      <span>/</span>
      <a href="menu.php?category=<?= (int)$product['CategoryID'] ?>"><?= e($product['CategoryName']) ?></a>
      <span>/</span>
      <span style="color: var(--ink); font-weight: 600;"><?= e($product['ProductName']) ?></span>
    </div>

    <div class="detail-shell">
      <div class="detail-visual-col">
        <div class="detail-media">
          <img src="<?= e(asset_url($product['Image'])) ?>" alt="<?= e($product['ProductName']) ?>" />
        </div>
        <div class="detail-notes-grid">
          <div class="note-tile">
            <strong>Rang mộc</strong>
            <span>Nguyên chất 100%</span>
          </div>
          <div class="note-tile">
            <strong>350–500 ml</strong>
            <span>Size S / M / L</span>
          </div>
          <div class="note-tile">
            <strong><?= (int)$product['SoldCount'] ?>+ ly</strong>
            <span>Đã phục vụ</span>
          </div>
        </div>
      </div>

      <div class="detail-info-col">
        <div>
          <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin-bottom:10px;">
            <span class="badge badge-gold"><?= e($product['CategoryName'] ?? '22COFFEE') ?></span>
            <?php if (!empty($product['Tag'])): ?>
              <span class="badge badge-neutral"><?= e($product['Tag']) ?></span>
            <?php endif; ?>
            <span class="text-muted" style="font-size:13px;">
              <strong style="color: var(--gold-dark);">★ <?= $avgRating ?></strong>
              (<?= count($reviews) ?> đánh giá)
            </span>
          </div>

          <h1 style="font-size: clamp(1.75rem, 2.8vw, 2.3rem); font-weight: 800;"><?= e($product['ProductName']) ?></h1>
          <p class="text-muted mt-1" style="font-size: 15px; line-height: 1.7;"><?= e($product['Description']) ?></p>

          <div class="detail-price-box">
            <div>
              <div class="detail-price" id="liveProductPrice" data-base-price="<?= (int)$product['Price'] ?>">
                <?= money_vnd($product['Price']) ?>
              </div>
              <small id="unitPriceNote" class="text-muted">Giá cho 1 ly đã chọn</small>
            </div>
            <span class="badge badge-success"><i class="fa-solid fa-check"></i> Còn hàng</span>
          </div>

          <form method="POST" action="add_to_cart.php" id="productOrderForm">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)$product['ProductID'] ?>" />

            <div class="option-group" style="margin-top:14px;">
              <span class="option-label">1. Chọn kích cỡ</span>
              <div class="option-pills">
                <label class="option-pill">
                  <input type="radio" name="size" value="S" data-delta="-5000" />
                  <span>Size S (-5.000đ)</span>
                </label>
                <label class="option-pill">
                  <input type="radio" name="size" value="M" data-delta="0" checked />
                  <span>Size M (Chuẩn)</span>
                </label>
                <label class="option-pill">
                  <input type="radio" name="size" value="L" data-delta="10000" />
                  <span>Size L (+10.000đ)</span>
                </label>
              </div>
            </div>

            <div class="option-group" style="margin-top:16px;">
              <span class="option-label">2. Mức đường</span>
              <div class="option-pills">
                <?php foreach (['0% đường', '50% đường', '70% đường', '100% đường'] as $i => $s): ?>
                  <label class="option-pill">
                    <input type="radio" name="sugar" value="<?= e($s) ?>" <?= $i === 2 ? 'checked' : '' ?> />
                    <span><?= e($s) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="option-group" style="margin-top:16px;">
              <span class="option-label">3. Đá / Nhiệt độ</span>
              <div class="option-pills">
                <?php foreach (['Đá vừa', 'Ít đá', 'Không đá', 'Uống nóng'] as $i => $ice): ?>
                  <label class="option-pill">
                    <input type="radio" name="ice" value="<?= e($ice) ?>" <?= $i === 0 ? 'checked' : '' ?> />
                    <span><?= e($ice) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="option-group" style="margin-top:16px;">
              <span class="option-label">4. Topping thêm (tùy chọn)</span>
              <div class="option-pills">
                <?php foreach (TOPPINGS as $tpName => $tpPrice): ?>
                  <label class="option-pill">
                    <input type="checkbox" name="toppings[]" value="<?= e($tpName) ?>" data-delta="<?= (int)$tpPrice ?>" />
                    <span><?= e($tpName) ?> (+<?= number_format($tpPrice, 0, ',', '.') ?>đ)</span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="detail-actions-row">
              <div class="qty-stepper">
                <button type="button" data-qty-step="-1" aria-label="Giảm số lượng">−</button>
                <input type="number" name="quantity" value="1" min="1" max="50" />
                <button type="button" data-qty-step="1" aria-label="Tăng số lượng">+</button>
              </div>
              <button type="submit" name="redirect" value="cart.php" class="btn btn-copper btn-lg">
                <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ
              </button>
              <button type="submit" name="redirect" value="checkout.php" class="btn btn-primary btn-lg">
                Mua ngay
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Reviews -->
<section class="section section--soft" id="reviews">
  <div class="container">
    <div class="checkout-grid">
      <div>
        <h2 class="section-heading" style="font-size:1.6rem;">Đánh giá từ khách hàng</h2>
        <div class="mt-2" style="display:grid; gap:14px;">
          <?php if (empty($reviews)): ?>
            <div class="card">
              <p class="text-muted">Chưa có đánh giá nào cho món này. Hãy là người đầu tiên chia sẻ cảm nhận!</p>
            </div>
          <?php else: ?>
            <?php foreach ($reviews as $rv): ?>
              <div class="card" style="padding:18px 20px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                  <strong><?= e($rv['AuthorName']) ?></strong>
                  <span class="stars"><?= str_repeat('★', (int)$rv['Rating']) ?></span>
                </div>
                <p class="text-muted" style="font-size:14px;"><?= e($rv['Comment']) ?></p>
                <small style="color:var(--muted-light);"><?= date('d/m/Y H:i', strtotime($rv['CreatedAt'])) ?></small>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <div class="card">
        <h3 class="card-title">Viết đánh giá của bạn</h3>
        <form method="POST">
          <?= csrf_field() ?>
          <div class="form-group">
            <label class="form-label" for="author_name">Tên của bạn</label>
            <input id="author_name" type="text" name="author_name" class="form-control"
                   value="<?= e($_SESSION['DisplayName'] ?? '') ?>" autocomplete="name" required placeholder="VD: Minh Anh" />
          </div>
          <div class="form-group">
            <label class="form-label" for="rating">Số sao</label>
            <select id="rating" name="rating" class="form-control">
              <option value="5">★★★★★ — Rất tuyệt vời</option>
              <option value="4">★★★★☆ — Ngon, đáng thử</option>
              <option value="3">★★★☆☆ — Ổn áp</option>
              <option value="2">★★☆☆☆ — Cần cải thiện</option>
              <option value="1">★☆☆☆☆ — Chưa hài lòng</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="comment">Cảm nhận</label>
            <textarea id="comment" name="comment" class="form-control" required placeholder="Chia sẻ hương vị món đồ uống này..."></textarea>
          </div>
          <button type="submit" name="submit_review" class="btn btn-primary btn-block">Gửi đánh giá</button>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- Related -->
<?php if (!empty($related)): ?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <h2 class="section-heading">Có thể bạn sẽ thích</h2>
      <a href="menu.php" class="btn btn-outline">Xem thêm</a>
    </div>
    <div class="product-grid">
      <?php foreach ($related as $p): ?>
        <article class="product-card">
          <a href="product.php?id=<?= (int)$p['ProductID'] ?>" class="product-media">
            <img src="<?= e(asset_url($p['Image'])) ?>" alt="<?= e($p['ProductName']) ?>" loading="lazy" />
          </a>
          <div class="product-body">
            <span class="product-cat"><?= e($p['CategoryName'] ?? '22COFFEE') ?></span>
            <h3 class="product-title"><a href="product.php?id=<?= (int)$p['ProductID'] ?>"><?= e($p['ProductName']) ?></a></h3>
            <p class="product-desc"><?= e($p['Description']) ?></p>
            <div class="product-foot">
              <span class="product-price"><?= money_vnd($p['Price']) ?></span>
              <a href="product.php?id=<?= (int)$p['ProductID'] ?>" class="btn btn-outline btn-sm">Chọn món</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
