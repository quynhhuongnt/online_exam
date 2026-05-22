<?php

include '../includes/auth.php';
include '../includes/role_check.php';

requireRole(['admin']);

include '../config/db.php';

if (!isset($_GET['id'])) {

    die("Thiếu ID môn học!");
}

$id = intval($_GET['id']);


// ======================================
// KIỂM TRA MÔN HỌC TỒN TẠI
// ======================================

$check = $conn->query("
SELECT id
FROM subjects
WHERE id = $id
LIMIT 1
");

if ($check->num_rows <= 0) {

    die("Môn học không tồn tại!");
}


// ======================================
// SOFT DELETE
// KHÔNG XÓA CỨNG ĐỂ GIỮ:
// - đề thi
// - lịch sử thi
// - kết quả
// ======================================

$conn->query("
UPDATE subjects
SET deleted = 1
WHERE id = $id
");


// ======================================
// THÔNG BÁO
// ======================================

echo "
<script>

alert('Đã ẩn môn học thành công!');

window.location='subjects.php';

</script>
";

exit();

?>