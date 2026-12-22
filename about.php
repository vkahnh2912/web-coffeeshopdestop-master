<?php
$pageTitle = 'Về chúng tôi — 22COFFEE';
$activePage = 'about.php';
require_once __DIR__ . '/includes/header.php';

$totalProducts = (int)(db_query_one("SELECT COUNT(*) AS c FROM products WHERE Status = 1")['c'] ?? 24);
$totalSold = (int)(db_query_one("SELECT COALESCE(SUM(SoldCount), 0) AS c FROM products")['c'] ?? 0);
$totalReviews = (int)(db_query_one("SELECT COUNT(*) AS c FROM reviews WHERE IsApproved = 1")['c'] ?? 0);
?>

<section class="page-banner">
  <div class="container page-banner-inner">
    <div>
      <div class="breadcrumb">
        <a href="index.php">Trang chủ</a>
        <span>/</span>
        <span>Về chúng tôi</span>
      </div>
      <h1>Câu chuyện của 22COFFEE</h1>
      <p>Hành trình xây dựng không gian cà phê rang mộc 3 tầng tại <?= e(STORE_ADDRESS) ?> — từ những mẻ hạt tuyển chọn đến từng phút giây an yên của khách quen.</p>
    </div>
    <div class="banner-meta">
      <div class="banner-chip"><strong>Từ 2022</strong> Thành lập tại Yên Bái</div>
      <div class="banner-chip"><strong>100% mộc</strong> Rang mới mỗi tuần</div>
    </div>
  </div>
</section>

