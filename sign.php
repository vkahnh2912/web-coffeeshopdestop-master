<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    header('Location: ' . (is_admin() ? 'admin.php' : 'index.php'));
    exit;
}

$activeTab = ($_GET['mode'] ?? '') === 'signup' ? 'signup' : 'signin';
$signInError = '';
$signUpError = '';
$signUpSuccess = '';
$flash = get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $msg = 'Phiên làm việc không hợp lệ, vui lòng tải lại trang.';
        if (isset($_POST['SignUp'])) {
            $signUpError = $msg;
            $activeTab = 'signup';
        } else {
            $signInError = $msg;
        }
    } elseif (isset($_POST['SignIn'])) {
        $activeTab = 'signin';
        $identity = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($identity === '' || $password === '') {
            $signInError = 'Vui lòng nhập đầy đủ tài khoản và mật khẩu.';
        } else {
            $user = db_query_one(
                "SELECT * FROM users
                 WHERE (Username = ? OR Email = ? OR Phone = ?) AND Status = 1
                 LIMIT 1",
                'sss',
                [$identity, $identity, $identity]
            );

            $needsUpgrade = false;
            if ($user && verify_user_password($password, $user['Password'], $needsUpgrade)) {
                if ($needsUpgrade) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    db_execute("UPDATE users SET Password = ? WHERE Username = ?", 'ss', [$newHash, $user['Username']]);
                }
                session_regenerate_id(true);
                $_SESSION['Username'] = $user['Username'];
                $_SESSION['DisplayName'] = ($user['Fullname'] ?? '') !== '' ? $user['Fullname'] : $user['Username'];
                $_SESSION['Avatar'] = !empty($user['Avatar']) ? $user['Avatar'] : DEFAULT_AVATAR;
                $_SESSION['Role'] = (int)$user['AccountTypeID'];
                $_SESSION['is_admin'] = in_array((int)$user['AccountTypeID'], [1, 2], true) ? 1 : 0;

                set_flash('success', 'Chào mừng trở lại, ' . $_SESSION['DisplayName'] . '!');
                header('Location: ' . ((int)$user['AccountTypeID'] === 1 ? 'admin.php' : 'index.php'));
                exit;
            }
            $signInError = 'Tài khoản hoặc mật khẩu chưa chính xác!';
        }
    } elseif (isset($_POST['SignUp'])) {
        $activeTab = 'signup';
        $username = trim($_POST['username'] ?? '');
        $fullname = trim($_POST['fullname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password1 = $_POST['password1'] ?? '';
        $password2 = $_POST['password2'] ?? '';

        if (!preg_match('/^[a-zA-Z0-9_]{3,32}$/', $username)) {
            $signUpError = 'Tên đăng nhập gồm 3–32 ký tự chữ, số hoặc dấu gạch dưới.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $signUpError = 'Email chưa đúng định dạng.';
        } elseif (strlen($password1) < 3) {
            $signUpError = 'Mật khẩu cần ít nhất 3 ký tự.';
        } elseif ($password1 !== $password2) {
            $signUpError = 'Mật khẩu nhập lại không khớp!';
        } else {
            $exists = db_query_one(
                "SELECT Username FROM users WHERE Username = ? OR Email = ? LIMIT 1",
                'ss',
                [$username, $email]
            );
            if ($exists) {
                $signUpError = 'Tên đăng nhập hoặc email này đã được sử dụng.';
            } else {
                $hash = password_hash($password1, PASSWORD_DEFAULT);
                $avatar = DEFAULT_AVATAR;
                db_execute(
                    "INSERT INTO users (Username, Password, Fullname, Phone, Email, Avatar, Money, Status, AccountTypeID)
                     VALUES (?, ?, ?, ?, ?, ?, 0, 1, 3)",
                    'ssssss',
                    [$username, $hash, $fullname, $phone, $email, $avatar]
                );
                $signUpSuccess = 'Đăng ký thành công! Bạn có thể đăng nhập ngay bây giờ.';
                $activeTab = 'signin';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Đăng nhập &amp; Đăng ký — 22COFFEE</title>
  <link rel="icon" href="coffeeshopdestop-master/assets/img/favicon.png" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Sen:wght@700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="assets/css/auth.css?v=5.0" />
</head>
<body>
  <header class="auth-topbar">
    <a href="index.php" class="auth-brand">
      <?= brand_logo_svg(false) ?>
      <span>22<strong>COFFEE</strong></span>
    </a>
    <a href="index.php" class="auth-back-link"><i class="fa-solid fa-arrow-left"></i> Về trang chủ</a>
  </header>

  <main class="auth-stage">
    <div class="auth-frame">
      <!-- Left: Crisp bright photo, zero muddy overlay -->
      <div class="auth-photo">
        <img src="assets/img/gen/roastery_hero.jpg" alt="Không gian 22COFFEE tại 40 Lê Trực, Yên Bái" />
        <div class="auth-photo-caption">
          <div>
            <strong>40 Lê Trực, Yên Bái</strong>
            <span>Rang mộc • Bánh nướng mỗi sáng</span>
          </div>
          <span class="auth-photo-hour">07:00 – 22:30</span>
        </div>
      </div>

      <!-- Right: Clean form -->
      <div class="auth-form-col">
        <div class="auth-tabs" role="tablist">
          <button type="button" class="auth-tab <?= $activeTab === 'signin' ? 'is-active' : '' ?>" data-tab="signin" role="tab">Đăng nhập</button>
          <button type="button" class="auth-tab <?= $activeTab === 'signup' ? 'is-active' : '' ?>" data-tab="signup" role="tab">Đăng ký</button>
        </div>

        <?php if ($flash): ?>
          <div class="auth-alert auth-alert--<?= e($flash['type'] === 'error' ? 'error' : ($flash['type'] === 'success' ? 'success' : 'warning')) ?>">
            <i class="fa-solid fa-circle-info"></i>
            <span><?= e($flash['message']) ?></span>
          </div>
        <?php endif; ?>

        <?php if ($signUpSuccess !== ''): ?>
          <div class="auth-alert auth-alert--success">
            <i class="fa-solid fa-circle-check"></i>
            <span><?= e($signUpSuccess) ?></span>
          </div>
        <?php endif; ?>

        <!-- Sign In Form -->
        <form method="POST" class="auth-form <?= $activeTab === 'signin' ? 'is-active' : '' ?>" id="form-signin" autocomplete="on">
          <?= csrf_field() ?>
          <h1 class="auth-heading">Chào mừng trở lại</h1>
          <p class="auth-sub">Đăng nhập để đặt món và theo dõi đơn hàng.</p>

          <?php if ($signInError !== ''): ?>
            <div class="auth-alert auth-alert--error">
              <i class="fa-solid fa-circle-exclamation"></i>
              <span><?= e($signInError) ?></span>
            </div>
          <?php endif; ?>

          <div class="field">
            <label for="login_user">Tài khoản / Email / SĐT</label>
            <div class="input-wrap">
              <i class="fa-regular fa-user lead-icon"></i>
              <input id="login_user" name="username" type="text" placeholder="Tên đăng nhập, email hoặc SĐT" autocomplete="username" required />
            </div>
          </div>

          <div class="field">
            <label for="login_pass">Mật khẩu</label>
            <div class="input-wrap">
              <i class="fa-solid fa-lock lead-icon"></i>
              <input id="login_pass" name="password" type="password" placeholder="Nhập mật khẩu" autocomplete="current-password" required />
              <button type="button" class="eye-btn" data-toggle-pass="login_pass" aria-label="Hiện/ẩn mật khẩu">
                <i class="fa-regular fa-eye"></i>
              </button>
            </div>
          </div>

          <button type="submit" name="SignIn" value="1" class="auth-btn">
            Đăng nhập
          </button>
        </form>

        <!-- Sign Up Form -->
        <form method="POST" class="auth-form <?= $activeTab === 'signup' ? 'is-active' : '' ?>" id="form-signup" autocomplete="on">
          <?= csrf_field() ?>
          <h2 class="auth-heading">Tạo tài khoản</h2>
          <p class="auth-sub">Điền thông tin ngắn gọn để trở thành thành viên.</p>

          <?php if ($signUpError !== ''): ?>
            <div class="auth-alert auth-alert--error">
              <i class="fa-solid fa-circle-exclamation"></i>
              <span><?= e($signUpError) ?></span>
            </div>
          <?php endif; ?>

          <div class="two-col-fields">
            <div class="field">
              <label for="reg_user">Tên đăng nhập *</label>
              <div class="input-wrap">
                <i class="fa-regular fa-user lead-icon"></i>
                <input id="reg_user" name="username" type="text" placeholder="VD: minhanh99" autocomplete="username" required />
              </div>
            </div>
            <div class="field">
              <label for="reg_name">Họ và tên</label>
              <div class="input-wrap">
                <i class="fa-regular fa-id-card lead-icon"></i>
                <input id="reg_name" name="fullname" type="text" placeholder="Nguyễn Minh Anh" autocomplete="name" />
              </div>
            </div>
          </div>

          <div class="two-col-fields">
            <div class="field">
              <label for="reg_email">Email *</label>
              <div class="input-wrap">
                <i class="fa-regular fa-envelope lead-icon"></i>
                <input id="reg_email" name="email" type="email" placeholder="ten@gmail.com" autocomplete="email" required />
              </div>
            </div>
            <div class="field">
              <label for="reg_phone">Số điện thoại</label>
              <div class="input-wrap">
                <i class="fa-solid fa-phone lead-icon"></i>
                <input id="reg_phone" name="phone" type="tel" placeholder="09xx xxx xxx" autocomplete="tel" />
              </div>
            </div>
          </div>

          <div class="two-col-fields">
            <div class="field">
              <label for="reg_pass1">Mật khẩu *</label>
              <div class="input-wrap">
                <i class="fa-solid fa-lock lead-icon"></i>
                <input id="reg_pass1" name="password1" type="password" placeholder="Ít nhất 3 ký tự" autocomplete="new-password" required />
                <button type="button" class="eye-btn" data-toggle-pass="reg_pass1" aria-label="Hiện/ẩn mật khẩu">
                  <i class="fa-regular fa-eye"></i>
                </button>
              </div>
            </div>
            <div class="field">
              <label for="reg_pass2">Nhập lại mật khẩu *</label>
              <div class="input-wrap">
                <i class="fa-solid fa-shield lead-icon"></i>
                <input id="reg_pass2" name="password2" type="password" placeholder="Nhập lại" autocomplete="new-password" required />
              </div>
            </div>
          </div>

          <button type="submit" name="SignUp" value="1" class="auth-btn">
            Đăng ký tài khoản
          </button>
        </form>

        <div class="auth-footer-note">
          <span>Hotline: <strong>0395 367 117</strong></span>
          <a href="contact.php">Cần hỗ trợ?</a>
        </div>
      </div>
    </div>
  </main>

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const tabs = document.querySelectorAll(".auth-tab");
      const forms = document.querySelectorAll(".auth-form");
      tabs.forEach(function (tab) {
        tab.addEventListener("click", function () {
          const target = tab.getAttribute("data-tab");
          tabs.forEach((t) => t.classList.toggle("is-active", t === tab));
          forms.forEach((f) => f.classList.toggle("is-active", f.id === "form-" + target));
        });
      });

      document.querySelectorAll("[data-toggle-pass]").forEach(function (btn) {
        btn.addEventListener("click", function () {
          const input = document.getElementById(btn.getAttribute("data-toggle-pass"));
          if (!input) return;
          const isPass = input.type === "password";
          input.type = isPass ? "text" : "password";
          btn.innerHTML = isPass ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
        });
      });

    });
  </script>
</body>
</html>
