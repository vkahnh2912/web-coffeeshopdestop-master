<?php
$pageTitle = '22COFFEE — Flagship Coffee Roastery & Không gian cảm hứng';
$activePage = 'index.php';
require_once __DIR__ . '/includes/header.php';

$categories = db_query_all(
    "SELECT c.CategoryID, c.CategoryName, COUNT(p.ProductID) AS total
     FROM categories c
     LEFT JOIN products p ON p.CategoryID = c.CategoryID AND p.Status = 1
     GROUP BY c.CategoryID, c.CategoryName
     HAVING total > 0
     ORDER BY c.CategoryID ASC"
);

$allProducts = db_query_all(
    "SELECT p.*, c.CategoryName
     FROM products p
     LEFT JOIN categories c ON p.CategoryID = c.CategoryID
     WHERE p.Status = 1
     ORDER BY p.IsFeatured DESC, p.SoldCount DESC, p.ProductID ASC"
);

$featuredProducts = array_slice($allProducts, 0, 6);
$productsByCat = [];
foreach ($allProducts as $prod) {
    $productsByCat[(int)$prod['CategoryID']][] = $prod;
}

$spotlightProducts = db_query_all(
    "SELECT * FROM products WHERE ProductID IN (4, 9, 10) AND Status = 1 ORDER BY FIELD(ProductID, 4, 9, 10)"
);
if (count($spotlightProducts) < 3) {
    $spotlightProducts = array_slice($allProducts, 0, 3);
}

$reviews = db_query_all(
    "SELECT r.*, p.ProductName
     FROM reviews r
     LEFT JOIN products p ON r.ProductID = p.ProductID
     WHERE r.IsApproved = 1
     ORDER BY r.CreatedAt DESC
     LIMIT 12"
);

$totalProducts = count($allProducts);
$totalSold = (int)(db_query_one("SELECT COALESCE(SUM(SoldCount), 0) AS c FROM products")['c'] ?? 0);

$catIcons = ['fa-mug-hot', 'fa-whiskey-glass', 'fa-leaf', 'fa-blender', 'fa-lemon', 'fa-bread-slice'];

function render_product_card(array $p): void {
?>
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
        <form method="POST" action="add_to_cart.php">
          <?= csrf_field() ?>
          <input type="hidden" name="id" value="<?= (int)$p['ProductID'] ?>" />
          <input type="hidden" name="quantity" value="1" />
          <input type="hidden" name="size" value="M" />
          <input type="hidden" name="redirect" value="cart.php" />
          <button type="submit" class="btn btn-copper btn-sm">
            <i class="fa-solid fa-cart-plus"></i> Đặt mua
          </button>
        </form>
      </div>
    </div>
  </article>
<?php
}
?>

