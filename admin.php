<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();

$tab = $_GET['tab'] ?? 'dashboard';
$allowedTabs = ['dashboard', 'orders', 'products', 'categories', 'bookings', 'vouchers', 'users', 'contacts', 'reviews'];
if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'dashboard';
}

$isSuperAdmin = is_super_admin();

// CSV Export
if (isset($_GET['export'])) {
    if ($_GET['export'] === 'orders') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="22coffee_orders_' . date('Ymd') . '.csv"');
        echo "\xEF\xBB\xBF";
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Mã đơn', 'Tài khoản', 'Người nhận', 'SĐT', 'Địa chỉ', 'Thanh toán', 'Tổng tiền', 'Trạng thái', 'Ngày đặt']);
        foreach (db_query_all("SELECT * FROM orders ORDER BY OrderDate DESC") as $r) {
            fputcsv($out, [$r['OrderID'], $r['Username'], $r['ShippingName'], $r['ShippingPhone'], $r['ShippingAddress'], $r['PaymentMethod'], $r['TotalAmount'], $r['Status'], $r['OrderDate']]);
        }
        fclose($out);
        exit;
    }
    if ($_GET['export'] === 'contacts') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="22coffee_contacts_' . date('Ymd') . '.csv"');
        echo "\xEF\xBB\xBF";
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Họ tên', 'Email', 'SĐT', 'Chủ đề', 'Nội dung', 'Trạng thái', 'Ngày gửi']);
        foreach (db_query_all("SELECT * FROM contacts ORDER BY CreatedAt DESC") as $r) {
            fputcsv($out, [$r['ContactID'], $r['Name'], $r['Email'], $r['Phone'], $r['Subject'], $r['Message'], $r['Status'], $r['CreatedAt']]);
        }
        fclose($out);
        exit;
    }
}

// POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verify_csrf()) {
        set_flash('error', 'Phiên làm việc không hợp lệ.');
        header('Location: admin.php?tab=' . urlencode($tab));
        exit;
    }

    $action = $_POST['action'];

    // Orders
    if ($action === 'order_status') {
        $oid = (int)($_POST['order_id'] ?? 0);
        $status = $_POST['status'] ?? 'Chờ xác nhận';
        if (in_array($status, ORDER_STATUSES, true)) {
            db_execute("UPDATE orders SET Status = ? WHERE OrderID = ?", 'si', [$status, $oid]);
            set_flash('success', 'Đã cập nhật trạng thái đơn #' . $oid . ' → ' . $status . '.');
        }
        header('Location: admin.php?tab=orders');
        exit;
    }
    if ($action === 'order_delete') {
        $oid = (int)($_POST['order_id'] ?? 0);
        db_execute("DELETE FROM order_details WHERE OrderID = ?", 'i', [$oid]);
        db_execute("DELETE FROM orders WHERE OrderID = ?", 'i', [$oid]);
        set_flash('success', 'Đã xóa đơn hàng #' . $oid . '.');
        header('Location: admin.php?tab=orders');
        exit;
    }

    // Products
    if ($action === 'product_save') {
        $pid = (int)($_POST['product_id'] ?? 0);
        $name = trim($_POST['product_name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = max(0, (int)($_POST['price'] ?? 0));
        $catId = (int)($_POST['category_id'] ?? 1);
        $tag = trim($_POST['tag'] ?? '');
        $featured = isset($_POST['is_featured']) ? 1 : 0;
        $status = isset($_POST['status']) ? 1 : 0;

        if ($name === '' || $price <= 0) {
            set_flash('error', 'Vui lòng nhập tên sản phẩm và giá bán hợp lệ.');
            header('Location: admin.php?tab=products');
            exit;
        }

        $upload = handle_image_upload($_FILES['image'] ?? [], 'uploads/');
        if (!$upload['ok']) {
            set_flash('error', $upload['error']);
            header('Location: admin.php?tab=products');
            exit;
        }

        if ($pid > 0) {
            if ($upload['path'] !== null) {
                db_execute(
                    "UPDATE products SET ProductName=?, Description=?, Price=?, CategoryID=?, Tag=?, IsFeatured=?, Status=?, Image=? WHERE ProductID=?",
                    'ssiisiisi',
                    [$name, $desc, $price, $catId, $tag, $featured, $status, $upload['path'], $pid]
                );
            } else {
                db_execute(
                    "UPDATE products SET ProductName=?, Description=?, Price=?, CategoryID=?, Tag=?, IsFeatured=?, Status=? WHERE ProductID=?",
                    'ssiisiii',
                    [$name, $desc, $price, $catId, $tag, $featured, $status, $pid]
                );
            }
            set_flash('success', 'Đã cập nhật sản phẩm "' . $name . '".');
        } else {
            $img = $upload['path'] ?? 'coffeeshopdestop-master/assets/img/cfden1.jpg';
            db_execute(
                "INSERT INTO products (ProductName, Description, Price, Image, CategoryID, Status, IsFeatured, Tag, SoldCount)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)",
                'ssisiiis',
                [$name, $desc, $price, $img, $catId, $status, $featured, $tag]
            );
            set_flash('success', 'Đã thêm sản phẩm mới "' . $name . '".');
        }
        header('Location: admin.php?tab=products');
        exit;
    }
    if ($action === 'product_toggle') {
        $pid = (int)($_POST['product_id'] ?? 0);
        db_execute("UPDATE products SET Status = IF(Status=1,0,1) WHERE ProductID = ?", 'i', [$pid]);
        set_flash('success', 'Đã đổi trạng thái hiển thị sản phẩm.');
        header('Location: admin.php?tab=products');
        exit;
    }
    if ($action === 'product_delete') {
        $pid = (int)($_POST['product_id'] ?? 0);
        try {
            db_execute("DELETE FROM products WHERE ProductID = ?", 'i', [$pid]);
            set_flash('success', 'Đã xóa sản phẩm #' . $pid . '.');
        } catch (Throwable $ex) {
            db_execute("UPDATE products SET Status = 0 WHERE ProductID = ?", 'i', [$pid]);
            set_flash('warning', 'Sản phẩm đã nằm trong đơn hàng cũ nên được chuyển sang trạng thái Ẩn.');
        }
        header('Location: admin.php?tab=products');
        exit;
    }

    // Categories
    if ($action === 'category_save') {
        $cid = (int)($_POST['category_id'] ?? 0);
        $cname = trim($_POST['category_name'] ?? '');
        if ($cname !== '') {
            if ($cid > 0) {
                db_execute("UPDATE categories SET CategoryName = ? WHERE CategoryID = ?", 'si', [$cname, $cid]);
                set_flash('success', 'Đã cập nhật danh mục.');
            } else {
                db_execute("INSERT INTO categories (CategoryName) VALUES (?)", 's', [$cname]);
                set_flash('success', 'Đã thêm danh mục mới.');
            }
        }
        header('Location: admin.php?tab=categories');
        exit;
    }
    if ($action === 'category_delete') {
        $cid = (int)($_POST['category_id'] ?? 0);
        $cnt = (int)(db_query_one("SELECT COUNT(*) AS c FROM products WHERE CategoryID = ?", 'i', [$cid])['c'] ?? 0);
        if ($cnt > 0) {
            set_flash('error', 'Không thể xóa danh mục đang còn ' . $cnt . ' sản phẩm.');
        } else {
            db_execute("DELETE FROM categories WHERE CategoryID = ?", 'i', [$cid]);
            set_flash('success', 'Đã xóa danh mục.');
        }
        header('Location: admin.php?tab=categories');
        exit;
    }

    // Users (Super Admin only)
    if ($action === 'user_update' && $isSuperAdmin) {
        $uname = trim($_POST['username'] ?? '');
        $role = (int)($_POST['role'] ?? 3);
        $status = isset($_POST['status']) ? 1 : 0;
        if ($uname === $_SESSION['Username'] && ($role !== 1 || $status !== 1)) {
            set_flash('error', 'Bạn không thể tự khóa hoặc hạ quyền chính mình.');
        } else {
            db_execute("UPDATE users SET AccountTypeID = ?, Status = ? WHERE Username = ?", 'iis', [$role, $status, $uname]);
            set_flash('success', 'Đã cập nhật tài khoản @' . $uname . '.');
        }
        header('Location: admin.php?tab=users');
        exit;
    }

    // Contacts
    if ($action === 'contact_status') {
        $cid = (int)($_POST['contact_id'] ?? 0);
        $status = $_POST['status'] ?? 'Đã đọc';
        if (in_array($status, CONTACT_STATUSES, true)) {
            db_execute("UPDATE contacts SET Status = ? WHERE ContactID = ?", 'si', [$status, $cid]);
            set_flash('success', 'Đã cập nhật trạng thái liên hệ #' . $cid . '.');
        }
        header('Location: admin.php?tab=contacts');
        exit;
    }
    if ($action === 'contact_delete') {
        $cid = (int)($_POST['contact_id'] ?? 0);
        db_execute("DELETE FROM contacts WHERE ContactID = ?", 'i', [$cid]);
        set_flash('success', 'Đã xóa liên hệ #' . $cid . '.');
        header('Location: admin.php?tab=contacts');
        exit;
    }

    // Bookings
    if ($action === 'booking_status') {
        $bid = (int)($_POST['booking_id'] ?? 0);
        $status = $_POST['status'] ?? 'Chờ xác nhận';
        if (in_array($status, BOOKING_STATUSES, true)) {
            db_execute("UPDATE combo_bookings SET Status = ? WHERE BookingID = ?", 'si', [$status, $bid]);
            set_flash('success', 'Đã cập nhật lịch đặt bàn #' . $bid . ' → ' . $status . '.');
        }
        header('Location: admin.php?tab=bookings');
        exit;
    }
    if ($action === 'booking_delete') {
        $bid = (int)($_POST['booking_id'] ?? 0);
        db_execute("DELETE FROM combo_bookings WHERE BookingID = ?", 'i', [$bid]);
        set_flash('success', 'Đã xóa lịch đặt bàn #' . $bid . '.');
        header('Location: admin.php?tab=bookings');
        exit;
    }

    // Vouchers
    if ($action === 'voucher_save') {
        $code = strtoupper(trim($_POST['code'] ?? ''));
        $title = trim($_POST['title'] ?? '');
        $type = in_array($_POST['discount_type'] ?? '', ['fixed', 'percent', 'freeship'], true) ? $_POST['discount_type'] : 'fixed';
        $val = max(0, (int)($_POST['discount_value'] ?? 0));
        $maxD = ($_POST['max_discount'] ?? '') !== '' ? max(0, (int)$_POST['max_discount']) : null;
        $minO = max(0, (int)($_POST['min_order'] ?? 0));
        $limit = max(1, (int)($_POST['usage_limit'] ?? 100));
        if ($code === '' || $title === '') {
            set_flash('error', 'Vui lòng nhập mã và mô tả voucher.');
        } else {
            try {
                db_execute(
                    "INSERT INTO vouchers (Code, Title, DiscountType, DiscountValue, MaxDiscount, MinOrder, UsageLimit, Status)
                     VALUES (?, ?, ?, ?, ?, ?, ?, 1)",
                    'sssiiii',
                    [$code, $title, $type, $val, $maxD, $minO, $limit]
                );
                set_flash('success', 'Đã tạo mã giảm giá ' . $code . '.');
            } catch (Throwable $ex) {
                set_flash('error', 'Mã ' . $code . ' đã tồn tại.');
            }
        }
        header('Location: admin.php?tab=vouchers');
        exit;
    }
    if ($action === 'voucher_toggle') {
        $vid = (int)($_POST['voucher_id'] ?? 0);
        db_execute("UPDATE vouchers SET Status = IF(Status=1,0,1) WHERE VoucherID = ?", 'i', [$vid]);
        set_flash('success', 'Đã đổi trạng thái mã giảm giá.');
        header('Location: admin.php?tab=vouchers');
        exit;
    }
    if ($action === 'voucher_delete') {
        $vid = (int)($_POST['voucher_id'] ?? 0);
        db_execute("DELETE FROM vouchers WHERE VoucherID = ?", 'i', [$vid]);
        set_flash('success', 'Đã xóa mã giảm giá.');
        header('Location: admin.php?tab=vouchers');
        exit;
    }

    // Reviews
    if ($action === 'review_toggle') {
        $rid = (int)($_POST['review_id'] ?? 0);
        db_execute("UPDATE reviews SET IsApproved = IF(IsApproved=1,0,1) WHERE ReviewID = ?", 'i', [$rid]);
        set_flash('success', 'Đã đổi trạng thái hiển thị đánh giá.');
        header('Location: admin.php?tab=reviews');
        exit;
    }
    if ($action === 'review_delete') {
        $rid = (int)($_POST['review_id'] ?? 0);
        db_execute("DELETE FROM reviews WHERE ReviewID = ?", 'i', [$rid]);
        set_flash('success', 'Đã xóa đánh giá.');
        header('Location: admin.php?tab=reviews');
        exit;
    }
}

// Common Stats & Badge Counts
$pendingOrdersCount = (int)(db_query_one("SELECT COUNT(*) AS c FROM orders WHERE Status = 'Chờ xác nhận'")['c'] ?? 0);
$pendingBookingsCount = (int)(db_query_one("SELECT COUNT(*) AS c FROM combo_bookings WHERE Status = 'Chờ xác nhận'")['c'] ?? 0);
$newContactsCount = (int)(db_query_one("SELECT COUNT(*) AS c FROM contacts WHERE Status = 'Mới'")['c'] ?? 0);
$totalRevenue = (int)(db_query_one("SELECT COALESCE(SUM(TotalAmount), 0) AS s FROM orders WHERE Status != 'Đã hủy'")['s'] ?? 0);
$totalOrders = (int)(db_query_one("SELECT COUNT(*) AS c FROM orders")['c'] ?? 0);
$totalProducts = (int)(db_query_one("SELECT COUNT(*) AS c FROM products")['c'] ?? 0);
$totalCustomers = (int)(db_query_one("SELECT COUNT(*) AS c FROM users WHERE AccountTypeID = 3")['c'] ?? 0);

$categories = db_query_all(
    "SELECT c.*, COUNT(p.ProductID) AS product_count
     FROM categories c
     LEFT JOIN products p ON c.CategoryID = p.CategoryID
     GROUP BY c.CategoryID, c.CategoryName
     ORDER BY c.CategoryID ASC"
);

// Dashboard Charts Data
$chartDays = [];
$chartRev = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $label = date('d/m', strtotime($d));
    $row = db_query_one(
        "SELECT COALESCE(SUM(TotalAmount), 0) AS s FROM orders WHERE DATE(OrderDate) = ? AND Status != 'Đã hủy'",
        's',
        [$d]
    );
    $chartDays[] = $label;
    $chartRev[] = (int)($row['s'] ?? 0);
}

