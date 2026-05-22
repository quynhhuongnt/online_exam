<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['teacher']);
include '../config/db.php';
include '../includes/header.php';

$teacher_id = $_SESSION['user_id'];
$now = date('Y-m-d H:i:s');

// =========================
// THỐNG KÊ
// =========================

// Tổng câu hỏi
$total_questions = $conn->query("
    SELECT COUNT(*) AS total 
    FROM questions 
    WHERE teacher_id = $teacher_id
")->fetch_assoc()['total'] ?? 0;

// Tổng đề thi
$total_exams = $conn->query("
    SELECT COUNT(*) AS total 
    FROM exams 
    WHERE teacher_id = $teacher_id
")->fetch_assoc()['total'] ?? 0;

// Tổng lượt nộp bài
$total_attempts = $conn->query("
    SELECT COUNT(*) AS total
    FROM exam_attempts ea
    JOIN exams e ON ea.exam_id = e.id
    WHERE e.teacher_id = $teacher_id
      AND ea.submit_time IS NOT NULL
")->fetch_assoc()['total'] ?? 0;

// Điểm trung bình
$avg_score = $conn->query("
    SELECT COALESCE(ROUND(AVG(ea.score),2),0) AS avg_score
    FROM exam_attempts ea
    JOIN exams e ON ea.exam_id = e.id
    WHERE e.teacher_id = $teacher_id
      AND ea.submit_time IS NOT NULL
")->fetch_assoc()['avg_score'] ?? 0;

// Đề thi đang mở
$active_exams = $conn->query("
    SELECT COUNT(*) AS total
    FROM exams
    WHERE teacher_id = $teacher_id
      AND start_time IS NOT NULL
      AND end_time IS NOT NULL
      AND '$now' BETWEEN start_time AND end_time
")->fetch_assoc()['total'] ?? 0;

// =========================
// ĐỀ THI GẦN ĐÂY
// =========================
$recent_exams = $conn->query("
    SELECT e.*, s.subject_name
    FROM exams e
    JOIN subjects s ON e.subject_id = s.id
    WHERE e.teacher_id = $teacher_id
    ORDER BY e.id DESC
    LIMIT 5
");

// =========================
// BÀI NỘP GẦN ĐÂY
// =========================
$recent_attempts = $conn->query("
    SELECT 
        ea.id AS attempt_id,
        ea.score,
        ea.submit_time,
        ea.student_id,
        e.title AS exam_title
    FROM exam_attempts ea
    JOIN exams e ON ea.exam_id = e.id
    WHERE e.teacher_id = $teacher_id
      AND ea.submit_time IS NOT NULL
    ORDER BY ea.id DESC
    LIMIT 5
");
?>

<div class="container mt-5">

    <div class="mb-4">
        <h2 class="fw-bold">👨‍🏫 Dashboard Giáo viên</h2>
        <p class="text-muted">Quản lý hệ thống thi online</p>
    </div>

    <!-- STATS -->
    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <div class="card p-4 shadow rounded-4 text-center">
                <h5>Câu hỏi</h5>
                <h2><?= $total_questions ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 shadow rounded-4 text-center">
                <h5>Đề thi</h5>
                <h2><?= $total_exams ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 shadow rounded-4 text-center">
                <h5>Lượt nộp</h5>
                <h2><?= $total_attempts ?></h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 shadow rounded-4 text-center">
                <h5>Điểm TB</h5>
                <h2><?= $avg_score ?></h2>
            </div>
        </div>

    </div>

    <!-- ĐỀ THI GẦN ĐÂY -->
    <div class="card p-4 shadow mb-4">
        <h4>📋 Đề thi gần đây</h4>

        <table class="table">
            <thead>
                <tr>
                    <th>Tên đề</th>
                    <th>Môn</th>
                    <th>Thời gian</th>
                </tr>
            </thead>
            <tbody>
                <?php while($e = $recent_exams->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($e['title']) ?></td>
                        <td><?= htmlspecialchars($e['subject_name']) ?></td>
                        <td><?= $e['duration'] ?> phút</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- BÀI NỘP GẦN ĐÂY -->
    <div class="card p-4 shadow">
        <h4>📥 Bài nộp gần đây</h4>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Học sinh</th>
                    <th>Đề thi</th>
                    <th>Điểm</th>
                    <th>Thời gian</th>
                </tr>
            </thead>
            <tbody>
                <?php while($a = $recent_attempts->fetch_assoc()): ?>
                    <tr>
                        <td><?= $a['attempt_id'] ?></td>
                        <td><?= $a['student_id'] ?></td>
                        <td><?= htmlspecialchars($a['exam_title']) ?></td>
                        <td><?= $a['score'] ?></td>
                        <td><?= date("d/m/Y H:i", strtotime($a['submit_time'])) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include '../includes/footer.php'; ?>