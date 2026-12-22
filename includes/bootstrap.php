<?php
/**
 * 22COFFEE - Shared Bootstrap, DB (Prepared Statements), Auth, CSRF & Helpers
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

date_default_timezone_set('Asia/Ho_Chi_Minh');

const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'coffee_db';

const UPLOAD_DIR_REL = 'uploads/';
const DEFAULT_AVATAR = 'coffeeshopdestop-master/assets/img/user.png';
const SIZE_SURCHARGE = ['S' => -5000, 'M' => 0, 'L' => 10000];
const TOPPINGS = [
    'Trân châu đen' => 7000,
    'Kem muối mặn' => 10000,
    'Thạch cà phê' => 7000,
    'Kem phô mai' => 10000,
];
const ORDER_STATUSES = ['Chờ xác nhận', 'Đang pha chế', 'Đang giao', 'Hoàn thành', 'Đã hủy'];
const CONTACT_STATUSES = ['Mới', 'Đã đọc', 'Đã phản hồi'];

const STORE_ADDRESS = '40 Lê Trực, Yên Bái';
const STORE_MAP_URL = 'https://maps.app.goo.gl/Xy6gVZhDwQmXGEii9';
const STORE_MAP_EMBED = 'https://maps.google.com/maps?q=21.7200785,104.9235836&z=16&output=embed';
const BOOKING_STATUSES = ['Chờ xác nhận', 'Đã giữ bàn', 'Hoàn thành', 'Đã hủy'];

function evaluate_voucher(string $code, int $subtotal, int $shippingFee): array {
    $code = strtoupper(trim($code));
    if ($code === '') {
        return ['ok' => false, 'error' => 'Vui lòng nhập mã giảm giá.'];
    }
    $v = db_query_one(
        "SELECT * FROM vouchers WHERE Code = ? AND Status = 1 LIMIT 1",
        's',
        [$code]
    );
    if (!$v) {
        return ['ok' => false, 'error' => 'Mã giảm giá không tồn tại hoặc đã ngừng áp dụng.'];
    }
    if ((int)$v['UsedCount'] >= (int)$v['UsageLimit']) {
        return ['ok' => false, 'error' => 'Mã giảm giá đã hết lượt sử dụng.'];
    }
    if ($subtotal < (int)$v['MinOrder']) {
        return ['ok' => false, 'error' => 'Đơn tối thiểu ' . money_vnd($v['MinOrder']) . ' để dùng mã ' . $code . '.'];
    }
    $discount = 0;
    if ($v['DiscountType'] === 'percent') {
        $discount = (int)round($subtotal * ((int)$v['DiscountValue'] / 100));
        if (!empty($v['MaxDiscount'])) {
            $discount = min($discount, (int)$v['MaxDiscount']);
        }
    } elseif ($v['DiscountType'] === 'fixed') {
        $discount = min($subtotal, (int)$v['DiscountValue']);
    } elseif ($v['DiscountType'] === 'freeship') {
        $discount = $shippingFee;
    }
    return [
        'ok' => true,
        'voucher' => $v,
        'code' => $v['Code'],
        'discount' => $discount,
        'title' => $v['Title'],
    ];
}

function brand_logo_svg(bool $light = false): string {
    $bg = $light ? '#B08A22' : '#2E2100';
    $ring = $light ? '#FFFCF4' : '#D2B48C';
    $txt = '#FFFCF4';
    return '<svg class="brand-emblem" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
        . '<rect x="1" y="1" width="38" height="38" rx="10" fill="' . $bg . '"/>'
        . '<rect x="4" y="4" width="32" height="32" rx="7" stroke="' . $ring . '" stroke-opacity="0.55" stroke-width="1"/>'
        . '<text x="20" y="25.5" text-anchor="middle" fill="' . $txt . '" font-family="Sen, Arial, sans-serif" font-size="16" font-weight="800" letter-spacing="-0.5">22</text>'
        . '</svg>';
}

function db(): mysqli {
    static $conn = null;
    if ($conn === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

function db_query_all(string $sql, string $types = '', array $params = []): array {
    $stmt = db()->prepare($sql);
    if ($types !== '' && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $rows;
}

function db_query_one(string $sql, string $types = '', array $params = []): ?array {
    $rows = db_query_all($sql, $types, $params);
    return $rows[0] ?? null;
}

function db_execute(string $sql, string $types = '', array $params = []): int {
    $stmt = db()->prepare($sql);
    if ($types !== '' && !empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();
    return $affected;
}

function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function money_vnd($amount): string {
    return number_format((int)$amount, 0, ',', '.') . 'đ';
}

function asset_url(?string $path, string $fallback = 'coffeeshopdestop-master/assets/img/cfden1.jpg'): string {
    $path = trim((string)$path);
    if ($path === '') {
        return $fallback;
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    $clean = ltrim($path, '/');
    if (file_exists(__DIR__ . '/../' . $clean)) {
        return $clean;
    }
    if (strpos($clean, 'assets/img/') === 0) {
        $legacy = 'coffeeshopdestop-master/' . $clean;
        if (file_exists(__DIR__ . '/../' . $legacy)) {
            return $legacy;
        }
    }
    return $fallback;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array {
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function is_logged_in(): bool {
    return !empty($_SESSION['Username']);
}

function current_role(): int {
    return (int)($_SESSION['Role'] ?? 0);
}

function is_admin(): bool {
    return is_logged_in() && in_array(current_role(), [1, 2], true);
}

function is_super_admin(): bool {
    return is_logged_in() && current_role() === 1;
}

function current_user(): ?array {
    if (!is_logged_in()) {
        return null;
    }
    static $cached = null;
    if ($cached === null) {
        $cached = db_query_one(
            "SELECT u.*, t.TypeName
             FROM users u
             LEFT JOIN account_types t ON u.AccountTypeID = t.AccountTypeID
             WHERE u.Username = ?",
            's',
            [$_SESSION['Username']]
        );
    }
    return $cached;
}

function require_login(string $redirect = 'sign.php'): void {
    if (!is_logged_in()) {
        set_flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
        header('Location: ' . $redirect);
        exit;
    }
}

function require_admin(): void {
    if (!is_admin()) {
        set_flash('error', 'Bạn cần đăng nhập bằng tài khoản Quản trị hoặc Nhân viên để truy cập khu vực này.');
        header('Location: sign.php');
        exit;
    }
}

/**
 * Supports both modern password_hash() and legacy SHA-1 hashes.
 * Automatically reports whether the hash should be upgraded.
 */
