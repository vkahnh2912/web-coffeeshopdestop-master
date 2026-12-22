<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Phiên thao tác không hợp lệ.';
    } else {
        $oldPass = $_POST['current_password'] ?? '';
        $newPass1 = $_POST['new_password'] ?? '';
        $newPass2 = $_POST['confirm_password'] ?? '';

        if ($newPass1 === '' || strlen($newPass1) < 3) {
            $errors[] = 'Mật khẩu mới cần ít nhất 3 ký tự.';
        } elseif ($newPass1 !== $newPass2) {
            $errors[] = 'Mật khẩu mới nhập lại không khớp.';
        } else {
            $user = db_query_one("SELECT Password FROM users WHERE Username = ?", 's', [$_SESSION['Username']]);
            $needsUpgrade = false;
            if (!$user || !verify_user_password($oldPass, $user['Password'], $needsUpgrade)) {
                $errors[] = 'Mật khẩu hiện tại không chính xác.';
            } else {
                $hash = password_hash($newPass1, PASSWORD_DEFAULT);
                db_execute("UPDATE users SET Password = ? WHERE Username = ?", 'ss', [$hash, $_SESSION['Username']]);
                set_flash('success', 'Đổi mật khẩu thành công! Vui lòng giữ bảo mật tài khoản.');
                header('Location: profile.php');
                exit;
            }
        }
    }
}

$pageTitle = 'Đổi mật khẩu — 22COFFEE';
$activePage = 'profile.php';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Trang chủ</a>
      <span>/</span>
      <a href="profile.php">Tài khoản</a>
      <span>/</span>
      <span>Đổi mật khẩu</span>
    </div>
    <h1>Đổi mật khẩu</h1>
    <p>Bảo vệ tài khoản 22COFFEE của bạn bằng mật khẩu an toàn hơn.</p>
  </div>
</section>

<main class="section">
  <div class="container" style="max-width:560px;">
    <div class="card">
      <h2 class="card-title">Cập nhật mật khẩu mới</h2>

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

      <form method="POST">
        <?= csrf_field() ?>
        <div class="form-group">
          <label class="form-label" for="cp_old">Mật khẩu hiện tại</label>
          <input id="cp_old" type="password" name="current_password" class="form-control" autocomplete="current-password" required />
        </div>
        <div class="form-group">
          <label class="form-label" for="cp_new1">Mật khẩu mới</label>
          <input id="cp_new1" type="password" name="new_password" class="form-control" autocomplete="new-password" required />
        </div>
        <div class="form-group">
          <label class="form-label" for="cp_new2">Nhập lại mật khẩu mới</label>
          <input id="cp_new2" type="password" name="confirm_password" class="form-control" autocomplete="new-password" required />
        </div>
        <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:20px;">
          <button type="submit" class="btn btn-primary btn-lg"><i class="fa-solid fa-check"></i> Xác nhận đổi</button>
          <a href="profile.php" class="btn btn-outline btn-lg">Quay lại</a>
        </div>
      </form>
    </div>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
