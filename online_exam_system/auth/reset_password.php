<?php

include '../config/db.php';

$message = "";

if (!isset($_GET['token'])) {

    die("Token không hợp lệ!");
}

$token = $_GET['token'];

$stmt = $conn->prepare("
    SELECT id, reset_expire
    FROM users
    WHERE reset_token = ?
");

$stmt->bind_param("s", $token);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {

    die("Token không tồn tại!");
}

$user = $result->fetch_assoc();

if (strtotime($user['reset_expire']) < time()) {

    die("Token đã hết hạn!");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $password = $_POST['password'];

    $confirm = $_POST['confirm_password'];

    if ($password != $confirm) {

        $message = "Mật khẩu xác nhận không khớp!";
    }

    else {

        $hashedPassword =
        password_hash($password, PASSWORD_DEFAULT);

        $update = $conn->prepare("
            UPDATE users
            SET password = ?,
                reset_token = NULL,
                reset_expire = NULL
            WHERE id = ?
        ");

        $update->bind_param(
            "si",
            $hashedPassword,
            $user['id']
        );

        $update->execute();

        $message = "Đổi mật khẩu thành công!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>

<meta charset="UTF-8">

<title>Đặt lại mật khẩu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 mx-auto" style="max-width:500px;">

<h3 class="mb-4">
Đặt lại mật khẩu
</h3>

<?php if($message != ""): ?>

<div class="alert alert-info">
<?= $message ?>
</div>

<?php endif; ?>

<form method="POST">

<div class="mb-3">

<label>Mật khẩu mới</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Xác nhận mật khẩu</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

<button class="btn btn-success w-100">
Đổi mật khẩu
</button>

</form>

</div>

</div>

</body>
</html>