<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['admin']);
include '../config/db.php';

if (!isset($_GET['id'])) {
    die("Thiếu ID tài khoản!");
}

$id = intval($_GET['id']);
$current_admin_id = $_SESSION['user_id'];

// Không cho admin tự xóa chính mình
if ($id == $current_admin_id) {
    echo "<script>alert('Bạn không thể tự xóa tài khoản admin đang đăng nhập!'); window.location='users.php';</script>";
    exit();
}

// Xóa user
$conn->query("DELETE FROM users WHERE id = $id");

header("Location: users.php");
exit();
?>