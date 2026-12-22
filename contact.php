<?php
require_once __DIR__ . '/includes/bootstrap.php';

$errors = [];
$old = [
    'name' => $_SESSION['DisplayName'] ?? '',
    'email' => '',
    'phone' => '',
    'subject' => 'Liên hệ chung',
    'message' => '',
];

if (is_logged_in()) {
    $u = current_user();
    if ($u) {
        $old['name'] = $u['Fullname'] ?: $u['Username'];
        $old['email'] = $u['Email'] ?? '';
        $old['phone'] = $u['Phone'] ?? '';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Phiên gửi biểu mẫu không hợp lệ, vui lòng thử lại.';
    } else {
        $old['name'] = trim($_POST['name'] ?? '');
        $old['email'] = trim($_POST['email'] ?? '');
        $old['phone'] = trim($_POST['phone'] ?? '');
        $old['subject'] = trim($_POST['subject'] ?? 'Liên hệ chung');
        $old['message'] = trim($_POST['message'] ?? '');

        if ($old['name'] === '') $errors[] = 'Vui lòng nhập họ tên của bạn.';
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Địa chỉ email chưa hợp lệ.';
        if ($old['message'] === '') $errors[] = 'Vui lòng nhập nội dung tin nhắn.';

        if (empty($errors)) {
            db_execute(
                "INSERT INTO contacts (Name, Email, Phone, Subject, Message, Status) VALUES (?, ?, ?, ?, ?, 'Mới')",
                'sssss',
                [$old['name'], $old['email'], $old['phone'], $old['subject'], $old['message']]
            );
            set_flash('success', 'Cảm ơn ' . $old['name'] . '! Tin nhắn của bạn đã được gửi tới 22COFFEE.');
            header('Location: contact.php');
            exit;
        }
    }
}

$pageTitle = 'Liên hệ & Bản đồ — 22COFFEE';
$activePage = 'contact.php';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container page-banner-inner">
    <div>
      <div class="breadcrumb">
        <a href="index.php">Trang chủ</a>
        <span>/</span>
        <span>Liên hệ</span>
      </div>
      <h1>Liên hệ &amp; Đặt bàn</h1>
      <p>Ghé trực tiếp 22COFFEE tại <?= e(STORE_ADDRESS) ?> hoặc gửi lời nhắn để đặt bàn nhóm, góp ý và hợp tác workshop.</p>
    </div>
    <div class="banner-meta">
      <div class="banner-chip"><strong>07:00 – 22:30</strong> Mở cửa mỗi ngày</div>
      <div class="banner-chip"><strong>0395 367 117</strong> Hotline hỗ trợ</div>
    </div>
  </div>
</section>

