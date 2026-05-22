<?php include 'includes/header.php'; ?>

<style>

body{
    background:#f4f7fb;
    font-family:'Segoe UI',sans-serif;
}

/* HERO */

.hero-section{
    position:relative;
    height:92vh;
    overflow:hidden;
}

.hero-slider{
    position:absolute;
    width:100%;
    height:100%;
    top:0;
    left:0;
}

.hero-slider img{
    width:100%;
    height:92vh;
    object-fit:cover;
    position:absolute;
    top:0;
    left:0;
    animation:fade 18s infinite;
    opacity:0;
}

.hero-slider img:nth-child(1){
    animation-delay:0s;
}

.hero-slider img:nth-child(2){
    animation-delay:6s;
}

.hero-slider img:nth-child(3){
    animation-delay:12s;
}

@keyframes fade{

0%{
    opacity:0;
}

10%{
    opacity:1;
}

30%{
    opacity:1;
}

40%{
    opacity:0;
}

100%{
    opacity:0;
}

}

.hero-overlay{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:linear-gradient(
        135deg,
        rgba(63, 83, 129, 0.75),
        rgba(79,70,229,.55)
    );
    z-index:1;
}

.hero-content{
    position:relative;
    z-index:2;
    height:92vh;
    display:flex;
    align-items:center;
}

.hero-text{
    max-width:700px;
    color:white;
}

.hero-badge{
    display:inline-block;
    padding:10px 22px;
    border-radius:50px;
    background:rgba(255,255,255,.15);
    backdrop-filter:blur(10px);
    margin-bottom:25px;
    font-weight:600;
}

.hero-title{
    font-size:68px;
    font-weight:900;
    line-height:1.1;
    margin-bottom:25px;
}

.hero-desc{
    font-size:22px;
    color:#e2e8f0;
    margin-bottom:40px;
}

.hero-btn{
    padding:16px 34px;
    border-radius:18px;
    font-size:18px;
    font-weight:700;
    transition:.3s;
}

.hero-btn:hover{
    transform:translateY(-4px);
}

/* FLOAT CARD */

.float-card{
    position:absolute;
    z-index:3;
    background:white;
    border-radius:24px;
    padding:20px;
    box-shadow:0 10px 40px rgba(0,0,0,.15);
}

.float-1{
    right:100px;
    top:160px;
    width:240px;
}

.float-2{
    right:220px;
    bottom:120px;
    width:220px;
}

.float-card h5{
    font-weight:700;
    margin-bottom:10px;
}

.float-card p{
    color:#64748b;
    margin:0;
}

/* SECTION */

.section{
    padding:100px 0;
}

.section-title{
    font-size:42px;
    font-weight:800;
    color:#0f172a;
    margin-bottom:18px;
}

.section-desc{
    color:#64748b;
    font-size:18px;
}

/* FEATURE */

.feature-card{
    background:white;
    border-radius:28px;
    padding:40px 30px;
    height:100%;
    border:none;
    transition:.3s;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
}

.feature-card:hover{
    transform:translateY(-8px);
}

.feature-icon{
    width:90px;
    height:90px;
    border-radius:24px;
    background:linear-gradient(135deg,#4f46e5,#7c3aed);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:38px;
    margin-bottom:25px;
}

/* INFO */

.info-box{
    background:white;
    border-radius:35px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.06);
}

.info-image{
    width:100%;
    height:100%;
    object-fit:cover;
}

.info-content{
    padding:55px;
}

.info-item{
    background:#f8fafc;
    padding:18px;
    border-radius:18px;
    text-align:center;
    font-weight:600;
}

/* STATS */

.stat-card{
    background:white;
    border-radius:28px;
    padding:40px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,.05);
}

.stat-number{
    font-size:60px;
    font-weight:900;
    color:#4f46e5;
}

/* CTA */

