<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_admin();

$oid = (int)($_GET['id'] ?? 0);
$order = db_query_one("SELECT * FROM orders WHERE OrderID = ?", 'i', [$oid]);
if (!$order) {
    die('Không tìm thấy đơn hàng.');
}

$items = db_query_all(
    "SELECT d.*, p.ProductName
     FROM order_details d
     LEFT JOIN products p ON d.ProductID = p.ProductID
     WHERE d.OrderID = ?",
    'i',
    [$oid]
);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hóa đơn #<?= $oid ?> — 22COFFEE</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #f5efe3;
      color: #2e2100;
      margin: 0;
      padding: 24px;
    }
    .receipt {
      max-width: 420px;
      margin: 0 auto;
      background: #fff;
      border: 1px solid #d8d0c0;
      border-radius: 12px;
      padding: 24px;
    }
    .head { text-align: center; border-bottom: 1.5px dashed #c8beac; padding-bottom: 14px; margin-bottom: 14px; }
    .head h1 { margin: 0; font-size: 22px; letter-spacing: 1px; }
    .head p { margin: 4px 0 0; font-size: 12.5px; color: #5f5b53; }
    .meta { font-size: 13px; line-height: 1.6; margin-bottom: 14px; }
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th, td { padding: 8px 4px; border-bottom: 1px solid #ece6da; text-align: left; vertical-align: top; }
    th.r, td.r { text-align: right; white-space: nowrap; }
    .totals { margin-top: 12px; font-size: 13.5px; }
    .totals div { display: flex; justify-content: space-between; padding: 4px 0; }
    .totals .grand { border-top: 1.5px dashed #c8beac; margin-top: 6px; padding-top: 8px; font-size: 16px; font-weight: 700; }
    .foot { text-align: center; margin-top: 18px; font-size: 12px; color: #6c6558; }
    .actions { text-align: center; margin-top: 16px; display: flex; gap: 8px; justify-content: center; }
    .btn { padding: 9px 18px; border-radius: 8px; border: 1px solid #2e2100; background: #2e2100; color: #fff; cursor: pointer; text-decoration: none; font-size: 13.5px; font-weight: 600; }
    .btn.alt { background: #fff; color: #2e2100; }
    @media print {
      body { background: #fff; padding: 0; }
      .receipt { border: none; border-radius: 0; max-width: 100%; padding: 8px; }
      .actions { display: none; }
    }
  </style>
</head>
<body>
  <div class="receipt">
    <div class="head">
      <h1>22COFFEE</h1>
      <p><?= e(STORE_ADDRESS) ?></p>
      <p>Hotline: 0395 367 117 • 07:00 – 22:30</p>
      <p style="margin-top:8px; font-weight:700; color:#2e2100;">PHIẾU PHA CHẾ &amp; HÓA ĐƠN #<?= $oid ?></p>
    </div>

    <div class="meta">
      <div><strong>Thời gian:</strong> <?= date('d/m/Y H:i', strtotime($order['OrderDate'])) ?></div>
      <div><strong>Khách hàng:</strong> <?= e($order['ShippingName'] ?: ($order['Username'] ?? 'Khách')) ?></div>
      <?php if (!empty($order['ShippingPhone'])): ?>
        <div><strong>SĐT:</strong> <?= e($order['ShippingPhone']) ?></div>
      <?php endif; ?>
      <?php if (!empty($order['ShippingAddress'])): ?>
        <div><strong>Địa chỉ:</strong> <?= e($order['ShippingAddress']) ?></div>
      <?php endif; ?>
      <div><strong>Thanh toán:</strong> <?= e($order['PaymentMethod'] ?? 'COD') ?> (<?= e($order['Status']) ?>)</div>
      <?php if (!empty($order['Note'])): ?>
        <div><strong>Ghi chú:</strong> <?= e($order['Note']) ?></div>
      <?php endif; ?>
    </div>

    <table>
      <thead>
        <tr>
          <th>Món</th>
          <th class="r">SL</th>
          <th class="r">T.Tiền</th>
        </tr>
      </thead>
      <tbody>
        <?php $sub = 0; foreach ($items as $it): $line = (int)$it['Price'] * (int)$it['Quantity']; $sub += $line; ?>
          <tr>
            <td>
              <strong><?= e($it['ProductName'] ?? ('SP #' . $it['ProductID'])) ?></strong>
              <div style="font-size:11.5px; color:#666;">Size <?= e($it['Size'] ?? 'M') ?><?= !empty($it['Options']) ? ' • ' . e($it['Options']) : '' ?></div>
            </td>
            <td class="r"><?= (int)$it['Quantity'] ?></td>
            <td class="r"><?= money_vnd($line) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="totals">
      <div><span>Tạm tính</span><span><?= money_vnd($sub) ?></span></div>
      <?php if ((int)($order['DiscountAmount'] ?? 0) > 0): ?>
        <div><span>Giảm giá (<?= e($order['VoucherCode'] ?? '') ?>)</span><span>-<?= money_vnd($order['DiscountAmount']) ?></span></div>
      <?php endif; ?>
      <?php $ship = max(0, (int)$order['TotalAmount'] - $sub + (int)($order['DiscountAmount'] ?? 0)); ?>
      <div><span>Phí giao hàng</span><span><?= $ship > 0 ? money_vnd($ship) : 'Miễn phí' ?></span></div>
      <div class="grand"><span>TỔNG CỘNG</span><span><?= money_vnd($order['TotalAmount']) ?></span></div>
    </div>

    <div class="foot">
      Cảm ơn quý khách đã ghé 22COFFEE!<br>Chúc bạn một ngày tràn đầy cảm hứng.
    </div>
  </div>

  <div class="actions">
    <button type="button" class="btn" onclick="window.print()">In hóa đơn</button>
    <a href="admin.php?tab=orders&view=<?= $oid ?>" class="btn alt">Quay lại Admin</a>
  </div>
</body>
</html>