<main>
  <!-- Hero (Pixel-flush top alignment) -->
  <section class="hero">
    <div class="container hero-grid">
      <div class="hero-content">
        <div>
          <span class="eyebrow"><i class="fa-solid fa-crown"></i> Flagship Roastery • Yên Bái</span>
          <h1 class="hero-title">
            Khơi nguồn <span class="accent">cảm hứng</span> từ từng tách cà phê nguyên bản
          </h1>
          <p class="hero-desc">
            Không gian 3 tầng ấm áp giữa lòng thành phố — nơi hội tụ hơn <?= $totalProducts ?> thức uống rang mộc, trà trái cây thanh mát và bánh nướng bơ Pháp ra lò mỗi sáng. Đặt online giao nhanh hoặc ghé quán tận hưởng từng khoảnh khắc đáng nhớ.
          </p>
          <div class="hero-actions">
            <a href="menu.php" class="btn btn-primary btn-lg"><i class="fa-solid fa-mug-saucer"></i> Khám phá <?= $totalProducts ?>+ món</a>
            <a href="contact.php" class="btn btn-outline btn-lg"><i class="fa-regular fa-calendar-check"></i> Đặt bàn trước</a>
          </div>
        </div>

        <div class="hero-stats">
          <div class="hero-stat">
            <strong><?= $totalProducts ?>+</strong>
            <span>Đồ uống &amp; bánh nướng</span>
          </div>
          <div class="hero-stat">
            <strong><?= number_format($totalSold) ?>+</strong>
            <span>Ly đã phục vụ</span>
          </div>
          <div class="hero-stat">
            <strong>3 tầng</strong>
            <span>Không gian đẳng cấp</span>
          </div>
        </div>
      </div>

      <div class="hero-visual">
        <div class="hero-frame">
          <img src="assets/img/gen/roastery_hero.jpg" alt="Không gian 3 tầng sang trọng của 22COFFEE" />
        </div>
        <div class="hero-float-top">
          <i class="fa-solid fa-star"></i> 4.9/5 • 1.200+ khách yêu thích
        </div>
        <div class="hero-float-card">
          <div class="hero-float-icon"><i class="fa-solid fa-award"></i></div>
          <div>
            <strong>Hạt rang mộc 100%</strong>
            <span>Mẻ rang mới mỗi tuần từ Cầu Đất</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Calm Static Trust Strip -->
  <div class="trust-strip" aria-label="Điểm nổi bật 22COFFEE">
    <div class="container trust-row-clean">
      <span class="trust-item"><i class="fa-solid fa-seedling"></i> Rang mộc Cầu Đất</span>
      <span class="trust-item"><i class="fa-solid fa-mug-hot"></i> Chuẩn Barista</span>
      <span class="trust-item"><i class="fa-solid fa-bread-slice"></i> Bánh bơ Pháp mỗi sáng</span>
      <span class="trust-item"><i class="fa-solid fa-motorcycle"></i> Giao nhanh 25 phút</span>
      <span class="trust-item"><i class="fa-solid fa-wifi"></i> 3 tầng • Wi-Fi &amp; Ổ cắm</span>
    </div>
  </div>

  <!-- 6-Category Showcase -->
  <section class="section section--soft">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow">Danh mục đa dạng</span>
          <h2 class="section-heading">Chọn vị hợp tâm trạng</h2>
          <p class="section-sub">Từ cà phê phin truyền thống, espresso Ý, matcha kem cheese đến cold brew cam vàng và bánh ngọt cao cấp.</p>
        </div>
        <a href="menu.php" class="btn btn-outline">Xem toàn bộ menu <i class="fa-solid fa-arrow-right"></i></a>
      </div>

      <div class="category-grid">
        <?php foreach ($categories as $idx => $cat): ?>
          <a href="menu.php?category=<?= (int)$cat['CategoryID'] ?>" class="category-card">
            <div class="category-icon">
              <i class="fa-solid <?= $catIcons[$idx % count($catIcons)] ?>"></i>
            </div>
            <div>
              <strong><?= e($cat['CategoryName']) ?></strong>
              <span><?= (int)$cat['total'] ?> món đang phục vụ</span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Dark Espresso Spotlight Band -->
  <section class="spotlight-band">
    <div class="container spotlight-grid">
      <div>
        <span class="eyebrow" style="background:rgba(176,138,34,0.28); color:#f3e8c8; border:1px solid rgba(210,180,140,0.35);">
          <i class="fa-solid fa-gem"></i> Bộ sưu tập đặc trưng
        </span>
        <h2>Ba hương vị làm nên tên tuổi 22COFFEE</h2>
        <p>Được khách quen bình chọn nhiều nhất trong năm qua — từ lớp kem muối mặn béo mịn đến hương cam vàng tươi mát ủ lạnh 18 giờ và trà vải hoa hồng thanh dịu.</p>
        <div class="mt-3" style="display:flex; gap:12px; flex-wrap:wrap;">
          <a href="menu.php" class="btn btn-gold btn-lg">Thưởng thức ngay <i class="fa-solid fa-arrow-right"></i></a>
          <a href="about.php" class="btn btn-outline-light btn-lg">Câu chuyện rang xay</a>
        </div>
      </div>

      <div class="spotlight-cards">
        <?php foreach ($spotlightProducts as $sp): ?>
          <a href="product.php?id=<?= (int)$sp['ProductID'] ?>" class="spotlight-mini">
            <img src="<?= e(asset_url($sp['Image'])) ?>" alt="<?= e($sp['ProductName']) ?>" loading="lazy" />
            <div class="spotlight-mini-body">
              <strong><?= e($sp['ProductName']) ?></strong>
              <span><?= money_vnd($sp['Price']) ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Interactive Tabbed Menu Preview -->
  <section class="section">
    <div class="container">
      <div class="section-head" style="margin-bottom:24px;">
        <div>
          <span class="eyebrow"><i class="fa-solid fa-fire"></i> Menu hôm nay</span>
          <h2 class="section-heading">Khám phá hương vị mới mỗi ngày</h2>
          <p class="section-sub">Chọn nhanh từng nhóm món ngay bên dưới — đầy đủ size S/M/L, tùy chỉnh đường &amp; đá theo gu của bạn.</p>
        </div>
        <a href="menu.php" class="btn btn-primary">Mở toàn bộ <?= $totalProducts ?> món <i class="fa-solid fa-arrow-right"></i></a>
      </div>

      <div class="pill-tabs" style="margin-bottom:30px;">
        <button type="button" class="pill-tab is-active" data-home-tab="featured">Nổi bật nhất</button>
        <?php foreach ($categories as $cat): ?>
          <button type="button" class="pill-tab" data-home-tab="cat-<?= (int)$cat['CategoryID'] ?>">
            <?= e($cat['CategoryName']) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <div class="product-grid home-menu-pane is-active" id="pane-featured">
        <?php foreach ($featuredProducts as $p) render_product_card($p); ?>
      </div>

      <?php foreach ($categories as $cat):
        $cid = (int)$cat['CategoryID'];
        $catItems = array_slice($productsByCat[$cid] ?? [], 0, 6);
      ?>
        <div class="product-grid home-menu-pane" id="pane-cat-<?= $cid ?>">
          <?php foreach ($catItems as $p) render_product_card($p); ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- 3-Floor Flagship Architecture -->
  <section class="section section--soft">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow"><i class="fa-solid fa-building"></i> Không gian 3 tầng</span>
          <h2 class="section-heading">Trải nghiệm quán cà phê quy mô flagship</h2>
          <p class="section-sub">Mỗi tầng được thiết kế với một nhịp cảm xúc riêng — đáp ứng trọn vẹn nhu cầu làm việc, hẹn hò và thư giãn.</p>
        </div>
      </div>

      <div class="floors-grid">
        <article class="floor-card">
          <div class="floor-media">
            <img src="coffeeshopdestop-master/assets/img/quancf.jpg" alt="Tầng 1 Quầy Rang và Espresso Bar" loading="lazy" />
            <span class="floor-badge">TẦNG 1 • BAR</span>
          </div>
          <div class="floor-body">
            <h3>Quầy Rang &amp; Espresso Bar</h3>
            <p>Không gian mở ngập tràn hương cà phê mới rang, trực tiếp xem barista chiết xuất espresso và rót latte art tinh tế.</p>
          </div>
        </article>

        <article class="floor-card">
          <div class="floor-media">
            <img src="coffeeshopdestop-master/assets/img/ft1.jpg" alt="Tầng 2 Không gian làm việc và đọc sách" loading="lazy" />
            <span class="floor-badge">TẦNG 2 • WORKSPACE</span>
          </div>
          <div class="floor-body">
            <h3>Không gian Làm việc &amp; Đọc sách</h3>
            <p>Ánh sáng dịu mắt, bàn rộng có ổ cắm điện, Wi-Fi tốc độ cao và phòng họp nhóm riêng tư cho học tập &amp; sáng tạo.</p>
          </div>
        </article>

        <article class="floor-card">
          <div class="floor-media">
            <img src="coffeeshopdestop-master/assets/img/relax.jpg" alt="Tầng 3 Lounge và Acoustic Rooftop" loading="lazy" />
            <span class="floor-badge">TẦNG 3 • LOUNGE</span>
          </div>
          <div class="floor-body">
            <h3>Lounge &amp; Acoustic Rooftop</h3>
            <p>Góc chill ngắm hoàng hôn thành phố với ghế gỗ ấm, cây xanh thoáng mát và những đêm nhạc acoustic dịu êm cuối tuần.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- 4-Step Craft Process -->
  <section class="section">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow"><i class="fa-solid fa-mortar-pestle"></i> Quy trình chuẩn vị</span>
          <h2 class="section-heading">Hành trình từ nông trại đến tách cà phê</h2>
        </div>
      </div>

      <div class="process-grid">
        <div class="process-card">
          <div class="process-num">01</div>
          <h3>Tuyển hạt vùng cao</h3>
          <p>Thu hái chín 100% từ Cầu Đất (Lâm Đồng) và nông trại Đắk Lắk đạt chuẩn hương vị.</p>
        </div>
        <div class="process-card">
          <div class="process-num">02</div>
          <h3>Rang mộc thủ công</h3>
          <p>Mẻ rang nhỏ kiểm soát nhiệt độ chính xác mỗi tuần, tuyệt đối không tẩm phụ gia.</p>
        </div>
        <div class="process-card">
          <div class="process-num">03</div>
          <h3>Ủ &amp; chiết xuất tinh tế</h3>
          <p>Cold brew ủ lạnh 18 giờ, espresso chuẩn áp suất 9 bar, phin truyền thống chậm rãi.</p>
        </div>
        <div class="process-card">
          <div class="process-num">04</div>
          <h3>Phục vụ trọn cảm xúc</h3>
          <p>Tùy biến size, đường, đá theo gu riêng và giữ trọn hương vị khi giao đến tận tay bạn.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Flagship Combos & Offers -->
  <section class="section section--soft">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow"><i class="fa-solid fa-tags"></i> Ưu đãi độc quyền</span>
          <h2 class="section-heading">Combo tiết kiệm cho mọi khoảnh khắc</h2>
        </div>
      </div>

      <div class="combo-grid">
        <div class="combo-card">
          <span class="badge badge-gold" style="align-self:flex-start;">Buổi sáng năng lượng</span>
          <h3>Combo Sáng Tỉnh Táo</h3>
          <div class="combo-price">59.000đ <small>67.000đ</small></div>
          <ul class="combo-list">
            <li><i class="fa-solid fa-check"></i> 1 Croissant Bơ Pháp nướng nóng</li>
            <li><i class="fa-solid fa-check"></i> 1 Cà phê đen / sữa / Americano</li>
            <li><i class="fa-solid fa-check"></i> Áp dụng khung giờ 07:00 – 11:00</li>
          </ul>
          <a href="combo.php#morning" class="btn btn-outline btn-block">Chọn món &amp; đặt combo</a>
        </div>

        <div class="combo-card combo-card--featured">
          <span class="badge" style="align-self:flex-start; background:var(--gold); color:#fff;">Phổ biến nhất</span>
          <h3>Bộ Đôi Signature 22</h3>
          <div class="combo-price">85.000đ <small>98.000đ</small></div>
          <ul class="combo-list">
            <li><i class="fa-solid fa-check"></i> 1 Cà phê muối béo mịn (Size M)</li>
            <li><i class="fa-solid fa-check"></i> 1 Cold Brew Cam Vàng (Size M)</li>
            <li><i class="fa-solid fa-check"></i> Tặng kèm ưu tiên pha chế &amp; đá riêng</li>
          </ul>
          <a href="combo.php#signature" class="btn btn-gold btn-block">Chọn vị &amp; đặt ngay</a>
        </div>

        <div class="combo-card">
          <span class="badge badge-gold" style="align-self:flex-start;">Đặt bàn &amp; Nhóm</span>
          <h3>Gói Họp Nhóm &amp; Workshop</h3>
          <div class="combo-price">Ưu đãi 15%</div>
          <ul class="combo-list">
            <li><i class="fa-solid fa-check"></i> Khu vực riêng tầng 2 từ 6–25 khách</li>
            <li><i class="fa-solid fa-check"></i> Máy chiếu, Wi-Fi riêng &amp; ổ cắm đầy đủ</li>
            <li><i class="fa-solid fa-check"></i> Giảm 15% tổng bill đồ uống &amp; bánh</li>
          </ul>
          <a href="combo.php#group" class="btn btn-outline btn-block">Đặt lịch theo nhóm</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Customer Reviews Carousel (h1) -->
  <?php if (!empty($reviews)): ?>
  <section class="section">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow"><i class="fa-solid fa-heart"></i> Khách hàng nói gì</span>
          <h2 class="section-heading">Những khoảnh khắc đáng nhớ tại quán</h2>
        </div>
      </div>
      <div class="carousel-wrap">
        <button type="button" class="carousel-side-btn carousel-side-btn--prev" id="revPrev" aria-label="Xem đánh giá trước">
          <i class="fa-solid fa-chevron-left"></i>
        </button>
        <div class="review-carousel" id="reviewCarousel">
          <?php foreach ($reviews as $rv): ?>
            <article class="review-card">
              <div class="stars" aria-label="<?= (int)$rv['Rating'] ?> trên 5 sao">
                <?= str_repeat('★', (int)$rv['Rating']) . str_repeat('☆', max(0, 5 - (int)$rv['Rating'])) ?>
              </div>
              <p class="review-quote">“<?= e($rv['Comment']) ?>”</p>
              <div class="review-author">
                <div>
                  <strong><?= e($rv['AuthorName']) ?></strong>
                  <span><?= e($rv['ProductName'] ?: 'Khách hàng 22COFFEE') ?></span>
                </div>
                <span class="badge badge-gold">Đã trải nghiệm</span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <button type="button" class="carousel-side-btn carousel-side-btn--next" id="revNext" aria-label="Xem đánh giá tiếp theo">
          <i class="fa-solid fa-chevron-right"></i>
        </button>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Grand CTA Band -->
  <section class="section" style="padding-top: 20px;">
    <div class="container">
      <div class="cta-band">
        <div>
          <h2>Sẵn sàng cho trải nghiệm cà phê đỉnh cao hôm nay?</h2>
          <p>Hơn <?= $totalProducts ?> món đồ uống &amp; bánh nướng bơ Pháp luôn sẵn sàng. Đặt online giao tận nơi trong 25 phút hoặc đặt bàn trước tại 22COFFEE.</p>
        </div>
        <div class="cta-actions">
          <a href="menu.php" class="btn btn-gold btn-lg">Đặt món ngay</a>
          <a href="contact.php" class="btn btn-light btn-lg">Đặt bàn nhóm</a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
