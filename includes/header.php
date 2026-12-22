<?php
require_once __DIR__ . '/bootstrap.php';
$pageTitle = $pageTitle ?? '22COFFEE — Cà phê rang mộc & Không gian cảm hứng';
$pageDesc = $pageDesc ?? '22COFFEE tại 40 Lê Trực, Yên Bái: cà phê nguyên chất rang mộc, cold brew, trà trái cây, bánh bơ Pháp.';
$activePage = $activePage ?? current_page();
$flash = get_flash();
$cartCount = cart_count();
$loggedIn = is_logged_in();
$extraCss = $extraCss ?? [];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= e($pageDesc) ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="22COFFEE" />
  <meta property="og:title" content="<?= e($pageTitle) ?>" />
  <meta property="og:description" content="<?= e($pageDesc) ?>" />
  <meta property="og:image" content="assets/img/gen/roastery_hero.jpg" />
  <meta name="theme-color" content="#2E2100" />
  <title><?= e($pageTitle) ?></title>
  <link rel="icon" href="coffeeshopdestop-master/assets/img/favicon.png" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Sen:wght@600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="assets/css/theme.css?v=5.3" />
  <?php foreach ($extraCss as $css): ?>
    <link rel="stylesheet" href="<?= e($css) ?>" />
  <?php endforeach; ?>
</head>
<body>
  <div class="announce-bar" aria-label="Thông báo cửa hàng">
    <div class="container announce-static">
      <span><i class="fa-solid fa-truck-fast"></i> Miễn phí giao hàng đơn từ <strong>100.000đ</strong></span>
      <span class="announce-sep">•</span>
      <span><i class="fa-regular fa-clock"></i> 07:00 – 22:30 mỗi ngày tại <?= e(STORE_ADDRESS) ?></span>
      <span class="announce-sep">•</span>
      <span><i class="fa-solid fa-percent"></i> Giảm <strong>15%</strong> đặt bàn nhóm từ 6 khách</span>
    </div>
  </div>

  <header class="site-header" id="siteHeader">
    <div class="container header-inner">
      <a href="index.php" class="brand-logo" aria-label="22COFFEE Trang chủ">
        <?= brand_logo_svg(false) ?>
        <span class="brand-text">22<strong>COFFEE</strong></span>
      </a>

      <nav class="site-nav" id="siteNav" aria-label="Điều hướng chính">
        <a href="index.php" class="nav-link <?= $activePage === 'index.php' ? 'is-active' : '' ?>">Trang chủ</a>
        <a href="menu.php" class="nav-link <?= in_array($activePage, ['menu.php', 'product.php'], true) ? 'is-active' : '' ?>">Thực đơn</a>
        <a href="combo.php" class="nav-link <?= $activePage === 'combo.php' ? 'is-active' : '' ?>">Combo &amp; Nhóm</a>
        <a href="about.php" class="nav-link <?= $activePage === 'about.php' ? 'is-active' : '' ?>">Về chúng tôi</a>
        <a href="contact.php" class="nav-link <?= $activePage === 'contact.php' ? 'is-active' : '' ?>">Liên hệ</a>
        <?php if ($loggedIn): ?>
          <a href="orders.php" class="nav-link <?= $activePage === 'orders.php' ? 'is-active' : '' ?>">Đơn hàng</a>
        <?php endif; ?>
        <?php if (is_admin()): ?>
          <a href="admin.php" class="nav-link nav-link--admin"><i class="fa-solid fa-shield-halved"></i> Quản trị</a>
        <?php endif; ?>
      </nav>

      <div class="header-actions">
        <a href="cart.php" class="icon-btn cart-trigger" aria-label="Giỏ hàng">
          <i class="fa-solid fa-bag-shopping"></i>
          <?php if ($cartCount > 0): ?>
            <span class="cart-badge"><?= $cartCount ?></span>
          <?php endif; ?>
        </a>

        <?php if ($loggedIn): ?>
          <div class="user-dropdown" id="userDropdown">
            <button type="button" class="user-trigger" id="userTrigger" aria-expanded="false">
              <img src="<?= e(asset_url($_SESSION['Avatar'] ?? null, DEFAULT_AVATAR)) ?>" alt="Avatar" class="user-avatar-sm" />
              <span class="user-name-label"><?= e($_SESSION['DisplayName'] ?? $_SESSION['Username']) ?></span>
              <i class="fa-solid fa-chevron-down caret"></i>
            </button>
            <div class="dropdown-panel" id="userMenu">
              <div class="dropdown-head">
                <strong><?= e($_SESSION['DisplayName'] ?? $_SESSION['Username']) ?></strong>
                <small>@<?= e($_SESSION['Username']) ?></small>
              </div>
              <a href="profile.php"><i class="fa-regular fa-user"></i> Thông tin cá nhân</a>
              <a href="orders.php"><i class="fa-solid fa-receipt"></i> Đơn hàng của tôi</a>
              <a href="change-password.php"><i class="fa-solid fa-key"></i> Đổi mật khẩu</a>
              <?php if (is_admin()): ?>
                <div class="dropdown-divider"></div>
                <a href="admin.php" class="text-gold"><i class="fa-solid fa-gauge-high"></i> Trang quản trị</a>
              <?php endif; ?>
              <div class="dropdown-divider"></div>
              <a href="logout.php" class="text-danger"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
            </div>
          </div>
        <?php else: ?>
          <a href="sign.php" class="btn btn-primary btn-sm">Tài khoản</a>
        <?php endif; ?>

        <button type="button" class="icon-btn mobile-toggle" id="mobileToggle" aria-label="Mở menu">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

  <?php if ($flash): ?>
    <div class="toast-stack" id="toastStack">
      <div class="toast toast--<?= e($flash['type']) ?>" role="status">
        <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : ($flash['type'] === 'error' ? 'fa-circle-exclamation' : 'fa-circle-info') ?>"></i>
        <span><?= e($flash['message']) ?></span>
        <button type="button" class="toast-close" onclick="this.parentElement.remove()" aria-label="Đóng">&times;</button>
      </div>
    </div>
  <?php endif; ?>