<main class="section">
  <div class="container">
    <div class="contact-grid">
      <div class="card">
        <span class="eyebrow">Thông tin quán</span>
        <h2 class="section-heading" style="font-size:1.6rem;">Ghé thăm 22COFFEE</h2>
        <p class="text-muted mt-1">Chúng tôi luôn sẵn sàng đón tiếp và lắng nghe phản hồi của bạn mỗi ngày.</p>

        <div class="info-list">
          <div class="info-item">
            <i class="fa-solid fa-location-dot"></i>
            <div>
              <strong>Địa chỉ</strong>
              <a href="<?= e(STORE_MAP_URL) ?>" target="_blank" rel="noopener"><?= e(STORE_ADDRESS) ?></a>
            </div>
          </div>
          <div class="info-item">
            <i class="fa-solid fa-phone"></i>
            <div>
              <strong>Hotline</strong>
              <a href="tel:0395367117">0395 367 117</a>
            </div>
          </div>
          <div class="info-item">
            <i class="fa-solid fa-envelope"></i>
            <div>
              <strong>Email</strong>
              <a href="mailto:vukhanh12345@gmail.com">vukhanh12345@gmail.com</a>
            </div>
          </div>
          <div class="info-item">
            <i class="fa-regular fa-clock"></i>
            <div>
              <strong>Giờ mở cửa</strong>
              <span>07:00 – 22:30 (Tất cả các ngày trong tuần)</span>
            </div>
          </div>
        </div>

        <div class="mt-3" style="border-radius:14px; overflow:hidden; border:1px solid var(--border); flex:1; min-height:170px;">
          <img src="assets/img/gen/roastery_hero.jpg" alt="Không gian 22COFFEE" style="width:100%; height:100%; object-fit:cover;" />
        </div>
      </div>

      <div class="card">
        <h2 class="card-title" style="font-size:1.45rem;">Gửi lời nhắn cho chúng tôi</h2>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
              <?php foreach ($errors as $err): ?>
                <div><?= e($err) ?></div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <form method="POST" style="display:flex; flex-direction:column; flex:1;">
          <?= csrf_field() ?>
          <div class="form-grid">
            <div class="form-group">
              <label class="form-label" for="c_name">Họ và tên *</label>
              <input id="c_name" type="text" name="name" class="form-control" value="<?= e($old['name']) ?>" autocomplete="name" required />
            </div>
            <div class="form-group">
              <label class="form-label" for="c_phone">Số điện thoại</label>
              <input id="c_phone" type="tel" name="phone" class="form-control" value="<?= e($old['phone']) ?>" placeholder="09xx xxx xxx" autocomplete="tel" />
            </div>
            <div class="form-group">
              <label class="form-label" for="c_email">Email *</label>
              <input id="c_email" type="email" name="email" class="form-control" value="<?= e($old['email']) ?>" autocomplete="email" required />
            </div>
            <div class="form-group">
              <label class="form-label" for="c_subject">Chủ đề</label>
              <select id="c_subject" name="subject" class="form-control">
                <?php foreach (['Liên hệ chung', 'Đặt bàn nhóm', 'Góp ý đồ uống & dịch vụ', 'Hợp tác workshop / sự kiện'] as $subj): ?>
                  <option value="<?= e($subj) ?>" <?= $old['subject'] === $subj ? 'selected' : '' ?>><?= e($subj) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group full">
              <label class="form-label" for="c_message">Nội dung *</label>
              <textarea id="c_message" name="message" class="form-control" style="min-height:175px;" required placeholder="Nhập chi tiết lời nhắn hoặc thời gian/số lượng người muốn đặt bàn..."><?= e($old['message']) ?></textarea>
            </div>
          </div>
          <div style="margin-top:auto; padding-top:22px; display:flex; gap:12px; flex-wrap:wrap; align-items:center;">
            <button type="submit" class="btn btn-primary btn-lg"><i class="fa-regular fa-paper-plane"></i> Gửi liên hệ</button>
            <a href="combo.php#group" class="btn btn-outline btn-lg">Đặt bàn nhóm giảm 15%</a>
          </div>
        </form>
      </div>
    </div>

    <!-- Google Map Embed (h8) -->
    <div class="map-card">
      <div class="map-card-head">
        <div>
          <strong style="font-family:var(--font-heading); font-size:1.15rem;"><i class="fa-solid fa-map-location-dot" style="color:var(--copper);"></i> Bản đồ đường đến 22COFFEE</strong>
          <div class="text-muted" style="font-size:13.5px;"><?= e(STORE_ADDRESS) ?></div>
        </div>
        <a href="<?= e(STORE_MAP_URL) ?>" target="_blank" rel="noopener" class="btn btn-copper btn-sm">
          <i class="fa-solid fa-diamond-turn-right"></i> Chỉ đường trên Google Maps
        </a>
      </div>
      <iframe
        class="map-frame"
        title="Bản đồ vị trí 22COFFEE tại 40 Lê Trực, Yên Bái"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        src="<?= e(STORE_MAP_EMBED) ?>">
      </iframe>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
