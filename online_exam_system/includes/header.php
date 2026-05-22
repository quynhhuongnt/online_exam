<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Online Exam System</title>

<!-- GOOGLE FONT -->

<link rel="preconnect"
href="https://fonts.googleapis.com">

<link rel="preconnect"
href="https://fonts.gstatic.com"
crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
rel="stylesheet">

<!-- BOOTSTRAP -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<!-- MAIN CSS -->

<link rel="stylesheet"
href="/online_exam_system/assets/css/style.css">

<style>

:root{

    --bg-dark:#0f172a;
    --bg-dark-2:#111827;

    --primary:#6366f1;
    --primary-2:#7c3aed;

    --text-light:#f8fafc;
    --text-gray:#cbd5e1;

    --border:rgba(255,255,255,.08);

}

/* GLOBAL */

*{
    font-family:'Inter',sans-serif;
}

body{
    background:#f4f7fb;
    overflow-x:hidden;
}

/* NAVBAR */

.main-navbar{

    background:rgba(15,23,42,.78);

    backdrop-filter:blur(16px);

    -webkit-backdrop-filter:blur(16px);

    border-bottom:1px solid var(--border);

    padding:16px 0;

    transition:.3s;
}

/* LOGO */

.navbar-brand{

    font-size:28px;

    font-weight:900;

    color:white !important;

    letter-spacing:.5px;

    display:flex;

    align-items:center;

    gap:10px;
}

.logo-icon{

    width:42px;

    height:42px;

    border-radius:14px;

    background:linear-gradient(
        135deg,
        var(--primary),
        var(--primary-2)
    );

    display:flex;

    align-items:center;

    justify-content:center;

    font-size:20px;

    box-shadow:
    0 8px 20px rgba(99,102,241,.35);
}

.logo-text span{

    background:linear-gradient(
        135deg,
        #818cf8,
        #c084fc
    );

    -webkit-background-clip:text;

    -webkit-text-fill-color:transparent;
}

/* MENU */

.navbar-nav .nav-link{

    color:var(--text-gray) !important;

    font-weight:600;

    margin:0 8px;

    transition:.3s;

    position:relative;

    padding:10px 14px !important;

    border-radius:12px;
}

.navbar-nav .nav-link:hover{

    color:white !important;

    background:rgba(255,255,255,.05);
}

.navbar-nav .nav-link.active{

    color:white !important;

    background:rgba(99,102,241,.18);

    border:1px solid rgba(99,102,241,.25);
}

/* RIGHT */

.user-pill{

    background:rgba(255,255,255,.06);

    border:1px solid rgba(255,255,255,.08);

    color:white;

    padding:10px 18px;

    border-radius:50px;

    font-weight:600;

    display:flex;

    align-items:center;

    gap:8px;

    margin-right:10px;
}

/* BUTTONS */

.btn-nav-login{

    background:rgba(255,255,255,.06);

    border:1px solid rgba(255,255,255,.08);

    color:white !important;

    padding:11px 22px !important;

    border-radius:14px;

    font-weight:700 !important;

    transition:.3s;

    margin-left:10px;
}

.btn-nav-login:hover{

    background:rgba(255,255,255,.12);

    transform:translateY(-2px);

    color:white !important;
}

.btn-nav-register{

    background:linear-gradient(
        135deg,
        var(--primary),
        var(--primary-2)
    );

    color:white !important;

    padding:11px 24px !important;

    border-radius:14px;

    font-weight:700 !important;

    border:none;

    margin-left:10px;

    box-shadow:
    0 10px 24px rgba(99,102,241,.35);

    transition:.3s;
}

.btn-nav-register:hover{

    transform:translateY(-2px);

    box-shadow:
    0 14px 28px rgba(124,58,237,.45);

    color:white !important;
}

.btn-nav-logout{

    background:#ef4444;

    color:white !important;

    padding:11px 22px !important;

    border-radius:14px;

    font-weight:700 !important;

    margin-left:10px;

    transition:.3s;
}

.btn-nav-logout:hover{

    background:#dc2626;

    color:white !important;
}

/* MOBILE */

.navbar-toggler{

    border:none !important;

    box-shadow:none !important;
}

@media(max-width:991px){

    .navbar-collapse{

        background:rgba(15,23,42,.96);

        padding:24px;

        border-radius:24px;

        margin-top:18px;

        border:1px solid rgba(255,255,255,.06);
    }

    .navbar-nav .nav-link{

        margin:6px 0;
    }

    .btn-nav-login,
    .btn-nav-register,
    .btn-nav-logout{

        margin-left:0;

        margin-top:12px;

        display:inline-block;

        text-align:center;
    }

    .user-pill{

        margin-right:0;

        margin-bottom:12px;
    }

}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark main-navbar sticky-top">

<div class="container">

<!-- LOGO -->

<a class="navbar-brand"
href="/online_exam_system/index.php">

    <div class="logo-icon">
        🎓
    </div>

    <div class="logo-text">
        Online <span>Exam</span>
    </div>

</a>

<!-- TOGGLER -->

<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#mainNavbar">

<span class="navbar-toggler-icon"></span>

</button>

<!-- MENU -->

<div class="collapse navbar-collapse"
id="mainNavbar">

<!-- LEFT MENU -->

<ul class="navbar-nav me-auto mb-2 mb-lg-0">

<?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>

<li class="nav-item">
<a class="nav-link"
href="/online_exam_system/admin/dashboard.php">

Dashboard

</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="/online_exam_system/admin/users.php">

Tài khoản

</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="/online_exam_system/admin/subjects.php">

Môn học

</a>
</li>

<?php endif; ?>

<?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'teacher'): ?>

<li class="nav-item">
<a class="nav-link"
href="/online_exam_system/teacher/dashboard.php">

Dashboard

</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="/online_exam_system/teacher/questions.php">

Câu hỏi

</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="/online_exam_system/teacher/create_exam.php">

Đề thi

</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="/online_exam_system/teacher/results.php">

Kết quả

</a>
</li>

<?php endif; ?>

<?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'student'): ?>

<li class="nav-item">
<a class="nav-link"
href="/online_exam_system/student/dashboard.php">

Dashboard

</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="/online_exam_system/student/available_exams.php">

Làm bài

</a>
</li>

<li class="nav-item">
<a class="nav-link"
href="/online_exam_system/student/history.php">

Lịch sử

</a>
</li>

<?php endif; ?>

</ul>

<!-- RIGHT -->

<ul class="navbar-nav align-items-lg-center">

<?php if (isset($_SESSION['user_id'])): ?>

<li class="nav-item">

<div class="user-pill">

👋 <?= htmlspecialchars($_SESSION['full_name']) ?>

</div>

</li>

<li class="nav-item">

<a class="nav-link btn-nav-logout"
href="/online_exam_system/auth/logout.php">

Đăng xuất

</a>

</li>

<?php else: ?>

<li class="nav-item">

<a class="nav-link btn-nav-login"
href="/online_exam_system/auth/login.php">

Đăng nhập

</a>

</li>

<li class="nav-item">

<a class="nav-link btn-nav-register"
href="/online_exam_system/auth/register.php">

Đăng ký

</a>

</li>

<?php endif; ?>

</ul>

</div>

</div>

</nav>

<!-- BOOTSTRAP JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>