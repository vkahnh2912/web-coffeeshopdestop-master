<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!verify_csrf()) {
        set_flash('error', 'Phiên thao tác không hợp lệ.');
    } elseif ($_POST['action'] === 'update' && isset($_POST['quantities']) && is_array($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $key => $qty) {
            if (isset($_SESSION['cart'][$key])) {
                $q = (int)$qty;
                if ($q <= 0) {
                    unset($_SESSION['cart'][$key]);
                } else {
                    $_SESSION['cart'][$key]['quantity'] = min(99, $q);
                }
            }
        }
        set_flash('success', 'Đã cập nhật giỏ hàng.');
    } elseif ($_POST['action'] === 'remove' && isset($_POST['key'])) {
        unset($_SESSION['cart'][$_POST['key']]);
        set_flash('success', 'Đã xóa món khỏi giỏ hàng.');
    } elseif ($_POST['action'] === 'clear') {
        $_SESSION['cart'] = [];
        unset($_SESSION['voucher_code']);
        set_flash('success', 'Đã làm trống giỏ hàng.');
    } elseif ($_POST['action'] === 'apply_voucher') {
        $subtotalNow = cart_total();
        $shipNow = ($subtotalNow > 0 && $subtotalNow < 100000) ? 15000 : 0;
        $res = evaluate_voucher($_POST['voucher_code'] ?? '', $subtotalNow, $shipNow);
        if ($res['ok']) {
            $_SESSION['voucher_code'] = $res['code'];
            set_flash('success', 'Áp dụng mã ' . $res['code'] . ' thành công: -' . money_vnd($res['discount']));
        } else {
            unset($_SESSION['voucher_code']);
            set_flash('error', $res['error']);
        }
    } elseif ($_POST['action'] === 'remove_voucher') {
        unset($_SESSION['voucher_code']);
        set_flash('success', 'Đã gỡ mã giảm giá.');
    }
    header('Location: cart.php');
    exit;
}

$pageTitle = 'Giỏ hàng — 22COFFEE';
$activePage = 'cart.php';
require_once __DIR__ . '/includes/header.php';

$items = cart_items();
$subtotal = cart_total();
$shippingFee = ($subtotal > 0 && $subtotal < 100000) ? 15000 : 0;
$appliedVoucher = null;
$discountAmount = 0;

if (!empty($_SESSION['voucher_code']) && $subtotal > 0) {
    $res = evaluate_voucher($_SESSION['voucher_code'], $subtotal, $shippingFee);
    if ($res['ok']) {
        $appliedVoucher = $res;
        $discountAmount = $res['discount'];
    } else {
        unset($_SESSION['voucher_code']);
    }
}

$grandTotal = max(0, $subtotal + $shippingFee - $discountAmount);
$availableVouchers = db_query_all("SELECT Code, Title FROM vouchers WHERE Status = 1 ORDER BY VoucherID ASC LIMIT 4");
?>

<section class="page-banner">
  <div class="container page-banner-inner">
    <div>
      <div class="breadcrumb">
        <a href="index.php">Trang chủ</a>
        <span>/</span>
        <span>Giỏ hàng</span>
      </div>
      <h1>Giỏ hàng của bạn</h1>
      <p>Kiểm tra đồ uống, áp dụng mã giảm giá trước khi chuyển sang bước thanh toán.</p>
    </div>
    <div class="banner-meta">
      <div class="banner-chip"><strong><?= cart_count() ?> món</strong> Trong giỏ</div>
      <div class="banner-chip"><strong>100.000đ+</strong> Miễn phí ship</div>
    </div>
  </div>
</section>