function verify_user_password(string $plain, string $stored, bool &$needsUpgrade = false): bool {
    $needsUpgrade = false;
    if ($stored === '') {
        return false;
    }
    if (password_get_info($stored)['algo'] !== null && password_get_info($stored)['algo'] !== 0) {
        if (password_verify($plain, $stored)) {
            $needsUpgrade = password_needs_rehash($stored, PASSWORD_DEFAULT);
            return true;
        }
        return false;
    }
    if (strlen($stored) === 40 && ctype_xdigit($stored) && hash_equals(strtolower($stored), sha1($plain))) {
        $needsUpgrade = true;
        return true;
    }
    return false;
}

function handle_image_upload(array $file, string $subDir = 'uploads/', int $maxBytes = 5242880): array {
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Tải ảnh lên thất bại. Vui lòng thử lại.'];
    }
    if ($file['size'] > $maxBytes) {
        return ['ok' => false, 'error' => 'Dung lượng ảnh tối đa là 5MB.'];
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];
    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'error' => 'Chỉ chấp nhận ảnh JPG, PNG, WebP hoặc GIF.'];
    }
    $targetDir = __DIR__ . '/../' . $subDir;
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0775, true);
    }
    $filename = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $dest = $targetDir . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['ok' => false, 'error' => 'Không thể lưu file ảnh lên máy chủ.'];
    }
    return ['ok' => true, 'path' => $subDir . $filename];
}

function cart_items(): array {
    return $_SESSION['cart'] ?? [];
}

function cart_count(): int {
    $total = 0;
    foreach (cart_items() as $item) {
        $total += (int)($item['quantity'] ?? 0);
    }
    return $total;
}

function cart_total(): int {
    $total = 0;
    foreach (cart_items() as $item) {
        $total += (int)($item['price'] ?? 0) * (int)($item['quantity'] ?? 0);
    }
    return $total;
}

function order_status_class(string $status): string {
    return match ($status) {
        'Hoàn thành' => 'badge-success',
        'Đang giao' => 'badge-info',
        'Đang pha chế' => 'badge-warning',
        'Đã hủy' => 'badge-danger',
        default => 'badge-neutral',
    };
}

function contact_status_class(string $status): string {
    return match ($status) {
        'Đã phản hồi' => 'badge-success',
        'Đã đọc' => 'badge-neutral',
        default => 'badge-warning',
    };
}

function current_page(): string {
    return basename($_SERVER['PHP_SELF'] ?? 'index.php');
}
