<?php
require_once __DIR__ . '/includes/bootstrap.php';

$items = cart_items();
if (empty($items)) {
    set_flash('warning', 'Giỏ hàng của bạn đang trống. Hãy chọn món trước khi thanh toán.');
    header('Location: menu.php');
    exit;
}

$subtotal = cart_total();
$shippingFee = $subtotal < 100000 ? 15000 : 0;
$appliedVoucher = null;
$discountAmount = 0;
$voucherCode = null;
if (!empty($_SESSION['voucher_code'])) {
    $vres = evaluate_voucher($_SESSION['voucher_code'], $subtotal, $shippingFee);
    if ($vres['ok']) {
        $appliedVoucher = $vres;
        $voucherCode = $vres['code'];
        $discountAmount = $vres['discount'];
    } else {
        unset($_SESSION['voucher_code']);
    }
}
$grandTotal = max(0, $subtotal + $shippingFee - $discountAmount);

$user = current_user();
$errors = [];
$old = [
    'shipping_name' => $user ? ($user['Fullname'] ?: $user['Username']) : '',
    'shipping_phone' => $user['Phone'] ?? '',
    'pickup_at_store' => false,
    'shipping_city' => 'Yên Bái',
    'shipping_district' => 'TP. Yên Bái',
    'shipping_ward' => '',
    'shipping_address' => '',
    'note' => '',
    'payment_method' => 'COD',
    'payment_code' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = 'Phiên làm việc không hợp lệ, vui lòng tải lại trang.';
    } else {
        $old['shipping_name'] = trim($_POST['shipping_name'] ?? '');
        $rawPhone = trim($_POST['shipping_phone'] ?? '');
        $cleanPhone = preg_replace('/\D/', '', $rawPhone);
        $old['shipping_phone'] = $cleanPhone;
        $old['pickup_at_store'] = isset($_POST['pickup_at_store']);
        $old['shipping_city'] = trim($_POST['shipping_city'] ?? '');
        $old['shipping_district'] = trim($_POST['shipping_district'] ?? '');
        $old['shipping_ward'] = trim($_POST['shipping_ward'] ?? '');
        $old['shipping_address'] = trim($_POST['shipping_address'] ?? '');
        $old['note'] = trim($_POST['note'] ?? '');
        $old['payment_method'] = ($_POST['payment_method'] ?? 'COD') === 'Chuyển khoản' ? 'Chuyển khoản' : 'COD';
        $old['payment_code'] = trim($_POST['payment_code'] ?? '');

        if (mb_strlen($old['shipping_name']) < 2) {
            $errors[] = 'Vui lòng nhập đầy đủ họ tên người nhận (tối thiểu 2 ký tự).';
        }
        if (!preg_match('/^0[35789][0-9]{8}$/', $cleanPhone)) {
            $errors[] = 'Số điện thoại chưa hợp lệ. Vui lòng nhập đúng 10 chữ số Việt Nam (VD: 0395367117).';
        }

        if ($old['pickup_at_store']) {
            $fullAddress = 'Nhận trực tiếp tại quầy 22COFFEE — ' . STORE_ADDRESS;
            $cityVal = 'Yên Bái';
            $distVal = 'TP. Yên Bái';
            $wardVal = '';
            $shippingFee = 0;
            $discountAmount = 0;
            if ($voucherCode) {
                $vres2 = evaluate_voucher($voucherCode, $subtotal, 0);
                $discountAmount = $vres2['ok'] ? $vres2['discount'] : 0;
            }
            $grandTotal = max(0, $subtotal - $discountAmount);
        } else {
            if ($old['shipping_city'] === '') $errors[] = 'Vui lòng chọn Tỉnh / Thành phố.';
            if ($old['shipping_district'] === '') $errors[] = 'Vui lòng chọn Quận / Huyện / Thị xã.';
            if ($old['shipping_ward'] === '') $errors[] = 'Vui lòng chọn Phường / Xã.';
            if (mb_strlen($old['shipping_address']) < 4) $errors[] = 'Vui lòng nhập số nhà, tên đường cụ thể.';

            $cityVal = $old['shipping_city'];
            $distVal = $old['shipping_district'];
            $wardVal = $old['shipping_ward'];
            $fullAddress = $old['shipping_address'] . ', ' . $wardVal . ', ' . $distVal . ', ' . $cityVal;
        }

        $paymentImg = null;
        if ($old['payment_method'] === 'Chuyển khoản' && isset($_FILES['payment_image'])) {
            $upload = handle_image_upload($_FILES['payment_image'], 'uploads/');
            if (!$upload['ok']) {
                $errors[] = $upload['error'];
            } else {
                $paymentImg = $upload['path'];
            }
        }

        if (empty($errors)) {
            $conn = db();
            $conn->begin_transaction();
            try {
                $username = is_logged_in() ? $_SESSION['Username'] : null;
                $stmt = $conn->prepare(
                    "INSERT INTO orders (Username, TotalAmount, Status, ShippingName, ShippingPhone, ShippingAddress, ShippingCity, ShippingDistrict, ShippingWard, Note, PaymentMethod, PaymentCode, PaymentImage, VoucherCode, DiscountAmount)
                     VALUES (?, ?, 'Chờ xác nhận', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param(
                    'sisssssssssssi',
                    $username,
                    $grandTotal,
                    $old['shipping_name'],
                    $cleanPhone,
                    $fullAddress,
                    $cityVal,
                    $distVal,
                    $wardVal,
                    $old['note'],
                    $old['payment_method'],
                    $old['payment_code'],
                    $paymentImg,
                    $voucherCode,
                    $discountAmount
                );
                $stmt->execute();
                $orderId = $stmt->insert_id;
                $stmt->close();

                if ($voucherCode) {
                    db_execute("UPDATE vouchers SET UsedCount = UsedCount + 1 WHERE Code = ?", 's', [$voucherCode]);
                }

                $stmtItem = $conn->prepare(
                    "INSERT INTO order_details (OrderID, ProductID, Quantity, Price, Size, Options)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                $stmtSold = $conn->prepare(
                    "UPDATE products SET SoldCount = SoldCount + ? WHERE ProductID = ?"
                );

                foreach ($items as $item) {
                    $pid = (int)($item['product_id'] ?? 0);
                    $qty = (int)($item['quantity'] ?? 1);
                    $price = (int)($item['price'] ?? 0);
                    $size = $item['size'] ?? 'M';
                    $options = $item['options'] ?? '';
                    $stmtItem->bind_param('iiiiss', $orderId, $pid, $qty, $price, $size, $options);
                    $stmtItem->execute();

                    if ($pid > 0) {
                        $stmtSold->bind_param('ii', $qty, $pid);
                        $stmtSold->execute();
                    }
                }
                $stmtItem->close();
                $stmtSold->close();

                $conn->commit();
                $_SESSION['cart'] = [];
                unset($_SESSION['voucher_code']);
                $_SESSION['last_order_id'] = $orderId;
                set_flash('success', 'Đặt hàng thành công! Mã đơn của bạn là #' . $orderId . '.');
                header('Location: ' . (is_logged_in() ? 'orders.php?created=' . $orderId : 'menu.php'));
                exit;
            } catch (Throwable $ex) {
                $conn->rollback();
                $errors[] = 'Có lỗi khi lưu đơn hàng: ' . $ex->getMessage();
            }
        }
    }
}

$pageTitle = 'Thanh toán — 22COFFEE';
$activePage = 'cart.php';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Trang chủ</a>
      <span>/</span>
      <a href="cart.php">Giỏ hàng</a>
      <span>/</span>
      <span>Thanh toán</span>
    </div>
    <h1>Hoàn tất đơn hàng</h1>
    <p>Chọn khu vực giao hàng chính xác và thanh toán tiện lợi bằng tiền mặt hoặc quét mã QR.</p>
  </div>
</section>

<main class="section">
  <div class="container">
    <?php if (!is_logged_in()): ?>
      <div class="alert alert-info">
        <i class="fa-solid fa-circle-info"></i>
        <span>Bạn đang đặt hàng với tư cách khách. <a href="sign.php" style="font-weight:700; text-decoration:underline;">Đăng nhập</a> để lưu và theo dõi lịch sử đơn hàng dễ dàng hơn!</span>
      </div>
    <?php endif; ?>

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

    <form method="POST" enctype="multipart/form-data" class="checkout-grid" id="checkoutForm">
      <?= csrf_field() ?>

      <div class="card">
        <h2 class="card-title">Thông tin người nhận</h2>
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label" for="shipping_name">Họ tên người nhận *</label>
            <input id="shipping_name" type="text" name="shipping_name" class="form-control" value="<?= e($old['shipping_name']) ?>" autocomplete="name" placeholder="VD: Vũ Trọng Khánh" required />
          </div>
          <div class="form-group">
            <label class="form-label" for="shipping_phone">Số điện thoại (10 số) *</label>
            <input id="shipping_phone" type="tel" name="shipping_phone" class="form-control" value="<?= e($old['shipping_phone']) ?>" autocomplete="tel" inputmode="numeric" maxlength="10" pattern="0[35789][0-9]{8}" placeholder="VD: 0395367117" required />
            <span class="form-hint" id="phoneHint">Nhập đúng 10 số bắt đầu bằng 03, 05, 07, 08 hoặc 09.</span>
          </div>
        </div>

        <label class="payment-method-card mt-3" style="margin-bottom:16px;">
          <input type="checkbox" id="pickup_toggle" name="pickup_at_store" value="1" <?= $old['pickup_at_store'] ? 'checked' : '' ?> />
          <div>
            <strong>Nhận trực tiếp tại quầy 22COFFEE</strong>
            <div class="form-hint">Miễn phí giao hàng — pha xong sau ~10 phút tại TP. Yên Bái.</div>
          </div>
        </label>

        <div class="form-grid" id="deliveryAddressWrap">
          <div class="form-group">
            <label class="form-label" for="shipping_city">Tỉnh / Thành phố *</label>
            <select id="shipping_city" name="shipping_city" class="form-control" data-selected="<?= e($old['shipping_city']) ?>" required>
              <option value="">— Chọn Tỉnh / Thành phố —</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="shipping_district">Quận / Huyện / Thị xã *</label>
            <select id="shipping_district" name="shipping_district" class="form-control" data-selected="<?= e($old['shipping_district']) ?>" required>
              <option value="">— Chọn Quận / Huyện / Thị xã —</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="shipping_ward">Phường / Xã *</label>
            <select id="shipping_ward" name="shipping_ward" class="form-control" data-selected="<?= e($old['shipping_ward']) ?>" required>
              <option value="">— Chọn Phường / Xã —</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="shipping_address">Số nhà, tên đường cụ thể *</label>
            <input id="shipping_address" type="text" name="shipping_address" class="form-control" value="<?= e($old['shipping_address']) ?>" autocomplete="street-address" placeholder="VD: Số 22, đường Điện Biên" required />
          </div>
        </div>

        <div class="form-group mt-3">
          <label class="form-label" for="note">Ghi chú cho barista / shipper</label>
          <textarea id="note" name="note" class="form-control" placeholder="VD: Giao lúc 9h sáng, thêm ống hút giấy..."><?= e($old['note']) ?></textarea>
        </div>

        <h2 class="card-title mt-4">Phương thức thanh toán</h2>
        <label class="payment-method-card">
          <input type="radio" name="payment_method" value="COD" <?= $old['payment_method'] === 'COD' ? 'checked' : '' ?> />
          <div>
            <strong>Thanh toán khi nhận hàng (COD)</strong>
            <div class="form-hint">Trả tiền mặt trực tiếp cho nhân viên giao hàng hoặc tại quầy.</div>
          </div>
        </label>

        <label class="payment-method-card">
          <input type="radio" name="payment_method" value="Chuyển khoản" <?= $old['payment_method'] === 'Chuyển khoản' ? 'checked' : '' ?> />
          <div>
            <strong>Chuyển khoản ngân hàng (Quét mã QR)</strong>
            <div class="form-hint">Nhấn vào mã QR để phóng to, quét trực tiếp và ưu tiên pha chế ngay.</div>
          </div>
        </label>

        <?php
          $qrMemo = '22CF ' . ($old['shipping_phone'] ?: 'SDT');
          $vietQrUrl = 'https://img.vietqr.io/image/BIDV-0395367117-compact2.png?amount=' . (int)$grandTotal
              . '&addInfo=' . rawurlencode($qrMemo)
              . '&accountName=' . rawurlencode('VU TRONG KHANH');
        ?>
        <div class="bank-box" id="bankTransferBox" style="display:none;">
          <div style="display:flex; gap:18px; align-items:center; flex-wrap:wrap;">
            <button type="button" class="qr-click-card" id="openQrModal" title="Nhấn để phóng to mã QR thanh toán">
              <img src="<?= e($vietQrUrl) ?>" onerror="this.onerror=null;this.src='coffeeshopdestop-master/assets/img/ma.jpg';" alt="Mã VietQR chuyển khoản BIDV 22COFFEE" />
              <span class="qr-zoom-hint"><i class="fa-solid fa-magnifying-glass-plus"></i> Nhấn mở QR</span>
            </button>
            <div style="flex:1; min-width:220px;">
              <strong>VietQR tự động (BIDV — 22COFFEE):</strong>
              <div class="mt-1">Số tiền tự điền: <strong style="color:var(--copper); font-size:1.1rem;"><?= money_vnd($grandTotal) ?></strong></div>
              <div>Nội dung CK: <strong id="inlineTransferText"><?= e($qrMemo) ?></strong></div>
              <div class="form-hint mt-1">Quét bằng app ngân hàng bất kỳ — số tiền &amp; nội dung được điền sẵn!</div>
            </div>
          </div>
          <div class="form-grid mt-2">
            <div class="form-group">
              <label class="form-label" for="payment_code">Mã giao dịch (tuỳ chọn)</label>
              <input id="payment_code" type="text" name="payment_code" class="form-control" value="<?= e($old['payment_code']) ?>" placeholder="VD: FT25123456" />
            </div>
            <div class="form-group">
              <label class="form-label" for="payment_image">Ảnh xác nhận chuyển khoản (tuỳ chọn)</label>
              <input id="payment_image" type="file" name="payment_image" class="form-control" accept="image/*" />
            </div>
          </div>
        </div>
      </div>

      <aside class="card">
        <h2 class="card-title">Đơn hàng của bạn</h2>
        <div style="display:grid; gap:12px; margin-bottom:16px;">
          <?php foreach ($items as $item): ?>
            <div style="display:flex; align-items:center; justify-content:space-between; gap:12px;">
              <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                <img src="<?= e(asset_url($item['image'] ?? '')) ?>" alt="<?= e($item['name']) ?>" style="width:48px; height:48px; border-radius:10px; object-fit:cover; border:1px solid var(--border);" />
                <div style="min-width:0;">
                  <div style="font-weight:600; font-size:13.5px;"><?= e($item['name']) ?> × <?= (int)$item['quantity'] ?></div>
                  <div style="font-size:12px; color:var(--muted);">Size <?= e($item['size'] ?? 'M') ?> • <?= e($item['options'] ?? '') ?></div>
                </div>
              </div>
              <strong style="font-size:13.5px; white-space:nowrap;"><?= money_vnd($item['price'] * $item['quantity']) ?></strong>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="summary-row" style="border-top:1px solid var(--border); padding-top:12px;">
          <span>Tạm tính</span>
          <strong><?= money_vnd($subtotal) ?></strong>
        </div>
        <div class="summary-row">
          <span>Phí giao hàng</span>
          <strong><?= $shippingFee > 0 ? money_vnd($shippingFee) : 'Miễn phí' ?></strong>
        </div>
        <?php if ($discountAmount > 0): ?>
          <div class="summary-row" style="color:var(--success);">
            <span>Giảm giá (<?= e($voucherCode) ?>)</span>
            <strong>-<?= money_vnd($discountAmount) ?></strong>
          </div>
        <?php endif; ?>
        <div class="summary-row total">
          <span>Tổng cộng</span>
          <span style="color:var(--copper);"><?= money_vnd($grandTotal) ?></span>
        </div>

        <button type="submit" class="btn btn-copper btn-lg btn-block mt-3">
          <i class="fa-solid fa-check"></i> Xác nhận đặt hàng
        </button>
        <a href="cart.php" class="btn btn-outline btn-block mt-1">← Quay lại giỏ hàng</a>
      </aside>
    </form>
  </div>
</main>

<!-- Clickable QR Lightbox Modal -->
<div class="qr-modal-backdrop" id="qrModal" role="dialog" aria-modal="true" aria-labelledby="qrModalTitle">
  <div class="qr-modal-box">
    <button type="button" class="qr-modal-close" id="closeQrModal" aria-label="Đóng">&times;</button>
    <span class="eyebrow"><i class="fa-solid fa-qrcode"></i> Quét mã thanh toán</span>
    <h2 id="qrModalTitle" style="font-size:1.45rem;">Chuyển khoản 22COFFEE</h2>
    <img src="<?= e($vietQrUrl) ?>" onerror="this.onerror=null;this.src='coffeeshopdestop-master/assets/img/ma.jpg';" alt="Mã VietQR BIDV phóng to" class="qr-modal-img" />

    <div class="qr-detail-box">
      <div><strong>Ngân hàng:</strong> BIDV</div>
      <div><strong>Số tiền:</strong> <strong style="color:var(--copper);"><?= money_vnd($grandTotal) ?></strong></div>
      <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-top:4px; flex-wrap:wrap;">
        <span><strong>Nội dung:</strong> <span id="qrTransferText">22CF <?= e($old['shipping_phone'] ?: 'SDT') ?></span></span>
        <button type="button" class="btn btn-outline btn-sm" id="copyTransferContent" style="padding:4px 12px; font-size:12px;">
          <i class="fa-regular fa-copy"></i> Copy nội dung
        </button>
      </div>
    </div>

    <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
      <a href="coffeeshopdestop-master/assets/img/ma.jpg" download="22COFFEE_QR.jpg" class="btn btn-outline btn-sm">
        <i class="fa-solid fa-download"></i> Tải mã QR
      </a>
      <button type="button" class="btn btn-copper btn-sm" id="qrPaidDone">
        <i class="fa-solid fa-circle-check"></i> Đã chuyển khoản xong
      </button>
    </div>
  </div>
</div>

<script src="assets/js/vn-addresses.js?v=1.0"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
