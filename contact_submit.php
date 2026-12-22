<?php
require_once __DIR__ . '/includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? 'Liên hệ chung');
    $message = trim($_POST['message'] ?? '');

    if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $message !== '') {
        db_execute(
            "INSERT INTO contacts (Name, Email, Phone, Subject, Message, Status) VALUES (?, ?, ?, ?, ?, 'Mới')",
            'sssss',
            [$name, $email, $phone, $subject, $message]
        );
        set_flash('success', 'Cảm ơn ' . $name . '! Tin nhắn của bạn đã được gửi tới 22COFFEE.');
    } else {
        set_flash('error', 'Vui lòng điền đầy đủ thông tin hợp lệ.');
    }
}

header('Location: contact.php');
exit;
