<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "online_exam_db";

// KẾT NỐI
$conn = new mysqli($host, $user, $password, $database);

// CHECK LỖI
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// =========================
// FIX QUAN TRỌNG (THỜI GIAN)
// =========================

// PHP timezone (Việt Nam)
date_default_timezone_set('Asia/Ho_Chi_Minh');

// MySQL timezone đồng bộ
$conn->query("SET time_zone = '+07:00'");

// UTF-8 chuẩn (tránh lỗi tiếng Việt)
$conn->set_charset("utf8mb4");

?>