<?php
include '../config/db.php';

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    if (strlen($full_name) < 3) {

        $message = "Họ tên phải có ít nhất 3 ký tự!";
        $messageType = "danger";
    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Email không hợp lệ!";
        $messageType = "danger";
    }

    elseif (strlen($password) < 6) {

        $message = "Mật khẩu phải có ít nhất 6 ký tự!";
        $messageType = "danger";
    }

    elseif ($password !== $confirm_password) {

        $message = "Mật khẩu xác nhận không khớp!";
        $messageType = "danger";
    }

    else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {

            $message = "Email đã tồn tại!";
            $messageType = "danger";
        }

        else {

            $stmt = $conn->prepare("
                INSERT INTO users(
                    full_name,
                    email,
                    password,
                    role,
                    status
                )
                VALUES (?, ?, ?, ?, 'pending')
            ");

            $stmt->bind_param("ssss",
            $full_name,
            $email,
            $hashedPassword,
            $role);

            if ($stmt->execute()) {

                $message = "Đăng ký thành công! Vui lòng chờ admin duyệt tài khoản.";
                $messageType = "success";
            }

            else {

                $message = "Lỗi hệ thống!";
                $messageType = "danger";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Đăng ký hệ thống</title>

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
    linear-gradient(rgba(15,23,42,.88), rgba(15,23,42,.88)),
    url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=1974&auto=format&fit=crop');
    background-size:cover;
    background-position:center;
    font-family:'Segoe UI', sans-serif;
}

.register-wrapper{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:40px 20px;
}

.glass-card{
    width:100%;
    max-width:1200px;
    background:rgba(255,255,255,0.08);
    border:1px solid rgba(255,255,255,0.1);
    backdrop-filter:blur(12px);
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 20px 50px rgba(0,0,0,.4);
}

.left-side{
    color:white;
    padding:60px;
}

.logo-box{
    width:85px;
    height:85px;
    border-radius:24px;
    background:linear-gradient(135deg,#4f46e5,#9333ea);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:36px;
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
    margin-top:20px;
    color:#cbd5e1;
    line-height:1.8;
}

.feature-box{
    margin-top:25px;
    background:rgba(255,255,255,.05);
    padding:18px;
    border-radius:18px;
}

.feature-box i{
    color:#8b5cf6;
    margin-right:10px;
}

.right-side{
    background:white;
    padding:55px;
}

.register-title{
    font-size:32px;
    font-weight:700;
}

.register-subtitle{
    color:#64748b;
    margin-top:10px;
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

.form-control{
    height:56px;
    border-radius:14px;
    padding-left:45px;
    border:1px solid #e2e8f0;
}

.form-control:focus{
    box-shadow:none;
    border-color:#8b5cf6;
}

.role-select{
    display:flex;
    gap:15px;
}

.role-card{
    flex:1;
    border:2px solid #e2e8f0;
    border-radius:16px;
    padding:18px;
    text-align:center;
    cursor:pointer;
    transition:0.3s;
}

.role-card:hover{
    border-color:#8b5cf6;
    transform:translateY(-3px);
}

.role-card input{
    display:none;
}

.role-card.active{
    border-color:#8b5cf6;
    background:#f5f3ff;
}

.register-btn{
    height:56px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#4f46e5,#9333ea);
    color:white;
    font-weight:700;
    transition:0.3s;
}

.register-btn:hover{
    transform:translateY(-2px);
}

.password-strength{
    height:8px;
    border-radius:10px;
    margin-top:10px;
    background:#e2e8f0;
    overflow:hidden;
}

.strength-bar{
    height:100%;
    width:0%;
    transition:0.3s;
}

.alert{
    border-radius:14px;
}

@media(max-width:991px){

    .left-side{
        display:none;
    }

    .right-side{
        padding:35px 25px;
    }
}

</style>

</head>

<body>

<div class="register-wrapper">

<div class="glass-card">

<div class="row g-0">

<!-- LEFT -->

<div class="col-lg-6">

<div class="left-side">

<div class="logo-box">
<i class="fa-solid fa-user-plus"></i>
</div>

<h1 class="main-title">
Join Our <span>Online Exam</span> Platform
</h1>

<p class="sub-text">
Nền tảng giao bài tập và thi online dành cho học sinh và giáo viên hiện đại.
</p>

<div class="feature-box">
<i class="fa-solid fa-graduation-cap"></i>
Làm bài online mọi lúc mọi nơi
</div>

<div class="feature-box">
<i class="fa-solid fa-book"></i>
Hỗ trợ nhiều dạng câu hỏi
</div>

<div class="feature-box">
<i class="fa-solid fa-chart-column"></i>
Theo dõi điểm số và kết quả
</div>

</div>

</div>

<!-- RIGHT -->

<div class="col-lg-6">

<div class="right-side">

<h2 class="register-title">
Tạo tài khoản
</h2>

<p class="register-subtitle">
Bắt đầu sử dụng hệ thống ngay hôm nay
</p>

<?php if($message != ""): ?>

<div class="alert alert-<?= $messageType ?> mt-4">
<?= $message ?>
</div>

<?php endif; ?>

<form method="POST" class="mt-4">

<div class="mb-4 input-box">

<i class="fa-solid fa-user"></i>

<input
type="text"
name="full_name"
class="form-control"
placeholder="Họ tên đầy đủ"
required>

</div>

<div class="mb-4 input-box">

<i class="fa-solid fa-envelope"></i>

<input
type="email"
name="email"
class="form-control"
placeholder="Email"
required>

</div>

<div class="mb-4 input-box">

<i class="fa-solid fa-lock"></i>

<input
type="password"
name="password"
id="password"
class="form-control"
placeholder="Mật khẩu"
required>

<div class="password-strength">
<div class="strength-bar" id="strengthBar"></div>
</div>

</div>

<div class="mb-4 input-box">

<i class="fa-solid fa-shield-halved"></i>

<input
type="password"
name="confirm_password"
class="form-control"
placeholder="Xác nhận mật khẩu"
required>

</div>

<label class="fw-semibold mb-3">
Chọn vai trò
</label>

<div class="role-select mb-4">

<label class="role-card active">

<input type="radio"
name="role"
value="student"
checked>

<h5>👨‍🎓</h5>
<div>Học sinh</div>

</label>

<label class="role-card">

<input type="radio"
name="role"
value="teacher">

<h5>👨‍🏫</h5>
<div>Giáo viên</div>

</label>

</div>

<button type="submit" class="register-btn w-100">
Đăng ký tài khoản
</button>

</form>

<div class="text-center mt-4">

<p>
Đã có tài khoản?
<a href="login.php" class="fw-bold text-decoration-none">
Đăng nhập
</a>
</p>

<a href="../index.php" class="text-decoration-none">
← Quay về trang chủ
</a>

</div>

</div>

</div>

</div>

</div>

</div>

<script>

const password = document.getElementById("password");
const strengthBar = document.getElementById("strengthBar");

password.addEventListener("input", () => {

    const value = password.value;
    let strength = 0;

    if(value.length >= 6) strength += 25;
    if(/[A-Z]/.test(value)) strength += 25;
    if(/[0-9]/.test(value)) strength += 25;
    if(/[^A-Za-z0-9]/.test(value)) strength += 25;

    strengthBar.style.width = strength + "%";

    if(strength <= 25){
        strengthBar.style.background = "red";
    }

    else if(strength <= 50){
        strengthBar.style.background = "orange";
    }

    else if(strength <= 75){
        strengthBar.style.background = "#eab308";
    }

    else{
        strengthBar.style.background = "green";
    }

});

const roleCards = document.querySelectorAll(".role-card");

roleCards.forEach(card => {

    card.addEventListener("click", () => {

        roleCards.forEach(c => c.classList.remove("active"));

        card.classList.add("active");
    });

});

</script>

</body>
</html>