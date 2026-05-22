<?php

include '../config/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);

    $stmt = $conn->prepare("
        SELECT id
        FROM users
        WHERE email = ?
    ");

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $token = bin2hex(random_bytes(32));

        $expire = date(
            "Y-m-d H:i:s",
            strtotime("+1 hour")
        );

        $update = $conn->prepare("
            UPDATE users
            SET reset_token = ?,
                reset_expire = ?
            WHERE email = ?
        ");

        $update->bind_param(
            "sss",
            $token,
            $expire,
            $email
        );

        $update->execute();

        $resetLink =
        "http://localhost/online_exam_system/auth/reset_password.php?token=$token";

        // Tạm thời hiện link luôn

        $message = "
        Link đặt lại mật khẩu:<br>
        <a href='$resetLink'>$resetLink</a>
        ";
    }

    else {

        $message = "Email không tồn tại!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>

<meta charset="UTF-8">
<title>Quên mật khẩu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 mx-auto" style="max-width:500px;">

<h3 class="mb-4">
Quên mật khẩu
</h3>

<?php if($message != ""): ?>

<div class="alert alert-info">
<?= $message ?>
</div>

<?php endif; ?>

<form method="POST">

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<button class="btn btn-primary w-100">
Gửi yêu cầu
</button>

</form>

</div>

</div>

</body>
</html>