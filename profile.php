<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$username = $_SESSION['Username'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Phiên thao tác không hợp lệ.';
    } else {
        $fullname = trim($_POST['fullname'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Địa chỉ email chưa hợp lệ.';
        }

        $avatarPath = null;
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = handle_image_upload($_FILES['avatar'], 'uploads/');
            if (!$upload['ok']) {
                $errors[] = $upload['error'];
            } else {
                $avatarPath = $upload['path'];
            }
        }

        if (empty($errors)) {
            if ($avatarPath !== null) {
                db_execute(
                    "UPDATE users SET Fullname = ?, Phone = ?, Email = ?, Avatar = ? WHERE Username = ?",
                    'sssss',
                    [$fullname, $phone, $email, $avatarPath, $username]
                );
                $_SESSION['Avatar'] = $avatarPath;
            } else {
                db_execute(
                    "UPDATE users SET Fullname = ?, Phone = ?, Email = ? WHERE Username = ?",
                    'ssss',
                    [$fullname, $phone, $email, $username]
                );
            }
            $_SESSION['DisplayName'] = $fullname !== '' ? $fullname : $username;
            set_flash('success', 'Đã cập nhật thông tin cá nhân.');
            header('Location: profile.php');
            exit;
        }
    }
}

$user = db_query_one(
    "SELECT u.*, t.TypeName
     FROM users u
     LEFT JOIN account_types t ON u.AccountTypeID = t.AccountTypeID
     WHERE u.Username = ?",
    's',
    [$username]
);

$orderStats = db_query_one(
    "SELECT COUNT(*) AS cnt, COALESCE(SUM(TotalAmount), 0) AS spent
     FROM orders WHERE Username = ? AND Status != 'Đã hủy'",
    's',
    [$username]
);

$pageTitle = 'Thông tin cá nhân — 22COFFEE';
$activePage = 'profile.php';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Trang chủ</a>
      <span>/</span>
      <span>Thông tin cá nhân</span>
    </div>
    <h1>Tài khoản của tôi</h1>
    <p>Quản lý hồ sơ thành viên, ảnh đại diện và xem nhanh hoạt động đặt hàng.</p>
  </div>
</section>

<main class="section">
  <div class="container profile-grid">
    <aside class="card" style="text-align:center;">
      <img src="<?= e(asset_url($user['Avatar'] ?? null, DEFAULT_AVATAR)) ?>" alt="Avatar" class="profile-avatar-lg" />
      <h2 style="font-size:1.35rem;"><?= e(($user['Fullname'] ?? '') ?: $user['Username']) ?></h2>
      <p class="text-muted" style="font-size:13.5px;">@<?= e($user['Username']) ?></p>
      <div class="mt-1">
        <span class="badge badge-gold"><?= e($user['TypeName'] ?? 'Khách hàng') ?></span>
      </div>

      <div class="profile-stats">
        <div class="profile-stat">
          <strong><?= (int)($orderStats['cnt'] ?? 0) ?></strong>
          <span>Đơn hàng</span>
        </div>
        <div class="profile-stat">
          <strong><?= money_vnd($orderStats['spent'] ?? 0) ?></strong>
          <span>Đã chi tiêu</span>
        </div>
      </div>

      <div style="display:grid; gap:10px; margin-top:20px;">
        <a href="orders.php" class="btn btn-outline btn-block"><i class="fa-solid fa-receipt"></i> Đơn hàng của tôi</a>
        <a href="change-password.php" class="btn btn-outline btn-block"><i class="fa-solid fa-key"></i> Đổi mật khẩu</a>
        <?php if (is_admin()): ?>
          <a href="admin.php" class="btn btn-primary btn-block"><i class="fa-solid fa-gauge-high"></i> Trang quản trị</a>
        <?php endif; ?>
      </div>
    </aside>

    <div class="card">
      <h2 class="card-title">Chỉnh sửa hồ sơ</h2>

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

      <form method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">Tên đăng nhập</label>
            <input type="text" class="form-control" value="<?= e($user['Username']) ?>" disabled />
          </div>
          <div class="form-group">
            <label class="form-label">Loại tài khoản</label>
            <input type="text" class="form-control" value="<?= e($user['TypeName'] ?? 'Khách hàng') ?>" disabled />
          </div>
          <div class="form-group">
            <label class="form-label" for="p_fullname">Họ và tên</label>
            <input id="p_fullname" type="text" name="fullname" class="form-control" value="<?= e($user['Fullname'] ?? '') ?>" />
          </div>
          <div class="form-group">
            <label class="form-label" for="p_phone">Số điện thoại</label>
            <input id="p_phone" type="tel" name="phone" class="form-control" value="<?= e($user['Phone'] ?? '') ?>" />
          </div>
          <div class="form-group">
            <label class="form-label" for="p_email">Email</label>
            <input id="p_email" type="email" name="email" class="form-control" value="<?= e($user['Email'] ?? '') ?>" />
          </div>
          <div class="form-group">
            <label class="form-label">Ngày tham gia</label>
            <input type="text" class="form-control" value="<?= !empty($user['CreatedAt']) ? date('d/m/Y', strtotime($user['CreatedAt'])) : '' ?>" disabled />
          </div>
          <div class="form-group full">
            <label class="form-label" for="p_avatar">Đổi ảnh đại diện</label>
            <input id="p_avatar" type="file" name="avatar" class="form-control" accept="image/*" />
            <span class="form-hint">Hỗ trợ JPG, PNG, WebP (tối đa 5MB).</span>
          </div>
        </div>
        <div class="mt-3" style="display:flex; gap:12px; flex-wrap:wrap;">
          <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-floppy-disk"></i> Lưu thay đổi</button>
          <a href="index.php" class="btn btn-outline btn-lg">Trang chủ</a>
        </div>
      </form>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