<main class="section">
  <div class="container">
    <?php if (empty($items)): ?>
      <div class="empty-state">
        <i class="fa-solid fa-bag-shopping"></i>
        <h3>Giỏ hàng đang trống</h3>
        <p>Khám phá thực đơn cà phê rang mộc và thêm món yêu thích của bạn nhé!</p>
        <a href="menu.php" class="btn btn-primary btn-lg"><i class="fa-solid fa-mug-saucer"></i> Khám phá thực đơn</a>
      </div>
    <?php else: ?>
      <div class="checkout-grid">
        <div class="card">
          <div class="section-head" style="margin-bottom:16px;">
            <h2 class="card-title" style="margin:0;">Sản phẩm (<?= cart_count() ?>)</h2>
            <form method="POST" onsubmit="return confirm('Làm trống toàn bộ giỏ hàng?');">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="clear" />
              <button type="submit" class="btn btn-danger-outline btn-sm">Xóa tất cả</button>
            </form>
          </div>

          <form method="POST" id="cartUpdateForm">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update" />
            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Đồ uống</th>
                    <th>Đơn giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($items as $key => $item): ?>
                    <tr>
                      <td>
                        <div style="display:flex; align-items:center; gap:12px;">
                          <img src="<?= e(asset_url($item['image'] ?? '')) ?>" alt="<?= e($item['name']) ?>" class="cart-thumb" />
                          <div>
                            <a href="product.php?id=<?= (int)($item['product_id'] ?? 0) ?>" style="font-weight:600; color:var(--ink);">
                              <?= e($item['name']) ?>
                            </a>
                            <div style="font-size:12.5px; color:var(--muted);">
                              Size <?= e($item['size'] ?? 'M') ?> • <?= e($item['options'] ?? '') ?>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td style="white-space:nowrap;"><?= money_vnd($item['price']) ?></td>
                      <td>
                        <div class="qty-stepper">
                          <button type="button" data-qty-step="-1">−</button>
                          <input type="number" name="quantities[<?= e($key) ?>]" value="<?= (int)$item['quantity'] ?>" min="1" max="99" />
                          <button type="button" data-qty-step="1">+</button>
                        </div>
                      </td>
                      <td style="font-weight:700; white-space:nowrap;">
                        <?= money_vnd($item['price'] * $item['quantity']) ?>
                      </td>
                      <td>
                        <button type="submit" form="remove-<?= md5($key) ?>" class="icon-btn" title="Xóa món" aria-label="Xóa món">
                          <i class="fa-regular fa-trash-can" style="color:var(--danger);"></i>
                        </button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-top:20px;">
              <a href="menu.php" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Chọn thêm món</a>
              <button type="submit" class="btn btn-primary"><i class="fa-solid fa-rotate"></i> Cập nhật giỏ hàng</button>
            </div>
          </form>

          <?php foreach ($items as $key => $item): ?>
            <form method="POST" id="remove-<?= md5($key) ?>" style="display:none;">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="remove" />
              <input type="hidden" name="key" value="<?= e($key) ?>" />
            </form>
          <?php endforeach; ?>
        </div>

        <aside class="card">
          <h2 class="card-title">Mã giảm giá &amp; Tóm tắt</h2>

          <?php if ($appliedVoucher): ?>
            <div class="alert alert-success" style="justify-content:space-between; align-items:center; margin-bottom:14px;">
              <div>
                <strong><i class="fa-solid fa-ticket"></i> <?= e($appliedVoucher['code']) ?></strong>
                <div style="font-size:12px;"><?= e($appliedVoucher['title']) ?></div>
              </div>
              <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="remove_voucher" />
                <button type="submit" class="btn btn-outline btn-sm" style="padding:4px 10px;">Gỡ</button>
              </form>
            </div>
          <?php else: ?>
            <form method="POST" style="display:flex; gap:8px; margin-bottom:12px;">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="apply_voucher" />
              <input type="text" name="voucher_code" class="form-control" placeholder="Nhập mã (VD: 22NEW10)" style="text-transform:uppercase;" />
              <button type="submit" class="btn btn-primary btn-sm">Áp dụng</button>
            </form>
            <?php if (!empty($availableVouchers)): ?>
              <div style="display:flex; gap:6px; flex-wrap:wrap; margin-bottom:14px;">
                <?php foreach ($availableVouchers as $av): ?>
                  <form method="POST" style="margin:0;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="apply_voucher" />
                    <input type="hidden" name="voucher_code" value="<?= e($av['Code']) ?>" />
                    <button type="submit" class="badge badge-gold" style="border:1px dashed var(--gold); cursor:pointer;" title="<?= e($av['Title']) ?>">
                      <?= e($av['Code']) ?>
                    </button>
                  </form>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          <?php endif; ?>

          <div class="summary-row">
            <span>Tạm tính</span>
            <strong><?= money_vnd($subtotal) ?></strong>
          </div>
          <div class="summary-row">
            <span>Phí giao hàng</span>
            <strong><?= $shippingFee > 0 ? money_vnd($shippingFee) : 'Miễn phí' ?></strong>
          </div>
          <?php if ($discountAmount > 0): ?>
            <div class="summary-row" style="color:var(--success);">
              <span>Giảm giá (<?= e($appliedVoucher['code']) ?>)</span>
              <strong>-<?= money_vnd($discountAmount) ?></strong>
            </div>
          <?php endif; ?>
          <?php if ($shippingFee > 0): ?>
            <p class="form-hint" style="margin-bottom:8px;">Mua thêm <?= money_vnd(100000 - $subtotal) ?> để được miễn phí giao hàng.</p>
          <?php endif; ?>
          <div class="summary-row total">
            <span>Tổng thanh toán</span>
            <span style="color:var(--copper);"><?= money_vnd($grandTotal) ?></span>
          </div>
          <a href="checkout.php" class="btn btn-copper btn-lg btn-block mt-3">
            Tiến hành đặt hàng <i class="fa-solid fa-arrow-right"></i>
          </a>
          <p class="form-hint mt-2" style="text-align:center;">
            Hỗ trợ tiền mặt (COD) &amp; VietQR động
          </p>
        </aside>
      </div>
    <?php endif; ?>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
