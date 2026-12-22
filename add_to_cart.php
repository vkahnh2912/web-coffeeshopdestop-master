<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: menu.php');
    exit;
}

if (!verify_csrf()) {
    set_flash('error', 'Phiên thao tác không hợp lệ, vui lòng thử lại.');
    header('Location: menu.php');
    exit;
}

$quantity = max(1, min(50, (int)($_POST['quantity'] ?? 1)));
$redirect = $_POST['redirect'] ?? 'cart.php';
if (!in_array($redirect, ['cart.php', 'checkout.php', 'menu.php', 'index.php', 'combo.php'], true)) {
    $redirect = 'cart.php';
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Combo bundle support
if (isset($_POST['combo_code']) && $_POST['combo_code'] !== '') {
    $code = $_POST['combo_code'];
    if ($code === 'morning') {
        $drink = trim($_POST['combo_drink'] ?? 'Cà phê sữa');
        $allowedDrinks = ['Cà phê đen', 'Cà phê sữa', 'Americano', 'Bạc xỉu'];
        if (!in_array($drink, $allowedDrinks, true)) $drink = 'Cà phê sữa';
        $cartKey = 'combo_morning|' . md5($drink);
        $comboName = 'Combo Sáng Tỉnh Táo';
        $comboOptions = '1 Croissant Bơ Pháp + 1 ' . $drink;
        $comboPrice = 59000;
        $comboImg = 'assets/img/gen/croissant.jpg';
        $comboPid = 22;
    } elseif ($code === 'signature_duo') {
        $d1 = trim($_POST['combo_drink_1'] ?? 'Cà phê muối');
        $d2 = trim($_POST['combo_drink_2'] ?? 'Cold Brew Cam Vàng');
        $iceNote = trim($_POST['combo_ice'] ?? 'Đá riêng');
        $cartKey = 'combo_sig|' . md5($d1 . $d2 . $iceNote);
        $comboName = 'Bộ Đôi Signature 22';
        $comboOptions = '1 ' . $d1 . ' + 1 ' . $d2 . ' (' . $iceNote . ')';
        $comboPrice = 85000;
        $comboImg = 'assets/img/gen/coldbrew_orange.jpg';
        $comboPid = 9;
    } else {
        set_flash('error', 'Combo không hợp lệ.');
        header('Location: combo.php');
        exit;
    }

    if (isset($_SESSION['cart'][$cartKey])) {
        $_SESSION['cart'][$cartKey]['quantity'] = min(99, $_SESSION['cart'][$cartKey]['quantity'] + $quantity);
    } else {
        $_SESSION['cart'][$cartKey] = [
            'product_id' => $comboPid,
            'name' => $comboName,
            'price' => $comboPrice,
            'image' => $comboImg,
            'size' => 'M',
            'options' => $comboOptions,
            'quantity' => $quantity,
        ];
    }
    set_flash('success', 'Đã thêm ' . $quantity . ' × ' . $comboName . ' vào giỏ hàng.');
    header('Location: ' . $redirect);
    exit;
}

// Single product support
$productId = (int)($_POST['id'] ?? 0);
$size = strtoupper(trim($_POST['size'] ?? 'M'));
if (!array_key_exists($size, SIZE_SURCHARGE)) {
    $size = 'M';
}
$sugar = trim($_POST['sugar'] ?? '70% đường');
$ice = trim($_POST['ice'] ?? 'Đá vừa');

// Authoritative topping calculation
$selectedToppings = [];
$toppingFee = 0;
if (!empty($_POST['toppings']) && is_array($_POST['toppings'])) {
    foreach ($_POST['toppings'] as $tp) {
        if (isset(TOPPINGS[$tp])) {
            $selectedToppings[] = $tp;
            $toppingFee += TOPPINGS[$tp];
        }
    }
}

$product = db_query_one(
    "SELECT ProductID, ProductName, Price, Image FROM products WHERE ProductID = ? AND Status = 1",
    'i',
    [$productId]
);

if (!$product) {
    set_flash('error', 'Sản phẩm không tồn tại hoặc tạm hết hàng.');
    header('Location: menu.php');
    exit;
}

$unitPrice = max(1000, (int)$product['Price'] + SIZE_SURCHARGE[$size] + $toppingFee);
$options = $sugar . ' • ' . $ice;
if (!empty($selectedToppings)) {
    $options .= ' • Topping: ' . implode(', ', $selectedToppings);
}
$cartKey = $productId . '|' . $size . '|' . md5($options);

if (isset($_SESSION['cart'][$cartKey])) {
    $_SESSION['cart'][$cartKey]['quantity'] = min(99, $_SESSION['cart'][$cartKey]['quantity'] + $quantity);
} else {
    $_SESSION['cart'][$cartKey] = [
        'product_id' => (int)$product['ProductID'],
        'name' => $product['ProductName'],
        'price' => $unitPrice,
        'image' => $product['Image'],
        'size' => $size,
        'options' => $options,
        'quantity' => $quantity,
    ];
}

set_flash('success', 'Đã thêm ' . $quantity . ' × ' . $product['ProductName'] . ' (Size ' . $size . ') vào giỏ hàng.');
header('Location: ' . $redirect);
exit;
