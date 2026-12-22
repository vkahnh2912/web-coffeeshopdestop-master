<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$username = $_SESSION['Username'];
$orders = db_query_all(
    "SELECT * FROM orders WHERE Username = ? ORDER BY OrderDate DESC, OrderID DESC",
    's',
    [$username]
);

$orderItemsMap = [];
if (!empty($orders)) {
    $ids = array_map(fn($o) => (int)$o['OrderID'], $orders);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('i', count($ids));
    $rows = db_query_all(
        "SELECT d.*, p.ProductName, p.Image
         FROM order_details d
         LEFT JOIN products p ON d.ProductID = p.ProductID
         WHERE d.OrderID IN ($placeholders)",
        $types,
        $ids
    );
    foreach ($rows as $row) {
        $orderItemsMap[(int)$row['OrderID']][] = $row;
    }
}

$pageTitle = 'Đơn hàng của tôi — 22COFFEE';
$activePage = 'orders.php';
require_once __DIR__ . '/includes/header.php';

$flow = ['Chờ xác nhận', 'Đang pha chế', 'Đang giao', 'Hoàn thành'];
?>

<section class="page-banner">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Trang chủ</a>
      <span>/</span>
      <span>Đơn hàng của tôi</span>
    </div>
    <h1>Lịch sử đơn hàng</h1>
    <p>Theo dõi tiến độ pha chế và giao hàng của tất cả đơn bạn đã đặt tại 22COFFEE.</p>
  </div>
</section>

<main class="section">
  <div class="container">
    <?php if (empty($orders)): ?>
      <div class="empty-state">
        <i class="fa-solid fa-receipt"></i>
        <h3>Bạn chưa có đơn hàng nào</h3>
        <p>Chọn ngay một ly cà phê rang mộc để bắt đầu nhé!</p>
        <a href="menu.php" class="btn btn-primary btn-lg">Đặt món ngay</a>
      </div>
    <?php else: ?>
      <?php foreach ($orders as $order):
        $oid = (int)$order['OrderID'];
        $status = $order['Status'] ?? 'Chờ xác nhận';
        $stepIdx = array_search($status, $flow, true);
        $isCancelled = $status === 'Đã hủy';
        $items = $orderItemsMap[$oid] ?? [];
      ?>
        <article class="order-card">
          <div class="order-card-head">
            <div>
              <strong style="font-family:var(--font-heading); font-size:1.1rem;">Đơn hàng #<?= $oid ?></strong>
              <span class="text-muted" style="margin-left:10px; font-size:13px;">
                <i class="fa-regular fa-clock"></i> <?= date('d/m/Y H:i', strtotime($order['OrderDate'])) ?>
              </span>
            </div>
            <div style="display:flex; align-items:center; gap:12px;">
              <span class="badge <?= order_status_class($status) ?>"><?= e($status) ?></span>
              <strong style="font-family:var(--font-heading); font-size:1.15rem; color:var(--copper);">
                <?= money_vnd($order['TotalAmount']) ?>
              </strong>
            </div>
          </div>

          <div class="order-card-body">
            <?php if (!$isCancelled): ?>
              <div class="order-steps">
                <?php foreach ($flow as $idx => $label): ?>
                  <div class="order-step <?= ($stepIdx !== false && $idx <= $stepIdx) ? 'is-done' : '' ?>">
                    <?= ($stepIdx !== false && $idx <= $stepIdx) ? '✓ ' : '' ?><?= e($label) ?>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Món đồ uống</th>
                    <th>Tùy chọn</th>
                    <th>SL</th>
                    <th>Đơn giá</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($items as $it): ?>
                    <tr>
                      <td>
                        <div style="display:flex; align-items:center; gap:10px;">
                          <img src="<?= e(asset_url($it['Image'] ?? '')) ?>" alt="" style="width:42px; height:42px; border-radius:8px; object-fit:cover;" />
                          <strong><?= e($it['ProductName'] ?? ('SP #' . $it['ProductID'])) ?></strong>
                        </div>
                      </td>
                      <td class="text-muted">Size <?= e($it['Size'] ?? 'M') ?><?= !empty($it['Options']) ? ' • ' . e($it['Options']) : '' ?></td>
                      <td><?= (int)$it['Quantity'] ?></td>
                      <td><?= money_vnd($it['Price']) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <div style="display:flex; gap:20px; flex-wrap:wrap; margin-top:14px; font-size:13.5px; color:var(--muted);">
              <?php if (!empty($order['ShippingName'])): ?>
                <span><strong style="color:var(--ink);">Người nhận:</strong> <?= e($order['ShippingName']) ?> (<?= e($order['ShippingPhone'] ?? '') ?>)</span>
              <?php endif; ?>
              <?php if (!empty($order['ShippingAddress'])): ?>
                <span><strong style="color:var(--ink);">Địa chỉ:</strong> <?= e($order['ShippingAddress']) ?></span>
              <?php endif; ?>
              <span><strong style="color:var(--ink);">Thanh toán:</strong> <?= e($order['PaymentMethod'] ?? 'COD') ?></span>
              <?php if (!empty($order['Note'])): ?>
                <span><strong style="color:var(--ink);">Ghi chú:</strong> <?= e($order['Note']) ?></span>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
