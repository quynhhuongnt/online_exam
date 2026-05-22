<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['admin']);
include '../config/db.php';
include '../includes/header.php';

if (!isset($_GET['id'])) {
    die("Thiếu ID tài khoản!");
}

$id = intval($_GET['id']);
$message = "";

$user_result = $conn->query("SELECT * FROM users WHERE id = $id LIMIT 1");

if ($user_result->num_rows == 0) {
    die("Không tìm thấy tài khoản!");
}

$user = $user_result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $role = trim($_POST['role']);
    $new_password = trim($_POST['password']);

    if ($full_name == "" || $email == "" || $role == "") {
        $message = "<div class='alert alert-danger'>Vui lòng nhập đầy đủ thông tin!</div>";
    } else {
        $check_email = $conn->query("SELECT id FROM users WHERE email = '".$conn->real_escape_string($email)."' AND id != $id LIMIT 1");

        if ($check_email->num_rows > 0) {
            $message = "<div class='alert alert-danger'>Email đã tồn tại ở tài khoản khác!</div>";
        } else {
            if ($new_password != "") {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                $sql = "UPDATE users 
                        SET full_name = '".$conn->real_escape_string($full_name)."',
                            email = '".$conn->real_escape_string($email)."',
                            role = '".$conn->real_escape_string($role)."',
                            password = '".$conn->real_escape_string($hashed_password)."'
                        WHERE id = $id";
            } else {
                $sql = "UPDATE users 
                        SET full_name = '".$conn->real_escape_string($full_name)."',
                            email = '".$conn->real_escape_string($email)."',
                            role = '".$conn->real_escape_string($role)."'
                        WHERE id = $id";
            }

            if ($conn->query($sql)) {
                $message = "<div class='alert alert-success'>Cập nhật tài khoản thành công!</div>";

                $user_result = $conn->query("SELECT * FROM users WHERE id = $id LIMIT 1");
                $user = $user_result->fetch_assoc();
            } else {
                $message = "<div class='alert alert-danger'>Lỗi: ".$conn->error."</div>";
            }
        }
    }
}
?>

<div class="container mt-5">
    <div class="card p-4">
        <h2 class="mb-4">✏️ Sửa tài khoản</h2>

        <?= $message ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Mật khẩu mới (để trống nếu không đổi)</label>
                <input type="text" name="password" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Vai trò</label>
                <select name="role" class="form-select" required>
                    <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="teacher" <?= $user['role'] == 'teacher' ? 'selected' : '' ?>>Giáo viên</option>
                    <option value="student" <?= $user['role'] == 'student' ? 'selected' : '' ?>>Học sinh</option>
                </select>
            </div>

            <button type="submit" class="btn btn-warning">Cập nhật tài khoản</button>
            <a href="users.php" class="btn btn-secondary">← Quay lại</a>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>