.cta-box{
    background:linear-gradient(135deg,#4f46e5,#7c3aed);
    border-radius:40px;
    padding:80px 40px;
    text-align:center;
    color:white;
}

.cta-box h1{
    font-size:52px;
    font-weight:900;
}

.cta-box p{
    font-size:20px;
    color:#e2e8f0;
}

/* RESPONSIVE */

@media(max-width:991px){

.hero-title{
    font-size:42px;
}

.hero-desc{
    font-size:18px;
}

.float-card{
    display:none;
}

.hero-slider img{
    height:75vh;
}

.hero-section{
    height:75vh;
}

.hero-content{
    height:75vh;
}

.section-title{
    font-size:34px;
}

}

</style>

<!-- HERO -->

<section class="hero-section">

<div class="hero-slider">

<img src="./assets/images/a.jpg">
<img src="./assets/images/b.jpg">
<img src="./assets/images/c.jpg">

</div>

<div class="hero-overlay"></div>

<div class="container hero-content">

<div class="hero-text">

<div class="hero-badge">
🎓 Nền tảng thi online hiện đại
</div>

<h1 class="hero-title">
HỆ THỐNG
THI ONLINE
</h1>

<p class="hero-desc">
Hỗ trợ giáo viên giao bài tập, tạo đề thi và giúp học sinh làm bài trực tuyến với hệ thống chấm điểm tự động thông minh.
</p>

<div class="d-flex flex-wrap gap-3">

<a href="auth/login.php"
class="btn btn-light hero-btn">

🔐 Đăng nhập

</a>

<a href="auth/register.php"
class="btn btn-warning hero-btn">

📝 Đăng ký

</a>

</div>

</div>

</div>

<!-- FLOAT -->

<div class="float-card float-1">

<h5>
📊 Thống kê tự động
</h5>

<p>
Theo dõi điểm số và kết quả học sinh theo thời gian thực.
</p>

</div>

<div class="float-card float-2">

<h5>
🧠 4 dạng câu hỏi
</h5>

<p>
Single Choice, Multiple Choice, Fill Blank và Matching.
</p>

</div>

</section>

<!-- QUESTION TYPES -->

<section class="section">

<div class="container">

<div class="text-center mb-5">

<h2 class="section-title">
🧠 4 Dạng câu hỏi hỗ trợ
</h2>

<p class="section-desc">
Đầy đủ các dạng bài tập hiện đại dành cho học sinh.
</p>

</div>

<div class="row g-4">

<div class="col-lg-3 col-md-6">

<div class="feature-card text-center">

<div class="feature-icon mx-auto">
📘
</div>

<h4 class="fw-bold">
Single Choice
</h4>

<p class="text-muted">
Một đáp án đúng duy nhất.
</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="feature-card text-center">

<div class="feature-icon mx-auto">
☑️
</div>

<h4 class="fw-bold">
Multiple Choice
</h4>

<p class="text-muted">
Cho phép nhiều đáp án đúng.
</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="feature-card text-center">

<div class="feature-icon mx-auto">
✍️
</div>

<h4 class="fw-bold">
Fill in the Blank
</h4>

<p class="text-muted">
Điền trực tiếp đáp án.
</p>

</div>

</div>

<div class="col-lg-3 col-md-6">

<div class="feature-card text-center">

<div class="feature-icon mx-auto">
🔗
</div>

<h4 class="fw-bold">
Matching
</h4>

<p class="text-muted">
Nối đáp án chính xác.
</p>

</div>

</div>

</div>

</div>

</section>

<!-- INFO -->

<section class="section pt-0">

<div class="container">

<div class="info-box">

<div class="row g-0 align-items-center">

<div class="col-lg-6">

<img src="./assets/images/b.jpg"
class="info-image">

</div>

<div class="col-lg-6">

<div class="info-content">

<h2 class="fw-bold mb-4">
🚀 Hệ thống dành cho giáo dục hiện đại
</h2>

<p class="text-muted fs-5 mb-5">
Website hỗ trợ giáo viên tạo đề thi, quản lý học sinh và chấm điểm tự động nhanh chóng.
</p>

<div class="row g-3">

<div class="col-6">
<div class="info-item">
📊 Thống kê kết quả
</div>
</div>

<div class="col-6">
<div class="info-item">
⏰ Đếm ngược thời gian
</div>
</div>

<div class="col-6">
<div class="info-item">
🔐 Bảo mật tài khoản
</div>
</div>

<div class="col-6">
<div class="info-item">
✅ Chấm điểm tự động
</div>
</div>

</div>

</div>

</div>

</div>

</div>

</div>

</section>

<!-- STATS -->

<section class="section pt-0">

<div class="container">

<div class="row g-4">

<div class="col-md-3">

<div class="stat-card">

<div class="stat-number">
4
</div>

<h5>
Loại câu hỏi
</h5>

</div>

</div>

<div class="col-md-3">

<div class="stat-card">

<div class="stat-number">
3
</div>

<h5>
Vai trò hệ thống
</h5>

</div>

</div>

<div class="col-md-3">

<div class="stat-card">

<div class="stat-number">
24/7
</div>

<h5>
Hoạt động liên tục
</h5>

</div>

</div>

<div class="col-md-3">

<div class="stat-card">

<div class="stat-number">
100%
</div>

<h5>
Chấm điểm tự động
</h5>

</div>

</div>

</div>

</div>

</section>

<!-- CTA -->

<section class="section pt-0">

<div class="container">

<div class="cta-box">

<h1 class="mb-4">
🎯 Bắt đầu ngay hôm nay
</h1>

<p class="mb-5">
Trải nghiệm nền tảng thi online hiện đại dành cho giáo viên và học sinh.
</p>

<div class="d-flex justify-content-center gap-3 flex-wrap">

<a href="auth/login.php"
class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold">

Đăng nhập

</a>

<a href="auth/register.php"
class="btn btn-warning btn-lg px-5 py-3 rounded-pill fw-bold">

Đăng ký

</a>

</div>

</div>

</div>

</section>

<?php include 'includes/footer.php'; ?>