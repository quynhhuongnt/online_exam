<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['admin']);
include '../config/db.php';
include '../includes/header.php';

if (!isset($_GET['id'])) {
    die("Thiếu ID môn học!");
}

$id = intval($_GET['id']);
$message = "";

$subject_result = $conn->query("SELECT * FROM subjects WHERE id = $id LIMIT 1");

if ($subject_result->num_rows == 0) {
    die("Không tìm thấy môn học!");
}

$subject = $subject_result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject_name = trim($_POST['subject_name']);

    if ($subject_name == "") {
        $message = "<div class='alert alert-danger'>Vui lòng nhập tên môn học!</div>";
    } else {
        $check_sql = "SELECT id FROM subjects 
                      WHERE subject_name = '".$conn->real_escape_string($subject_name)."' 
                      AND id != $id 
                      LIMIT 1";
        $check_result = $conn->query($check_sql);

        if ($check_result->num_rows > 0) {
            $message = "<div class='alert alert-danger'>Tên môn học này đã tồn tại!</div>";
        } else {
            $sql = "UPDATE subjects 
                    SET subject_name = '".$conn->real_escape_string($subject_name)."'
                    WHERE id = $id";

            if ($conn->query($sql)) {
                $message = "<div class='alert alert-success'>Cập nhật môn học thành công!</div>";

                $subject_result = $conn->query("SELECT * FROM subjects WHERE id = $id LIMIT 1");
                $subject = $subject_result->fetch_assoc();
            } else {
                $message = "<div class='alert alert-danger'>Lỗi: ".$conn->error."</div>";
            }
        }
    }
}
?>

<div class="container mt-5">
    <div class="card p-4">
        <h2 class="mb-4">✏️ Sửa môn học</h2>

        <?= $message ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Tên môn học</label>
                <input type="text" name="subject_name" class="form-control" value="<?= htmlspecialchars($subject['subject_name']) ?>" required>
            </div>

            <button type="submit" class="btn btn-warning">Cập nhật môn học</button>
            <a href="subjects.php" class="btn btn-secondary">← Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>