<main>
  <!-- 1. Khởi nguồn -->
  <section class="section">
    <div class="container split-grid">
      <div>
        <span class="eyebrow">Khởi nguồn</span>
        <h2 class="section-heading">Một ly cà phê ngon bắt đầu từ sự tử tế</h2>
        <p class="section-sub">
          22COFFEE ra đời từ mong muốn giản dị: tạo ra một góc quán đủ ấm áp để bất kỳ ai cũng có thể tìm lại sự tập trung hay một buổi chiều thư thái bên bạn bè. Chúng tôi chọn từng mẻ hạt Arabica và Robusta rang mộc, giữ nguyên hương thơm tự nhiên thay vì chạy theo phụ gia hay độ ngọt gắt.
        </p>
        <p class="section-sub">
          Mỗi buổi sáng tại <?= e(STORE_ADDRESS) ?>, hương cà phê mới rang quyện cùng mùi bơ Pháp từ những chiếc croissant vừa ra lò — đó là lời chào quen thuộc mà 22COFFEE muốn gửi đến bạn mỗi ngày.
        </p>
        <div class="mt-3" style="display:flex; gap:12px; flex-wrap:wrap;">
          <a href="menu.php" class="btn btn-primary">Thử menu <?= $totalProducts ?>+ món</a>
          <a href="combo.php#group" class="btn btn-outline">Đặt bàn hội nhóm</a>
        </div>
      </div>
      <div class="split-photo">
        <img src="coffeeshopdestop-master/assets/img/ft11.jpg" alt="Không gian ấm cúng tại 22COFFEE" loading="lazy" />
      </div>
    </div>
  </section>

  <!-- 2. Con số ấn tượng -->
  <section class="about-stats-band">
    <div class="container about-stats-grid">
      <div class="about-stat-item">
        <strong>2022</strong>
        <span>Năm bắt đầu hành trình</span>
      </div>
      <div class="about-stat-item">
        <strong><?= $totalProducts ?>+</strong>
        <span>Đồ uống &amp; bánh nướng</span>
      </div>
      <div class="about-stat-item">
        <strong><?= number_format($totalSold) ?>+</strong>
        <span>Ly cà phê đã phục vụ</span>
      </div>
      <div class="about-stat-item">
        <strong>4.9/5</strong>
        <span>Điểm hài lòng (<?= max(1, $totalReviews) ?>+ nhận xét)</span>
      </div>
    </div>
  </section>

  <!-- 3. Hành trình phát triển (Timeline) -->
  <section class="section section--soft">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow">Cột mốc</span>
          <h2 class="section-heading">Hành trình phát triển 22COFFEE</h2>
          <p class="section-sub">Từng bước nhỏ nhưng bền bỉ để mang trải nghiệm cà phê chỉn chu hơn đến với Yên Bái.</p>
        </div>
      </div>

      <div class="process-grid">
        <div class="process-card">
          <div class="process-num">2022</div>
          <h3>Ý tưởng đầu tiên</h3>
          <p>Bắt đầu thử nghiệm công thức rang mộc và cà phê muối thủ công từ nguồn hạt vùng cao Cầu Đất.</p>
        </div>
        <div class="process-card">
          <div class="process-num">2023</div>
          <h3>Khai trương quán</h3>
          <p>Đón những vị khách đầu tiên với quầy pha chế nhỏ ấm cúng, tập trung vào phin truyền thống và bạc xỉu.</p>
        </div>
        <div class="process-card">
          <div class="process-num">2024</div>
          <h3>Mở rộng dòng Signature</h3>
          <p>Ra mắt Cold Brew ủ lạnh 18 giờ, trà trái cây tươi và dòng latte socola Marou được yêu thích nhất.</p>
        </div>
        <div class="process-card">
          <div class="process-num">2026</div>
          <h3>Flagship 3 tầng &amp; Online</h3>
          <p>Hoàn thiện không gian 3 tầng Bar • Work • Chill cùng hệ thống đặt món &amp; đặt bàn trực tuyến tiện lợi.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Nguyên liệu & Cam kết -->
  <section class="section">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow">Nguyên liệu chọn lọc</span>
          <h2 class="section-heading">Những gì tạo nên hương vị 22COFFEE</h2>
        </div>
      </div>

      <div class="ingredient-grid">
        <div class="ingredient-card">
          <div class="category-icon"><i class="fa-solid fa-seedling"></i></div>
          <div>
            <h3>Arabica Cầu Đất (Lâm Đồng)</h3>
            <p>Hái chín thủ công ở độ cao 1.500m, cho hương hoa nhẹ, chua thanh dễ chịu và hậu vị ngọt sâu.</p>
          </div>
        </div>
        <div class="ingredient-card">
          <div class="category-icon"><i class="fa-solid fa-fire"></i></div>
          <div>
            <h3>Robusta Đắk Lắk rang mộc</h3>
            <p>Đậm đà bản sắc cà phê phin Việt, lớp crema dày và tỉnh táo bền bỉ mà không pha trộn phụ gia.</p>
          </div>
        </div>
        <div class="ingredient-card">
          <div class="category-icon"><i class="fa-solid fa-leaf"></i></div>
          <div>
            <h3>Matcha &amp; Trà nguyên lá</h3>
            <p>Kết hợp bột matcha xanh mịn, ô long rang dịu và trái cây tươi theo mùa để giữ vị thanh mát tự nhiên.</p>
          </div>
        </div>
        <div class="ingredient-card">
          <div class="category-icon"><i class="fa-solid fa-cookie-bite"></i></div>
          <div>
            <h3>Socola Marou &amp; Bơ Pháp</h3>
            <p>Nguyên liệu bánh và đồ uống đặc biệt từ cacao Việt Nam 70% cùng bơ lạt chuẩn thơm béo dịu.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. Không gian 3 tầng -->
  <section class="section section--soft">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow">Không gian 3 tầng</span>
          <h2 class="section-heading">Mỗi tầng một nhịp cảm xúc riêng</h2>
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
            <p>Nơi đón hương cà phê mới rang mỗi sáng và trò chuyện cùng barista về từng loại hạt.</p>
          </div>
        </article>
        <article class="floor-card">
          <div class="floor-media">
            <img src="coffeeshopdestop-master/assets/img/ft1.jpg" alt="Tầng 2 Không gian làm việc" loading="lazy" />
            <span class="floor-badge">TẦNG 2 • WORKSPACE</span>
          </div>
          <div class="floor-body">
            <h3>Không gian Làm việc &amp; Họp nhóm</h3>
            <p>Yên tĩnh, ánh sáng dịu mắt, bàn dài 6–25 khách có ổ cắm điện, Wi-Fi tốc độ cao và máy chiếu.</p>
          </div>
        </article>
        <article class="floor-card">
          <div class="floor-media">
            <img src="coffeeshopdestop-master/assets/img/relax.jpg" alt="Tầng 3 Lounge và Acoustic Rooftop" loading="lazy" />
            <span class="floor-badge">TẦNG 3 • LOUNGE</span>
          </div>
          <div class="floor-body">
            <h3>Lounge &amp; Acoustic Rooftop</h3>
            <p>Góc thư giãn thoáng đãng ngắm phố Yên Bái lúc lên đèn cùng giai điệu nhẹ nhàng cuối ngày.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- 6. Đội ngũ -->
  <section class="section">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow">Con người 22COFFEE</span>
          <h2 class="section-heading">Đội ngũ đứng sau mỗi tách cà phê</h2>
        </div>
      </div>

      <div class="team-grid">
        <div class="team-card">
          <div class="team-monogram">VK</div>
          <h3>Vũ Trọng Khánh</h3>
          <span class="team-role">Founder &amp; Quản lý rang xay</span>
          <p>Đặt nền móng cho triết lý rang mộc nguyên chất và không gian kết nối ấm áp tại 22COFFEE.</p>
        </div>
        <div class="team-card">
          <div class="team-monogram">BR</div>
          <h3>Đội ngũ Barista</h3>
          <span class="team-role">Pha chế Specialty &amp; Latte Art</span>
          <p>Kiểm soát chặt chẽ độ xay, nhiệt độ nước và thời gian ủ để mỗi ly cà phê đều ổn định chất lượng.</p>
        </div>
        <div class="team-card">
          <div class="team-monogram">PT</div>
          <h3>Bếp bánh &amp; Vận hành</h3>
          <span class="team-role">Bánh nướng &amp; Giao hàng nhanh</span>
          <p>Chuẩn bị mẻ bánh mới mỗi sáng và đóng gói cẩn thận giúp đồ uống giữ trọn vị khi đến tay khách.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 7. Gallery -->
  <section class="section section--soft">
    <div class="container">
      <div class="section-head">
        <div>
          <span class="eyebrow">Khoảnh khắc</span>
          <h2 class="section-heading">Một vòng quanh 22COFFEE</h2>
        </div>
        <a href="contact.php" class="btn btn-outline">Xem bản đồ chỉ đường <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="gallery-grid">
        <img src="assets/img/gen/roastery_hero.jpg" alt="Không gian chính 22COFFEE" loading="lazy" />
        <img src="coffeeshopdestop-master/assets/img/quancf.jpg" alt="Quầy pha chế 22COFFEE" loading="lazy" />
        <img src="coffeeshopdestop-master/assets/img/ft1.jpg" alt="Học tập và làm việc" loading="lazy" />
        <img src="assets/img/gen/coldbrew_orange.jpg" alt="Cold Brew Cam Vàng" loading="lazy" />
        <img src="assets/img/gen/tra_vai.jpg" alt="Trà Vải Hoa Hồng" loading="lazy" />
        <img src="assets/img/gen/croissant.jpg" alt="Croissant Bơ Pháp" loading="lazy" />
      </div>
    </div>
  </section>

  <!-- 8. CTA Band -->
  <section class="section">
    <div class="container">
      <div class="cta-band">
        <div>
          <h2>Ghé 22COFFEE tại <?= e(STORE_ADDRESS) ?></h2>
          <p>Mở cửa từ 07:00 – 22:30 tất cả các ngày trong tuần. Bạn có thể đặt món trước để nhận ngay tại quầy hoặc hẹn bàn riêng cho cả nhóm.</p>
        </div>
        <div class="cta-actions">
          <a href="<?= e(STORE_MAP_URL) ?>" target="_blank" rel="noopener" class="btn btn-gold btn-lg"><i class="fa-solid fa-diamond-turn-right"></i> Chỉ đường</a>
          <a href="menu.php" class="btn btn-light btn-lg">Xem thực đơn</a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