$statusDist = db_query_all("SELECT Status, COUNT(*) AS cnt FROM orders GROUP BY Status");
$statusLabels = array_map(fn($r) => $r['Status'], $statusDist);
$statusCounts = array_map(fn($r) => (int)$r['cnt'], $statusDist);

$recentOrders = db_query_all("SELECT * FROM orders ORDER BY OrderDate DESC LIMIT 6");
$topProducts = db_query_all("SELECT * FROM products ORDER BY SoldCount DESC LIMIT 5");

// Tab-specific data
$orderStatusFilter = $_GET['status'] ?? '';
$orders = [];
$viewOrder = null;
$viewOrderItems = [];
if ($tab === 'orders') {
    if ($orderStatusFilter !== '' && in_array($orderStatusFilter, ORDER_STATUSES, true)) {
        $orders = db_query_all("SELECT * FROM orders WHERE Status = ? ORDER BY OrderDate DESC", 's', [$orderStatusFilter]);
    } else {
        $orders = db_query_all("SELECT * FROM orders ORDER BY OrderDate DESC");
    }
    if (isset($_GET['view'])) {
        $vid = (int)$_GET['view'];
        $viewOrder = db_query_one("SELECT * FROM orders WHERE OrderID = ?", 'i', [$vid]);
        if ($viewOrder) {
            $viewOrderItems = db_query_all(
                "SELECT d.*, p.ProductName, p.Image
                 FROM order_details d
                 LEFT JOIN products p ON d.ProductID = p.ProductID
                 WHERE d.OrderID = ?",
                'i',
                [$vid]
            );
        }
    }
}

$products = [];
$editProduct = null;
if ($tab === 'products') {
    $products = db_query_all(
        "SELECT p.*, c.CategoryName FROM products p
         LEFT JOIN categories c ON p.CategoryID = c.CategoryID
         ORDER BY p.ProductID DESC"
    );
    if (isset($_GET['edit'])) {
        $editProduct = db_query_one("SELECT * FROM products WHERE ProductID = ?", 'i', [(int)$_GET['edit']]);
    }
}

$users = [];
$accountTypes = [];
if ($tab === 'users') {
    $users = db_query_all(
        "SELECT u.*, t.TypeName,
                (SELECT COUNT(*) FROM orders o WHERE o.Username = u.Username) AS order_count
         FROM users u
         LEFT JOIN account_types t ON u.AccountTypeID = t.AccountTypeID
         ORDER BY u.AccountTypeID ASC, u.CreatedAt DESC"
    );
    $accountTypes = db_query_all("SELECT * FROM account_types ORDER BY AccountTypeID ASC");
}

$contacts = [];
if ($tab === 'contacts') {
    $contacts = db_query_all("SELECT * FROM contacts ORDER BY CreatedAt DESC");
}

$bookings = [];
if ($tab === 'bookings') {
    $bookings = db_query_all("SELECT * FROM combo_bookings ORDER BY CreatedAt DESC");
}

$vouchers = [];
if ($tab === 'vouchers') {
    $vouchers = db_query_all("SELECT * FROM vouchers ORDER BY VoucherID DESC");
}

$reviews = [];
if ($tab === 'reviews') {
    $reviews = db_query_all(
        "SELECT r.*, p.ProductName FROM reviews r
         LEFT JOIN products p ON r.ProductID = p.ProductID
         ORDER BY r.CreatedAt DESC"
    );
}

$tabTitles = [
    'dashboard' => ['Tổng quan hệ thống', 'Theo dõi doanh thu, đơn hàng và hoạt động quán 22COFFEE'],
    'orders' => ['Quản lý đơn hàng', 'Xác nhận, cập nhật tiến độ pha chế & xuất báo cáo'],
    'products' => ['Quản lý sản phẩm', 'Thêm, sửa, ẩn/hiện thực đơn đồ uống'],
    'categories' => ['Quản lý danh mục', 'Phân loại nhóm đồ uống trên menu'],
    'bookings' => ['Đặt bàn hội nhóm', 'Duyệt lịch giữ bàn, workshop & ưu đãi 15%'],
    'vouchers' => ['Mã giảm giá & Voucher', 'Tạo và kiểm soát mã khuyến mãi thanh toán'],
    'users' => ['Quản lý tài khoản', 'Phân quyền Admin, Nhân viên và Khách hàng'],
    'contacts' => ['Hộp thư liên hệ', 'Yêu cầu đặt bàn nhóm, góp ý và hợp tác'],
    'reviews' => ['Đánh giá khách hàng', 'Kiểm duyệt nhận xét hiển thị trên website'],
];

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Quản trị 22COFFEE — <?= e($tabTitles[$tab][0]) ?></title>
  <link rel="icon" href="coffeeshopdestop-master/assets/img/favicon.png" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Sen:wght@700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
  <link rel="stylesheet" href="assets/css/theme.css?v=4.0" />
  <link rel="stylesheet" href="assets/css/admin.css?v=4.0" />
  <?php if ($tab === 'dashboard'): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
  <?php endif; ?>
