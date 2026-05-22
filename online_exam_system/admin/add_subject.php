<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['admin']);
include '../config/db.php';
include '../includes/header.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject_name = trim($_POST['subject_name']);

    if ($subject_name == "") {
        $message = "<div class='alert alert-danger'>Vui lòng nhập tên môn học!</div>";
    } else {
        $check_sql = "SELECT id FROM subjects WHERE subject_name = '".$conn->real_escape_string($subject_name)."' LIMIT 1";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            $message = "<div class='alert alert-danger'>Môn học này đã tồn tại!</div>";
        } else {
            $sql = "INSERT INTO subjects (subject_name)
                    VALUES ('".$conn->real_escape_string($subject_name)."')";

            if ($conn->query($sql)) {
                $message = "<div class='alert alert-success'>Thêm môn học thành công!</div>";
            } else {
                $message = "<div class='alert alert-danger'>Lỗi: ".$conn->error."</div>";
            }
        }
    }
}
?>

<div class="container mt-5">
    <div class="card p-4">
        <h2 class="mb-4">➕ Thêm môn học mới</h2>

        <?= $message ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Tên môn học</label>
                <input type="text" name="subject_name" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Lưu môn học</button>
            <a href="subjects.php" class="btn btn-secondary">← Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>