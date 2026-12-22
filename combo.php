<?php
require_once __DIR__ . '/includes/bootstrap.php';

$bookingErrors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_group_booking'])) {
    if (!verify_csrf()) {
        $bookingErrors[] = 'Phiên gửi biểu mẫu không hợp lệ.';
    } else {
        $pkg = trim($_POST['package_name'] ?? 'Gói Họp Nhóm & Workshop (Giảm 15%)');
        $name = trim($_POST['customer_name'] ?? '');
        $phone = preg_replace('/\D/', '', $_POST['phone'] ?? '');
        $guests = max(2, min(60, (int)($_POST['guest_count'] ?? 8)));
        $date = trim($_POST['booking_date'] ?? '');
        $note = trim($_POST['note'] ?? '');

        if ($name === '') $bookingErrors[] = 'Vui lòng nhập tên người đại diện.';
        if (!preg_match('/^0[35789][0-9]{8}$/', $phone)) $bookingErrors[] = 'Số điện thoại chưa hợp lệ (cần đúng 10 số Việt Nam).';
        if ($date === '') $bookingErrors[] = 'Vui lòng chọn ngày giờ dự kiến.';

        if (empty($bookingErrors)) {
            db_execute(
                "INSERT INTO combo_bookings (PackageName, CustomerName, Phone, GuestCount, BookingDate, Note, Status)
                 VALUES (?, ?, ?, ?, ?, ?, 'Chờ xác nhận')",
                'sssiss',
                [$pkg, $name, $phone, $guests, $date, $note]
            );
            // Also log into contacts inbox so staff sees it immediately in Admin -> Liên hệ
            $subj = 'Đặt nhóm (' . $guests . ' khách)';
            $msg = $pkg . ' • Thời gian: ' . $date . ($note !== '' ? ' • Ghi chú: ' . $note : '');
            db_execute(
                "INSERT INTO contacts (Name, Email, Phone, Subject, Message, Status)
                 VALUES (?, 'datnhom@22coffee.local', ?, ?, ?, 'Mới')",
                'ssss',
                [$name, $phone, $subj, $msg]
            );
            set_flash('success', 'Đã nhận yêu cầu đặt bàn nhóm cho ' . $guests . ' khách! 22COFFEE sẽ gọi xác nhận qua ' . $phone . '.');
            header('Location: combo.php#group');
            exit;
        }
    }
}

$pageTitle = 'Combo & Đặt bàn nhóm — 22COFFEE';
$activePage = 'combo.php';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container page-banner-inner">
    <div>
      <div class="breadcrumb">
        <a href="index.php">Trang chủ</a>
        <span>/</span>
        <span>Combo &amp; Nhóm</span>
      </div>
      <h1>Combo tiết kiệm &amp; Đặt theo hội nhóm</h1>
      <p>Xem chi tiết từng món trong combo, tự chọn vị yêu thích hoặc đặt trước khu vực họp nhóm giảm ngay 15%.</p>
    </div>
    <div class="banner-meta">
      <div class="banner-chip"><strong>Tiết kiệm 15%</strong> Đặt từ 6 khách</div>
      <div class="banner-chip"><strong>Tầng 2 riêng tư</strong> 6 – 25 chỗ ngồi</div>
    </div>
  </div>
</section>