</head>
<body class="admin-body">
  <div class="admin-shell">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
      <a href="admin.php" class="admin-brand">
        <?= brand_logo_svg(true) ?>
        <span>22<strong>COFFEE</strong></span>
      </a>

      <div class="admin-nav-label">Quản lý</div>
      <nav class="admin-nav">
        <a href="admin.php?tab=dashboard" class="<?= $tab === 'dashboard' ? 'is-active' : '' ?>">
          <span class="left"><i class="fa-solid fa-chart-pie"></i> Tổng quan</span>
        </a>
        <a href="admin.php?tab=orders" class="<?= $tab === 'orders' ? 'is-active' : '' ?>">
          <span class="left"><i class="fa-solid fa-receipt"></i> Đơn hàng</span>
          <?php if ($pendingOrdersCount > 0): ?><span class="nav-count"><?= $pendingOrdersCount ?></span><?php endif; ?>
        </a>
        <a href="admin.php?tab=products" class="<?= $tab === 'products' ? 'is-active' : '' ?>">
          <span class="left"><i class="fa-solid fa-mug-saucer"></i> Sản phẩm</span>
        </a>
        <a href="admin.php?tab=categories" class="<?= $tab === 'categories' ? 'is-active' : '' ?>">
          <span class="left"><i class="fa-solid fa-layer-group"></i> Danh mục</span>
        </a>
        <a href="admin.php?tab=vouchers" class="<?= $tab === 'vouchers' ? 'is-active' : '' ?>">
          <span class="left"><i class="fa-solid fa-ticket"></i> Mã giảm giá</span>
        </a>
      </nav>

      <div class="admin-nav-label" style="margin-top:14px;">Khách hàng</div>
      <nav class="admin-nav">
        <a href="admin.php?tab=bookings" class="<?= $tab === 'bookings' ? 'is-active' : '' ?>">
          <span class="left"><i class="fa-regular fa-calendar-check"></i> Đặt bàn nhóm</span>
          <?php if ($pendingBookingsCount > 0): ?><span class="nav-count"><?= $pendingBookingsCount ?></span><?php endif; ?>
        </a>
        <a href="admin.php?tab=contacts" class="<?= $tab === 'contacts' ? 'is-active' : '' ?>">
          <span class="left"><i class="fa-regular fa-envelope"></i> Liên hệ</span>
          <?php if ($newContactsCount > 0): ?><span class="nav-count"><?= $newContactsCount ?></span><?php endif; ?>
        </a>
        <a href="admin.php?tab=reviews" class="<?= $tab === 'reviews' ? 'is-active' : '' ?>">
          <span class="left"><i class="fa-regular fa-star"></i> Đánh giá</span>
        </a>
        <a href="admin.php?tab=users" class="<?= $tab === 'users' ? 'is-active' : '' ?>">
          <span class="left"><i class="fa-solid fa-users"></i> Tài khoản</span>
        </a>
      </nav>

      <div class="admin-sidebar-foot">
        <div class="admin-user-card">
          <img src="<?= e(asset_url($_SESSION['Avatar'] ?? null, DEFAULT_AVATAR)) ?>" alt="Admin" />
          <div>
            <strong><?= e($_SESSION['DisplayName'] ?? $_SESSION['Username']) ?></strong>
            <span><?= $isSuperAdmin ? 'Quản trị viên' : 'Nhân viên' ?></span>
          </div>
        </div>
        <a href="index.php" class="btn btn-outline btn-sm" style="border-color:#594a24; color:#dfd8c8;">
          <i class="fa-solid fa-store"></i> Xem website
        </a>
        <a href="logout.php" class="btn btn-sm" style="background:rgba(224,90,90,0.16); color:#f7b4b4;">
          <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
        </a>
      </div>
    </aside>

    <!-- Main -->
    <div class="admin-main">
      <header class="admin-topbar">
        <div class="admin-topbar-left">
          <button type="button" class="icon-btn admin-mobile-btn" id="adminMenuBtn" aria-label="Mở menu">
            <i class="fa-solid fa-bars"></i>
          </button>
          <div>
            <h1><?= e($tabTitles[$tab][0]) ?></h1>
            <p><?= e($tabTitles[$tab][1]) ?></p>
          </div>
        </div>
        <div class="admin-actions-inline">
          <?php if ($tab === 'orders'): ?>
            <a href="admin.php?export=orders" class="btn btn-outline btn-sm"><i class="fa-solid fa-file-csv"></i> Xuất CSV</a>
          <?php elseif ($tab === 'contacts'): ?>
            <a href="admin.php?export=contacts" class="btn btn-outline btn-sm"><i class="fa-solid fa-file-csv"></i> Xuất CSV</a>
          <?php elseif ($tab === 'products'): ?>
            <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('productModal').classList.add('is-open')">
              <i class="fa-solid fa-plus"></i> Thêm sản phẩm
            </button>
          <?php else: ?>
            <a href="admin.php?tab=products" class="btn btn-copper btn-sm"><i class="fa-solid fa-plus"></i> Thêm món</a>
          <?php endif; ?>
        </div>
      </header>

      <main class="admin-content">
        <?php if ($flash): ?>
          <div class="alert alert-<?= e($flash['type'] === 'error' ? 'error' : ($flash['type'] === 'success' ? 'success' : 'warning')) ?>">
            <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
            <span><?= e($flash['message']) ?></span>
          </div>
        <?php endif; ?>

        <!-- ==================== TAB: DASHBOARD ==================== -->
        <?php if ($tab === 'dashboard'): ?>
          <div class="kpi-grid">
            <div class="kpi-card">
              <div>
                <div class="kpi-label">Doanh thu (trừ đơn hủy)</div>
                <div class="kpi-value"><?= money_vnd($totalRevenue) ?></div>
                <div class="kpi-meta">Tích lũy hệ thống</div>
              </div>
              <div class="kpi-icon kpi-icon--gold"><i class="fa-solid fa-coins"></i></div>
            </div>
            <div class="kpi-card">
              <div>
                <div class="kpi-label">Tổng đơn hàng</div>
                <div class="kpi-value"><?= $totalOrders ?></div>
                <div class="kpi-meta"><?= $pendingOrdersCount ?> đơn chờ xác nhận</div>
              </div>
              <div class="kpi-icon kpi-icon--copper"><i class="fa-solid fa-receipt"></i></div>
            </div>
            <div class="kpi-card">
              <div>
                <div class="kpi-label">Sản phẩm thực đơn</div>
                <div class="kpi-value"><?= $totalProducts ?></div>
                <div class="kpi-meta"><?= count($categories) ?> danh mục đang mở</div>
              </div>
              <div class="kpi-icon kpi-icon--ink"><i class="fa-solid fa-mug-hot"></i></div>
            </div>
            <div class="kpi-card">
              <div>
                <div class="kpi-label">Khách hàng &amp; Liên hệ</div>
                <div class="kpi-value"><?= $totalCustomers ?></div>
                <div class="kpi-meta"><?= $newContactsCount ?> tin nhắn mới</div>
              </div>
              <div class="kpi-icon kpi-icon--green"><i class="fa-solid fa-users"></i></div>
            </div>
          </div>

          <div class="charts-grid">
            <div class="panel-card" style="margin-bottom:0;">
              <div class="panel-head">
                <h2>Doanh thu 7 ngày gần nhất</h2>
                <span class="badge badge-gold">VNĐ</span>
              </div>
              <div class="chart-box">
                <canvas id="revenueChart"></canvas>
              </div>
            </div>

            <div class="panel-card" style="margin-bottom:0;">
              <div class="panel-head">
                <h2>Tỷ lệ trạng thái đơn hàng</h2>
              </div>
              <div class="chart-box">
                <canvas id="statusChart"></canvas>
              </div>
            </div>
          </div>

          <div class="charts-grid" style="margin-top:22px;">
            <div class="panel-card">
              <div class="panel-head">
                <h2>Đơn hàng mới nhất</h2>
                <a href="admin.php?tab=orders" class="btn btn-outline btn-sm">Xem tất cả</a>
              </div>
              <div class="table-wrap">
                <table class="data-table">
                  <thead>
                    <tr>
                      <th>Mã</th>
                      <th>Khách hàng</th>
                      <th>Tổng tiền</th>
                      <th>Trạng thái</th>
                      <th>Ngày đặt</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($recentOrders as $o): ?>
                      <tr>
                        <td><strong><a href="admin.php?tab=orders&view=<?= (int)$o['OrderID'] ?>">#<?= (int)$o['OrderID'] ?></a></strong></td>
                        <td><?= e($o['ShippingName'] ?: ($o['Username'] ?? 'Khách')) ?></td>
                        <td><strong><?= money_vnd($o['TotalAmount']) ?></strong></td>
                        <td><span class="badge <?= order_status_class($o['Status']) ?>"><?= e($o['Status']) ?></span></td>
                        <td class="text-muted"><?= date('d/m H:i', strtotime($o['OrderDate'])) ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="panel-card">
              <div class="panel-head">
                <h2>Top đồ uống bán chạy</h2>
              </div>
              <div style="display:grid; gap:12px;">
                <?php foreach ($topProducts as $tp): ?>
                  <div style="display:flex; align-items:center; gap:12px; padding:10px; border-radius:12px; background:#fffcf4; border:1px solid #e2dfda;">
                    <img src="<?= e(asset_url($tp['Image'])) ?>" alt="" class="prod-thumb-sm" />
                    <div style="flex:1; min-width:0;">
                      <strong style="display:block; font-size:13.5px;"><?= e($tp['ProductName']) ?></strong>
                      <span class="text-muted" style="font-size:12px;"><?= money_vnd($tp['Price']) ?></span>
                    </div>
                    <span class="badge badge-gold"><?= (int)$tp['SoldCount'] ?> ly</span>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>

          <script>
            document.addEventListener("DOMContentLoaded", function () {
              const revCtx = document.getElementById("revenueChart");
              if (revCtx) {
                new Chart(revCtx, {
                  type: "bar",
                  data: {
                    labels: <?= json_encode($chartDays) ?>,
                    datasets: [{
                      label: "Doanh thu (VNĐ)",
                      data: <?= json_encode($chartRev) ?>,
                      backgroundColor: "#b08a22",
                      hoverBackgroundColor: "#2e2100",
                      borderRadius: 8,
                    }]
                  },
                  options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                      y: { beginAtZero: true, grid: { color: "#efe9dc" } },
                      x: { grid: { display: false } }
                    }
                  }
                });
              }

              const stCtx = document.getElementById("statusChart");
              if (stCtx) {
                new Chart(stCtx, {
                  type: "doughnut",
                  data: {
                    labels: <?= json_encode($statusLabels, JSON_UNESCAPED_UNICODE) ?>,
                    datasets: [{
                      data: <?= json_encode($statusCounts) ?>,
                      backgroundColor: ["#b08a22", "#b87333", "#2e2100", "#256f49", "#a63232"],
                      borderWidth: 2,
                      borderColor: "#ffffff"
                    }]
                  },
                  options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: "bottom" } }
                  }
                });
              }
            });
          </script>
        <?php endif; ?>

        <!-- ==================== TAB: ORDERS ==================== -->
        <?php if ($tab === 'orders'): ?>
          <div class="pill-tabs" style="margin-bottom:20px;">
            <a href="admin.php?tab=orders" class="pill-tab <?= $orderStatusFilter === '' ? 'is-active' : '' ?>">Tất cả</a>
            <?php foreach (ORDER_STATUSES as $st): ?>
              <a href="admin.php?tab=orders&status=<?= urlencode($st) ?>" class="pill-tab <?= $orderStatusFilter === $st ? 'is-active' : '' ?>"><?= e($st) ?></a>
            <?php endforeach; ?>
          </div>

          <?php if ($viewOrder): ?>
            <div class="panel-card" style="border-color: var(--gold);">
              <div class="panel-head">
                <h2>Chi tiết đơn hàng #<?= (int)$viewOrder['OrderID'] ?></h2>
                <div class="admin-actions-inline">
                  <a href="print_order.php?id=<?= (int)$viewOrder['OrderID'] ?>" target="_blank" class="btn btn-copper btn-sm"><i class="fa-solid fa-print"></i> In hóa đơn</a>
                  <a href="admin.php?tab=orders" class="btn btn-outline btn-sm">Đóng</a>
                </div>
              </div>
              <div class="form-grid" style="margin-bottom:18px; font-size:14px;">
                <div><strong>Người nhận:</strong> <?= e($viewOrder['ShippingName'] ?: ($viewOrder['Username'] ?? 'Khách')) ?></div>
                <div><strong>SĐT:</strong> <?= e($viewOrder['ShippingPhone'] ?? '—') ?></div>
                <div><strong>Địa chỉ:</strong> <?= e($viewOrder['ShippingAddress'] ?? '—') ?></div>
                <div><strong>Thanh toán:</strong> <?= e($viewOrder['PaymentMethod'] ?? 'COD') ?> <?= !empty($viewOrder['PaymentCode']) ? '• Mã: ' . e($viewOrder['PaymentCode']) : '' ?></div>
                <?php if (!empty($viewOrder['Note'])): ?>
                  <div class="full"><strong>Ghi chú:</strong> <?= e($viewOrder['Note']) ?></div>
                <?php endif; ?>
                <?php if (!empty($viewOrder['PaymentImage'])): ?>
                  <div class="full">
                    <strong>Ảnh chuyển khoản:</strong><br>
                    <a href="<?= e(asset_url($viewOrder['PaymentImage'])) ?>" target="_blank">
                      <img src="<?= e(asset_url($viewOrder['PaymentImage'])) ?>" alt="Ảnh CK" style="max-width:220px; border-radius:10px; border:1px solid var(--border); margin-top:6px;" />
                    </a>
                  </div>
                <?php endif; ?>
              </div>
              <div class="table-wrap">
                <table class="data-table">
                  <thead><tr><th>Sản phẩm</th><th>Size / Tùy chọn</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th></tr></thead>
                  <tbody>
                    <?php foreach ($viewOrderItems as $it): ?>
                      <tr>
                        <td><strong><?= e($it['ProductName'] ?? ('SP #' . $it['ProductID'])) ?></strong></td>
                        <td class="text-muted">Size <?= e($it['Size'] ?? 'M') ?> • <?= e($it['Options'] ?? '') ?></td>
                        <td><?= (int)$it['Quantity'] ?></td>
                        <td><?= money_vnd($it['Price']) ?></td>
                        <td><strong><?= money_vnd($it['Price'] * $it['Quantity']) ?></strong></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          <?php endif; ?>

          <div class="panel-card">
            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Mã</th>
                    <th>Khách hàng</th>
                    <th>Thanh toán</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th>Hành động</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($orders)): ?>
                    <tr><td colspan="7" style="text-align:center; padding:32px;" class="text-muted">Chưa có đơn hàng nào.</td></tr>
                  <?php endif; ?>
                  <?php foreach ($orders as $o): ?>
                    <tr>
                      <td><strong>#<?= (int)$o['OrderID'] ?></strong></td>
                      <td>
                        <div style="font-weight:600;"><?= e($o['ShippingName'] ?: ($o['Username'] ?? 'Khách')) ?></div>
                        <small class="text-muted"><?= e($o['ShippingPhone'] ?? '') ?></small>
                      </td>
                      <td><span class="badge badge-neutral"><?= e($o['PaymentMethod'] ?? 'COD') ?></span></td>
                      <td><strong><?= money_vnd($o['TotalAmount']) ?></strong></td>
                      <td>
                        <form method="POST" style="display:flex; gap:6px; align-items:center;">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="order_status" />
                          <input type="hidden" name="order_id" value="<?= (int)$o['OrderID'] ?>" />
                          <select name="status" class="form-control" style="padding:6px 10px; font-size:12.5px; width:148px;" onchange="this.form.submit()">
                            <?php foreach (ORDER_STATUSES as $st): ?>
                              <option value="<?= e($st) ?>" <?= $o['Status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                            <?php endforeach; ?>
                          </select>
                        </form>
                      </td>
                      <td class="text-muted" style="white-space:nowrap;"><?= date('d/m/Y H:i', strtotime($o['OrderDate'])) ?></td>
                      <td>
                        <div class="admin-actions-inline">
                          <a href="admin.php?tab=orders&view=<?= (int)$o['OrderID'] ?>" class="btn btn-outline btn-sm">Xem</a>
                          <form method="POST" onsubmit="return confirm('Xóa vĩnh viễn đơn hàng #<?= (int)$o['OrderID'] ?>?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="order_delete" />
                            <input type="hidden" name="order_id" value="<?= (int)$o['OrderID'] ?>" />
                            <button type="submit" class="btn btn-danger-outline btn-sm">Xóa</button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php endif; ?>

        <!-- ==================== TAB: PRODUCTS ==================== -->
        <?php if ($tab === 'products'): ?>
          <div class="panel-card">
            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Ảnh</th>
                    <th>Tên món</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Đã bán</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($products as $p): ?>
                    <tr>
                      <td><img src="<?= e(asset_url($p['Image'])) ?>" alt="" class="prod-thumb-sm" /></td>
                      <td>
                        <strong><?= e($p['ProductName']) ?></strong>
                        <?php if (!empty($p['Tag'])): ?><span class="badge badge-gold" style="margin-left:6px;"><?= e($p['Tag']) ?></span><?php endif; ?>
                        <?php if ((int)$p['IsFeatured'] === 1): ?><span class="badge badge-info" style="margin-left:4px;">Nổi bật</span><?php endif; ?>
                      </td>
                      <td class="text-muted"><?= e($p['CategoryName'] ?? '—') ?></td>
                      <td><strong><?= money_vnd($p['Price']) ?></strong></td>
                      <td><?= (int)$p['SoldCount'] ?></td>
                      <td>
                        <form method="POST">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="product_toggle" />
                          <input type="hidden" name="product_id" value="<?= (int)$p['ProductID'] ?>" />
                          <button type="submit" class="badge <?= (int)$p['Status'] === 1 ? 'badge-success' : 'badge-danger' ?>" style="border:none; cursor:pointer;">
                            <?= (int)$p['Status'] === 1 ? 'Đang bán' : 'Đang ẩn' ?>
                          </button>
                        </form>
                      </td>
                      <td>
                        <div class="admin-actions-inline">
                          <a href="admin.php?tab=products&edit=<?= (int)$p['ProductID'] ?>" class="btn btn-outline btn-sm">Sửa</a>
                          <form method="POST" onsubmit="return confirm('Xóa sản phẩm này?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="product_delete" />
                            <input type="hidden" name="product_id" value="<?= (int)$p['ProductID'] ?>" />
                            <button type="submit" class="btn btn-danger-outline btn-sm">Xóa</button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Product Add/Edit Modal -->
          <div class="modal-backdrop <?= $editProduct ? 'is-open' : '' ?>" id="productModal">
            <div class="modal-box">
              <div class="modal-head">
                <h2 style="font-family:var(--font-heading);"><?= $editProduct ? 'Chỉnh sửa sản phẩm' : 'Thêm sản phẩm mới' ?></h2>
                <button type="button" class="modal-close" onclick="window.location='admin.php?tab=products'">&times;</button>
              </div>
              <form method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="product_save" />
                <input type="hidden" name="product_id" value="<?= (int)($editProduct['ProductID'] ?? 0) ?>" />
                <div class="form-grid">
                  <div class="form-group full">
                    <label class="form-label" for="pm_name">Tên đồ uống *</label>
                    <input id="pm_name" type="text" name="product_name" class="form-control" value="<?= e($editProduct['ProductName'] ?? '') ?>" required />
                  </div>
                  <div class="form-group">
                    <label class="form-label" for="pm_price">Giá bán (VNĐ) *</label>
                    <input id="pm_price" type="number" name="price" class="form-control" min="1000" step="1000" value="<?= (int)($editProduct['Price'] ?? 35000) ?>" required />
                  </div>
                  <div class="form-group">
                    <label class="form-label" for="pm_cat">Danh mục</label>
                    <select id="pm_cat" name="category_id" class="form-control">
                      <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['CategoryID'] ?>" <?= (int)($editProduct['CategoryID'] ?? 1) === (int)$cat['CategoryID'] ? 'selected' : '' ?>>
                          <?= e($cat['CategoryName']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label class="form-label" for="pm_tag">Nhãn (Tag)</label>
                    <input id="pm_tag" type="text" name="tag" class="form-control" value="<?= e($editProduct['Tag'] ?? '') ?>" placeholder="VD: Bán chạy, Mới" />
                  </div>
                  <div class="form-group">
                    <label class="form-label" for="pm_img">Ảnh đại diện</label>
                    <input id="pm_img" type="file" name="image" class="form-control" accept="image/*" />
                  </div>
                  <div class="form-group full">
                    <label class="form-label" for="pm_desc">Mô tả</label>
                    <textarea id="pm_desc" name="description" class="form-control"><?= e($editProduct['Description'] ?? '') ?></textarea>
                  </div>
                  <div class="form-group full" style="display:flex; flex-direction:row; gap:20px; align-items:center;">
                    <label for="pm_status" style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                      <input id="pm_status" type="checkbox" name="status" value="1" <?= !isset($editProduct) || (int)$editProduct['Status'] === 1 ? 'checked' : '' ?> /> Đang bán
                    </label>
                    <label for="pm_featured" style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                      <input id="pm_featured" type="checkbox" name="is_featured" value="1" <?= (int)($editProduct['IsFeatured'] ?? 0) === 1 ? 'checked' : '' ?> /> Hiển thị trang chủ
                    </label>
                  </div>
                </div>
                <div class="mt-3" style="display:flex; justify-content:flex-end; gap:10px;">
                  <button type="button" class="btn btn-outline" onclick="document.getElementById('productModal').classList.remove('is-open')">Hủy</button>
                  <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Lưu sản phẩm</button>
                </div>
              </form>
            </div>
          </div>
        <?php endif; ?>

        <!-- ==================== TAB: CATEGORIES ==================== -->
        <?php if ($tab === 'categories'): ?>
          <div class="checkout-grid">
            <div class="panel-card">
              <div class="panel-head"><h2>Danh sách danh mục</h2></div>
              <table class="data-table">
                <thead><tr><th>ID</th><th>Tên danh mục</th><th>Số món</th><th>Hành động</th></tr></thead>
                <tbody>
                  <?php foreach ($categories as $cat): ?>
                    <tr>
                      <td>#<?= (int)$cat['CategoryID'] ?></td>
                      <td>
                        <form method="POST" style="display:flex; gap:8px;">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="category_save" />
                          <input type="hidden" name="category_id" value="<?= (int)$cat['CategoryID'] ?>" />
                          <input type="text" name="category_name" class="form-control" value="<?= e($cat['CategoryName']) ?>" style="padding:7px 10px;" required />
                          <button type="submit" class="btn btn-outline btn-sm">Lưu</button>
                        </form>
                      </td>
                      <td><span class="badge badge-gold"><?= (int)$cat['product_count'] ?> món</span></td>
                      <td>
                        <form method="POST" onsubmit="return confirm('Xóa danh mục này?');">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="category_delete" />
                          <input type="hidden" name="category_id" value="<?= (int)$cat['CategoryID'] ?>" />
                          <button type="submit" class="btn btn-danger-outline btn-sm">Xóa</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <div class="panel-card">
              <h2 class="card-title">Thêm danh mục mới</h2>
              <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="category_save" />
                <div class="form-group">
                  <label class="form-label">Tên danh mục</label>
                  <input type="text" name="category_name" class="form-control" required placeholder="VD: Trà trái cây" />
                </div>
                <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-plus"></i> Thêm danh mục</button>
              </form>
            </div>
          </div>
        <?php endif; ?>

        <!-- ==================== TAB: USERS ==================== -->
        <?php if ($tab === 'users'): ?>
          <div class="panel-card">
            <div class="table-wrap">
              <table class="data-table">
                <thead><tr><th>Tài khoản</th><th>Liên hệ</th><th>Số đơn</th><th>Vai trò &amp; Trạng thái</th></tr></thead>
                <tbody>
                  <?php foreach ($users as $u): ?>
                    <tr>
                      <td>
                        <div style="display:flex; align-items:center; gap:10px;">
                          <img src="<?= e(asset_url($u['Avatar'] ?? null, DEFAULT_AVATAR)) ?>" alt="" style="width:40px; height:40px; border-radius:50%; object-fit:cover;" />
                          <div>
                            <strong><?= e(($u['Fullname'] ?? '') ?: $u['Username']) ?></strong>
                            <div class="text-muted" style="font-size:12px;">@<?= e($u['Username']) ?></div>
                          </div>
                        </div>
                      </td>
                      <td style="font-size:13px;">
                        <div><?= e($u['Email'] ?? '—') ?></div>
                        <div class="text-muted"><?= e($u['Phone'] ?? '—') ?></div>
                      </td>
                      <td><span class="badge badge-neutral"><?= (int)$u['order_count'] ?> đơn</span></td>
                      <td>
                        <?php if ($isSuperAdmin): ?>
                          <form method="POST" style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="user_update" />
                            <input type="hidden" name="username" value="<?= e($u['Username']) ?>" />
                            <select name="role" class="form-control" style="width:140px; padding:6px 10px; font-size:13px;">
                              <?php foreach ($accountTypes as $at): ?>
                                <option value="<?= (int)$at['AccountTypeID'] ?>" <?= (int)$u['AccountTypeID'] === (int)$at['AccountTypeID'] ? 'selected' : '' ?>>
                                  <?= e($at['TypeName']) ?>
                                </option>
                              <?php endforeach; ?>
                            </select>
                            <label style="font-size:13px; display:flex; align-items:center; gap:5px;">
                              <input type="checkbox" name="status" value="1" <?= (int)$u['Status'] === 1 ? 'checked' : '' ?> /> Hoạt động
                            </label>
                            <button type="submit" class="btn btn-outline btn-sm">Cập nhật</button>
                          </form>
                        <?php else: ?>
                          <span class="badge badge-gold"><?= e($u['TypeName'] ?? 'Khách hàng') ?></span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php endif; ?>

        <!-- ==================== TAB: CONTACTS ==================== -->
        <?php if ($tab === 'contacts'): ?>
          <div class="panel-card">
            <div class="table-wrap">
              <table class="data-table">
                <thead><tr><th>Khách hàng</th><th>Chủ đề &amp; Nội dung</th><th>Trạng thái</th><th>Ngày gửi</th><th>Thao tác</th></tr></thead>
                <tbody>
                  <?php if (empty($contacts)): ?>
                    <tr><td colspan="5" style="text-align:center; padding:32px;" class="text-muted">Chưa có tin nhắn liên hệ nào.</td></tr>
                  <?php endif; ?>
                  <?php foreach ($contacts as $c): ?>
                    <tr>
                      <td>
                        <strong><?= e($c['Name']) ?></strong>
                        <div class="text-muted" style="font-size:12.5px;"><?= e($c['Email']) ?></div>
                        <div class="text-muted" style="font-size:12.5px;"><?= e($c['Phone'] ?? '') ?></div>
                      </td>
                      <td style="max-width:380px;">
                        <span class="badge badge-gold" style="margin-bottom:6px;"><?= e($c['Subject'] ?? 'Liên hệ') ?></span>
                        <div style="font-size:13.5px;"><?= e($c['Message']) ?></div>
                      </td>
                      <td>
                        <form method="POST">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="contact_status" />
                          <input type="hidden" name="contact_id" value="<?= (int)$c['ContactID'] ?>" />
                          <select name="status" class="form-control" style="width:136px; padding:6px 10px; font-size:12.5px;" onchange="this.form.submit()">
                            <?php foreach (CONTACT_STATUSES as $cs): ?>
                              <option value="<?= e($cs) ?>" <?= $c['Status'] === $cs ? 'selected' : '' ?>><?= e($cs) ?></option>
                            <?php endforeach; ?>
                          </select>
                        </form>
                      </td>
                      <td class="text-muted" style="white-space:nowrap;"><?= date('d/m/Y H:i', strtotime($c['CreatedAt'])) ?></td>
                      <td>
                        <form method="POST" onsubmit="return confirm('Xóa liên hệ này?');">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="contact_delete" />
                          <input type="hidden" name="contact_id" value="<?= (int)$c['ContactID'] ?>" />
                          <button type="submit" class="btn btn-danger-outline btn-sm">Xóa</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php endif; ?>

        <!-- ==================== TAB: BOOKINGS ==================== -->
        <?php if ($tab === 'bookings'): ?>
          <div class="panel-card">
            <div class="table-wrap">
              <table class="data-table">
                <thead><tr><th>Khách hàng</th><th>Gói đặt</th><th>Số khách</th><th>Thời gian hẹn</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
                <tbody>
                  <?php if (empty($bookings)): ?>
                    <tr><td colspan="6" style="text-align:center; padding:32px;" class="text-muted">Chưa có lịch đặt bàn nhóm nào.</td></tr>
                  <?php endif; ?>
                  <?php foreach ($bookings as $b): ?>
                    <tr>
                      <td>
                        <strong><?= e($b['CustomerName']) ?></strong>
                        <div class="text-muted" style="font-size:12.5px;"><?= e($b['Phone']) ?></div>
                      </td>
                      <td>
                        <div style="font-weight:600;"><?= e($b['PackageName']) ?></div>
                        <?php if (!empty($b['Note'])): ?><small class="text-muted"><?= e($b['Note']) ?></small><?php endif; ?>
                      </td>
                      <td><span class="badge badge-gold"><?= (int)$b['GuestCount'] ?> khách</span></td>
                      <td class="text-muted" style="white-space:nowrap;"><?= e($b['BookingDate']) ?></td>
                      <td>
                        <form method="POST">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="booking_status" />
                          <input type="hidden" name="booking_id" value="<?= (int)$b['BookingID'] ?>" />
                          <select name="status" class="form-control" style="width:148px; padding:6px 10px; font-size:12.5px;" onchange="this.form.submit()">
                            <?php foreach (BOOKING_STATUSES as $bs): ?>
                              <option value="<?= e($bs) ?>" <?= $b['Status'] === $bs ? 'selected' : '' ?>><?= e($bs) ?></option>
                            <?php endforeach; ?>
                          </select>
                        </form>
                      </td>
                      <td>
                        <form method="POST" onsubmit="return confirm('Xóa lịch đặt bàn này?');">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="booking_delete" />
                          <input type="hidden" name="booking_id" value="<?= (int)$b['BookingID'] ?>" />
                          <button type="submit" class="btn btn-danger-outline btn-sm">Xóa</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php endif; ?>

        <!-- ==================== TAB: VOUCHERS ==================== -->
        <?php if ($tab === 'vouchers'): ?>
          <div class="checkout-grid">
            <div class="panel-card">
              <div class="panel-head"><h2>Danh sách mã giảm giá</h2></div>
              <div class="table-wrap">
                <table class="data-table">
                  <thead><tr><th>Mã</th><th>Ưu đãi</th><th>Đã dùng</th><th>Trạng thái</th><th></th></tr></thead>
                  <tbody>
                    <?php foreach ($vouchers as $v): ?>
                      <tr>
                        <td><span class="badge badge-gold" style="font-size:13px;"><?= e($v['Code']) ?></span></td>
                        <td>
                          <strong><?= e($v['Title']) ?></strong>
                          <div class="text-muted" style="font-size:12px;">Đơn tối thiểu: <?= money_vnd($v['MinOrder']) ?></div>
                        </td>
                        <td><?= (int)$v['UsedCount'] ?> / <?= (int)$v['UsageLimit'] ?></td>
                        <td>
                          <form method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="voucher_toggle" />
                            <input type="hidden" name="voucher_id" value="<?= (int)$v['VoucherID'] ?>" />
                            <button type="submit" class="badge <?= (int)$v['Status'] === 1 ? 'badge-success' : 'badge-neutral' ?>" style="border:none; cursor:pointer;">
                              <?= (int)$v['Status'] === 1 ? 'Đang bật' : 'Đã tắt' ?>
                            </button>
                          </form>
                        </td>
                        <td>
                          <form method="POST" onsubmit="return confirm('Xóa mã này?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="voucher_delete" />
                            <input type="hidden" name="voucher_id" value="<?= (int)$v['VoucherID'] ?>" />
                            <button type="submit" class="btn btn-danger-outline btn-sm">Xóa</button>
                          </form>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="panel-card">
              <h2 class="card-title">Tạo mã giảm giá mới</h2>
              <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="voucher_save" />
                <div class="form-group">
                  <label class="form-label" for="v_code">Mã voucher *</label>
                  <input id="v_code" type="text" name="code" class="form-control" placeholder="VD: SUMMER15" style="text-transform:uppercase;" required />
                </div>
                <div class="form-group">
                  <label class="form-label" for="v_title">Mô tả hiển thị *</label>
                  <input id="v_title" type="text" name="title" class="form-control" placeholder="VD: Giảm 15% đơn mùa hè" required />
                </div>
                <div class="form-grid" style="margin-bottom:14px;">
                  <div class="form-group">
                    <label class="form-label" for="v_type">Loại giảm</label>
                    <select id="v_type" name="discount_type" class="form-control">
                      <option value="fixed">Giảm tiền mặt (VNĐ)</option>
                      <option value="percent">Giảm phần trăm (%)</option>
                      <option value="freeship">Miễn phí ship</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label class="form-label" for="v_val">Giá trị giảm</label>
                    <input id="v_val" type="number" name="discount_value" class="form-control" value="15000" min="0" />
                  </div>
                  <div class="form-group">
                    <label class="form-label" for="v_max">Giảm tối đa (VNĐ)</label>
                    <input id="v_max" type="number" name="max_discount" class="form-control" placeholder="Tuỳ chọn" min="0" />
                  </div>
                  <div class="form-group">
                    <label class="form-label" for="v_min">Đơn tối thiểu (VNĐ)</label>
                    <input id="v_min" type="number" name="min_order" class="form-control" value="50000" min="0" />
                  </div>
                </div>
                <div class="form-group">
                  <label class="form-label" for="v_limit">Số lượt sử dụng</label>
                  <input id="v_limit" type="number" name="usage_limit" class="form-control" value="100" min="1" />
                </div>
                <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-plus"></i> Tạo voucher</button>
              </form>
            </div>
          </div>
        <?php endif; ?>

        <!-- ==================== TAB: REVIEWS ==================== -->
        <?php if ($tab === 'reviews'): ?>
          <div class="panel-card">
            <div class="table-wrap">
              <table class="data-table">
                <thead><tr><th>Người đánh giá</th><th>Sản phẩm</th><th>Số sao</th><th>Nội dung</th><th>Hiển thị</th><th>Thao tác</th></tr></thead>
                <tbody>
                  <?php foreach ($reviews as $rv): ?>
                    <tr>
                      <td><strong><?= e($rv['AuthorName']) ?></strong></td>
                      <td><?= e($rv['ProductName'] ?? '—') ?></td>
                      <td class="stars"><?= str_repeat('★', (int)$rv['Rating']) ?></td>
                      <td style="max-width:360px; font-size:13.5px;"><?= e($rv['Comment']) ?></td>
                      <td>
                        <form method="POST">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="review_toggle" />
                          <input type="hidden" name="review_id" value="<?= (int)$rv['ReviewID'] ?>" />
                          <button type="submit" class="badge <?= (int)$rv['IsApproved'] === 1 ? 'badge-success' : 'badge-neutral' ?>" style="border:none; cursor:pointer;">
                            <?= (int)$rv['IsApproved'] === 1 ? 'Đang hiện' : 'Đã ẩn' ?>
                          </button>
                        </form>
                      </td>
                      <td>
                        <form method="POST" onsubmit="return confirm('Xóa đánh giá này?');">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="review_delete" />
                          <input type="hidden" name="review_id" value="<?= (int)$rv['ReviewID'] ?>" />
                          <button type="submit" class="btn btn-danger-outline btn-sm">Xóa</button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php endif; ?>
      </main>
    </div>
  </div>

  <script>
    document.getElementById("adminMenuBtn")?.addEventListener("click", function () {
      document.getElementById("adminSidebar")?.classList.toggle("is-open");
    });
  </script>
</body>
</html>
