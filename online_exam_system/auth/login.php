<?php
session_start();
include '../config/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("
    SELECT id, full_name, email, password, role, status
    FROM users
    WHERE email = ?
");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        $loginSuccess = false;

        if (password_verify($password, $user['password'])) {
            $loginSuccess = true;
        

            $loginSuccess = true;

            $newHashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $updateStmt->bind_param("si", $newHashedPassword, $user['id']);
            $updateStmt->execute();
        }

    if ($loginSuccess) {

        // CHỜ DUYỆT

        if ($user['status'] == 'pending') {

            $message = "Tài khoản đang chờ admin duyệt!";

        }

        // BỊ KHÓA

        elseif ($user['status'] == 'blocked') {

            $message = "Tài khoản đã bị khóa!";

        }

        // ĐƯỢC PHÉP ĐĂNG NHẬP

        else {

            $_SESSION['user_id'] = $user['id'];

            $_SESSION['full_name'] = $user['full_name'];

            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {

                header("Location: /online_exam_system/admin/dashboard.php");

            }

            elseif ($user['role'] == 'teacher') {

                header("Location: /online_exam_system/teacher/dashboard.php");

            }

            else {

                header("Location: /online_exam_system/student/dashboard.php");

            }

            exit();
        }
    }

        else {
            $message = "Sai email hoặc mật khẩu!";
        }

    } else {
        $message = "Sai email hoặc mật khẩu!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Đăng nhập hệ thống</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    min-height:100vh;
    background:
    linear-gradient(rgba(15,23,42,.85), rgba(15,23,42,.85)),
    url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071&auto=format&fit=crop');
    background-size:cover;
    background-position:center;
    font-family:'Segoe UI', sans-serif;
    overflow-x:hidden;
}

.login-wrapper{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:40px 20px;
}

.login-container{
    width:100%;
    max-width:1200px;
}

.glass-card{
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(12px);
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,0.4);
}

.left-side{
    padding:60px;
    color:white;
}

.logo-box{
    width:80px;
    height:80px;
    border-radius:20px;
    background:linear-gradient(135deg,#4f46e5,#9333ea);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:35px;
    margin-bottom:25px;
}

.main-title{
    font-size:42px;
    font-weight:800;
    line-height:1.2;
}

.main-title span{
    color:#8b5cf6;
}

.sub-text{
    color:#cbd5e1;
    margin-top:20px;
    line-height:1.8;
}

.feature-item{
    margin-top:25px;
    background:rgba(255,255,255,0.05);
    padding:18px;
    border-radius:16px;
    border:1px solid rgba(255,255,255,0.05);
}

.feature-item i{
    color:#8b5cf6;
    margin-right:10px;
}

.right-side{
    background:white;
    padding:60px;
}

.login-title{
    font-size:32px;
    font-weight:700;
}

.login-subtitle{
    color:#64748b;
    margin-top:10px;
}

.form-control{
    height:55px;
    border-radius:14px;
    border:1px solid #e2e8f0;
    padding-left:45px;
}

.input-box{
    position:relative;
}

.input-box i{
    position:absolute;
    top:18px;
    left:15px;
    color:#64748b;
}

.form-control:focus{
    box-shadow:none;
    border-color:#8b5cf6;
}

.login-btn{
    height:55px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#4f46e5,#9333ea);
    color:white;
    font-weight:600;
    transition:0.3s;
}

.login-btn:hover{
    transform:translateY(-2px);
    opacity:0.95;
}

.extra-links a{
    text-decoration:none;
    color:#4f46e5;
    font-weight:600;
}

.alert{
    border-radius:14px;
}

.stats-box{
    display:flex;
    gap:20px;
    margin-top:35px;
}

.stat{
    flex:1;
    text-align:center;
    background:rgba(255,255,255,0.05);
    padding:20px;
    border-radius:16px;
}

.stat h3{
    font-size:28px;
    font-weight:700;
    margin-bottom:5px;
}

@media(max-width:991px){

    .left-side{
        display:none;
    }

    .right-side{
        padding:40px 25px;
    }

    .glass-card{
        border-radius:20px;
    }
}

</style>

</head>

<body>

<div class="login-wrapper">

<div class="login-container">

<div class="glass-card">

<div class="row g-0">

<!-- LEFT -->

<div class="col-lg-6">

<div class="left-side">

<div class="logo-box">
<i class="fa-solid fa-graduation-cap"></i>
</div>

<h1 class="main-title">
Online <span>Exam</span><br>
Management System
</h1>

<p class="sub-text">
Nền tảng hỗ trợ giáo viên giao bài tập, tạo đề thi và học sinh làm bài trực tuyến hiện đại.
</p>

<div class="feature-item">
<i class="fa-solid fa-circle-check"></i>
4+ dạng câu hỏi thông minh
</div>

<div class="feature-item">
<i class="fa-solid fa-clock"></i>
Thi online có đếm thời gian
</div>

<div class="feature-item">
<i class="fa-solid fa-chart-line"></i>
Theo dõi kết quả & lịch sử làm bài
</div>

<div class="stats-box">

<div class="stat">
<h3>100+</h3>
<p>Học sinh</p>
</div>

<div class="stat">
<h3>20+</h3>
<p>Giáo viên</p>
</div>

<div class="stat">
<h3>500+</h3>
<p>Bài thi</p>
</div>

</div>

</div>

</div>

<!-- RIGHT -->

<div class="col-lg-6">

<div class="right-side">

<h2 class="login-title">
Đăng nhập
</h2>

<p class="login-subtitle">
Chào mừng quay trở lại hệ thống
</p>

<?php if($message != ""): ?>

<div class="alert alert-danger mt-4">
<?= $message ?>
</div>

<?php endif; ?>

<form method="POST" class="mt-4">

<div class="mb-4 input-box">

<i class="fa-solid fa-envelope"></i>

<input
type="email"
name="email"
class="form-control"
placeholder="Nhập email"
required>

</div>

<div class="mb-4 input-box">

<i class="fa-solid fa-lock"></i>

<input
type="password"
name="password"
id="password"
class="form-control"
placeholder="Nhập mật khẩu"
required>

</div>

<div class="d-flex justify-content-between mb-4">

<div class="form-check">

<input class="form-check-input" type="checkbox">

<label class="form-check-label">
Ghi nhớ
</label>

</div>

<a href="forgot_password.php">
Quên mật khẩu?
</a>

</div>

<button type="submit" class="login-btn w-100">
Đăng nhập hệ thống
</button>

</form>

<div class="text-center mt-4 extra-links">

<p>
Chưa có tài khoản?
<a href="register.php">Đăng ký</a>
</p>

<a href="/online_exam_system/index.php">
← Quay về trang chủ
</a>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>