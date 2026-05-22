<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['admin']);
include '../config/db.php';
include '../includes/header.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if ($full_name == "" || $email == "" || $password == "" || $role == "") {
        $message = "<div class='alert alert-danger'>Vui lòng nhập đầy đủ thông tin!</div>";
    } else {
        $check_email = $conn->query("SELECT id FROM users WHERE email = '".$conn->real_escape_string($email)."' LIMIT 1");

        if ($check_email->num_rows > 0) {
            $message = "<div class='alert alert-danger'>Email đã tồn tại!</div>";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (full_name, email, password, role)
                    VALUES (
                        '".$conn->real_escape_string($full_name)."',
                        '".$conn->real_escape_string($email)."',
                        '".$conn->real_escape_string($hashed_password)."',
                        '".$conn->real_escape_string($role)."'
                    )";

            if ($conn->query($sql)) {
                $message = "<div class='alert alert-success'>Thêm tài khoản thành công!</div>";
            } else {
                $message = "<div class='alert alert-danger'>Lỗi: ".$conn->error."</div>";
            }
        }
    }
}
?>

<div class="container mt-5">
    <div class="card p-4">
        <h2 class="mb-4">➕ Thêm tài khoản mới</h2>

        <?= $message ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Mật khẩu</label>
                <input type="text" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Vai trò</label>
                <select name="role" class="form-select" required>
                    <option value="">-- Chọn vai trò --</option>
                    <option value="teacher">Giáo viên</option>
                    <option value="student">Học sinh</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Lưu tài khoản</button>
            <a href="users.php" class="btn btn-secondary">← Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>