<main class="section">
  <div class="container">
    <div class="combo-order-grid">
      <!-- Combo 1: Morning -->
      <article class="card" id="morning" style="display:flex; flex-direction:column;">
        <img src="assets/img/gen/croissant.jpg" alt="Combo Sáng Tỉnh Táo" style="width:100%; height:220px; object-fit:cover; border-radius:14px; margin-bottom:18px;" />
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px;">
          <div>
            <span class="badge badge-gold">07:00 – 11:00 mỗi sáng</span>
            <h2 class="card-title mt-1" style="margin-bottom:4px; font-size:1.45rem;">Combo Sáng Tỉnh Táo</h2>
          </div>
          <div style="text-align:right;">
            <strong style="font-family:var(--font-heading); font-size:1.5rem; color:var(--copper);">59.000đ</strong>
            <div style="font-size:12.5px; color:var(--muted-light); text-decoration:line-through;">67.000đ</div>
          </div>
        </div>
        <p class="text-muted mt-1" style="font-size:14px;">Bao gồm đầy đủ bữa sáng gọn nhẹ &amp; tỉnh táo:</p>
        <ul class="combo-list mt-2">
          <li><i class="fa-solid fa-check"></i> 1 Croissant Bơ Pháp nướng nóng giòn</li>
          <li><i class="fa-solid fa-check"></i> 1 ly Cà phê Size M tự chọn bên dưới</li>
          <li><i class="fa-solid fa-check"></i> Tặng kèm túi giấy &amp; khăn ướt mang đi</li>
        </ul>

        <form method="POST" action="add_to_cart.php" class="mt-3">
          <?= csrf_field() ?>
          <input type="hidden" name="combo_code" value="morning" />
          <div class="form-group">
            <label class="form-label" for="m_drink">Chọn thức uống đi kèm</label>
            <select id="m_drink" name="combo_drink" class="form-control">
              <option value="Cà phê sữa">Cà phê sữa</option>
              <option value="Cà phê đen">Cà phê đen</option>
              <option value="Americano">Americano</option>
              <option value="Bạc xỉu">Bạc xỉu</option>
            </select>
          </div>
          <div style="display:flex; gap:10px; align-items:center;">
            <div class="qty-stepper">
              <button type="button" data-qty-step="-1">−</button>
              <input type="number" name="quantity" value="1" min="1" max="20" />
              <button type="button" data-qty-step="1">+</button>
            </div>
            <button type="submit" name="redirect" value="cart.php" class="btn btn-copper btn-block">
              <i class="fa-solid fa-cart-plus"></i> Thêm Combo vào giỏ
            </button>
          </div>
        </form>
      </article>

      <!-- Combo 2: Signature Duo -->
      <article class="card" id="signature" style="display:flex; flex-direction:column; border-color:var(--gold);">
        <img src="assets/img/gen/coldbrew_orange.jpg" alt="Bộ Đôi Signature 22" style="width:100%; height:220px; object-fit:cover; border-radius:14px; margin-bottom:18px;" />
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px;">
          <div>
            <span class="badge" style="background:var(--ink); color:#f3d77f;">Phổ biến nhất</span>
            <h2 class="card-title mt-1" style="margin-bottom:4px; font-size:1.45rem;">Bộ Đôi Signature 22</h2>
          </div>
          <div style="text-align:right;">
            <strong style="font-family:var(--font-heading); font-size:1.5rem; color:var(--copper);">85.000đ</strong>
            <div style="font-size:12.5px; color:var(--muted-light); text-decoration:line-through;">98.000đ</div>
          </div>
        </div>
        <p class="text-muted mt-1" style="font-size:14px;">Hoàn hảo cho 2 người hẹn hò hoặc đồng nghiệp cùng thưởng thức:</p>
        <ul class="combo-list mt-2">
          <li><i class="fa-solid fa-check"></i> 2 ly Signature Size M tùy chọn vị</li>
          <li><i class="fa-solid fa-check"></i> Tùy chọn tách đá riêng giữ trọn hương vị</li>
          <li><i class="fa-solid fa-check"></i> Ưu tiên pha chế trong giờ cao điểm</li>
        </ul>

        <form method="POST" action="add_to_cart.php" class="mt-3">
          <?= csrf_field() ?>
          <input type="hidden" name="combo_code" value="signature_duo" />
          <div class="form-grid" style="margin-bottom:14px;">
            <div class="form-group">
              <label class="form-label" for="s_d1">Ly thứ nhất</label>
              <select id="s_d1" name="combo_drink_1" class="form-control">
                <option value="Cà phê muối">Cà phê muối</option>
                <option value="Cà Phê Cốt Dừa Đá Xay">Cà Phê Cốt Dừa</option>
                <option value="Matcha Kem Cheese Mặn">Matcha Kem Cheese</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label" for="s_d2">Ly thứ hai</label>
              <select id="s_d2" name="combo_drink_2" class="form-control">
                <option value="Cold Brew Cam Vàng">Cold Brew Cam Vàng</option>
                <option value="Trà Vải Hoa Hồng">Trà Vải Hoa Hồng</option>
                <option value="Latte socola Marou">Latte socola Marou</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="s_ice">Ghi chú đá</label>
            <select id="s_ice" name="combo_ice" class="form-control">
              <option value="Đá riêng">Để đá riêng mang về</option>
              <option value="Đá vừa">Pha chung đá vừa</option>
              <option value="Ít đá">Pha chung ít đá</option>
            </select>
          </div>
          <div style="display:flex; gap:10px; align-items:center;">
            <div class="qty-stepper">
              <button type="button" data-qty-step="-1">−</button>
              <input type="number" name="quantity" value="1" min="1" max="20" />
              <button type="button" data-qty-step="1">+</button>
            </div>
            <button type="submit" name="redirect" value="cart.php" class="btn btn-primary btn-block">
              <i class="fa-solid fa-cart-plus"></i> Thêm Bộ Đôi vào giỏ
            </button>
          </div>
        </form>
      </article>
    </div>

    <!-- Group / Hội nhóm Booking Form -->
    <div class="card mt-4" id="group">
      <div class="contact-grid">
        <div>
          <span class="eyebrow"><i class="fa-solid fa-users"></i> Đặt theo hội nhóm</span>
          <h2 class="section-heading" style="font-size:1.75rem;">Gói Họp Nhóm &amp; Workshop — Giảm 15%</h2>
          <p class="text-muted mt-1">Khi đặt trước cho nhóm từ <strong>6 đến 25 khách</strong>, 22COFFEE sắp xếp sẵn khu vực yên tĩnh tầng 2 kèm đầy đủ tiện ích:</p>
          <ul class="check-list">
            <li><i class="fa-solid fa-check"></i> Giảm trực tiếp <strong>15%</strong> tổng hóa đơn đồ uống &amp; bánh ngọt</li>
            <li><i class="fa-solid fa-check"></i> Bàn dài ghép linh hoạt, ổ cắm điện &amp; Wi-Fi riêng tốc độ cao</li>
            <li><i class="fa-solid fa-check"></i> Hỗ trợ máy chiếu, loa nhỏ cho họp nhóm / workshop / sinh nhật</li>
            <li><i class="fa-solid fa-check"></i> Miễn phí nước lọc mát &amp; trang trí bàn cơ bản</li>
          </ul>
          <div class="mt-3" style="padding:14px 16px; background:var(--bg-soft); border-radius:12px; font-size:13.5px;">
            <strong>Quy trình sau khi gửi đặt lịch:</strong>
            <div class="text-muted mt-1">1. Nhân viên 22COFFEE gọi xác nhận chỗ &amp; thực đơn trong 15 phút.<br>2. Giữ bàn riêng trước giờ hẹn 20 phút tại <?= e(STORE_ADDRESS) ?>.</div>
          </div>
        </div>

        <div>
          <h3 class="card-title">Gửi yêu cầu giữ bàn nhóm</h3>
          <?php if (!empty($bookingErrors)): ?>
            <div class="alert alert-error">
              <i class="fa-solid fa-circle-exclamation"></i>
              <div><?php foreach ($bookingErrors as $er) echo '<div>' . e($er) . '</div>'; ?></div>
            </div>
          <?php endif; ?>

          <form method="POST">
            <?= csrf_field() ?>
            <div class="form-grid">
              <div class="form-group">
                <label class="form-label" for="g_name">Họ tên người đặt *</label>
                <input id="g_name" type="text" name="customer_name" class="form-control" value="<?= e($_SESSION['DisplayName'] ?? '') ?>" autocomplete="name" required />
              </div>
              <div class="form-group">
                <label class="form-label" for="g_phone">Số điện thoại (10 số) *</label>
                <input id="g_phone" type="tel" name="phone" class="form-control" pattern="0[35789][0-9]{8}" maxlength="10" autocomplete="tel" placeholder="0395367117" required />
              </div>
              <div class="form-group">
                <label class="form-label" for="g_guests">Số lượng khách *</label>
                <input id="g_guests" type="number" name="guest_count" class="form-control" value="8" min="2" max="60" required />
              </div>
              <div class="form-group">
                <label class="form-label" for="g_date">Thời gian dự kiến *</label>
                <input id="g_date" type="datetime-local" name="booking_date" class="form-control" required />
              </div>
              <div class="form-group full">
                <label class="form-label" for="g_pkg">Gói lựa chọn</label>
                <select id="g_pkg" name="package_name" class="form-control">
                  <option value="Gói Họp Nhóm (6–12 khách, giảm 15%)">Gói Họp Nhóm (6–12 khách, giảm 15%)</option>
                  <option value="Gói Workshop / Sự kiện (12–25 khách, giảm 15%)">Gói Workshop / Sự kiện (12–25 khách, giảm 15%)</option>
                  <option value="Gói Sinh Nhật / Kỷ Niệm Tầng 3">Gói Sinh Nhật / Kỷ Niệm Tầng 3</option>
                </select>
              </div>
              <div class="form-group full">
                <label class="form-label" for="g_note">Món muốn đặt trước / yêu cầu khác</label>
                <textarea id="g_note" name="note" class="form-control" placeholder="VD: Cần 4 ly Cà phê muối, 4 Trà vải, 1 máy chiếu..."></textarea>
              </div>
            </div>
            <button type="submit" name="submit_group_booking" class="btn btn-primary btn-lg btn-block mt-3">
              <i class="fa-regular fa-calendar-check"></i> Xác nhận đặt bàn nhóm
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
