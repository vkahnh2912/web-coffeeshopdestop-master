<?php
http_response_code(404);
$pageTitle = 'Không tìm thấy trang — 22COFFEE';
require_once __DIR__ . '/includes/header.php';
?>

<main class="section" style="padding: 80px 0;">
  <div class="container" style="max-width:560px; text-align:center;">
    <div style="font-family:var(--font-heading); font-size:5rem; font-weight:800; color:var(--gold); line-height:1;">404</div>
    <h1 style="font-size:1.75rem; margin:12px 0 10px;">Trang này không tồn tại</h1>
    <p class="text-muted" style="margin-bottom:26px;">
      Đường dẫn bạn truy cập có thể đã thay đổi hoặc bị xóa. Quay lại thực đơn để chọn ngay một tách cà phê nhé!
    </p>
    <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
      <a href="index.php" class="btn btn-primary">Về trang chủ</a>
      <a href="menu.php" class="btn btn-outline">Xem thực đơn</a>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
