<?php

include '../includes/auth.php';
include '../includes/role_check.php';

requireRole(['student']);

include '../config/db.php';
include '../includes/header.php';

$user_id   = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];

// ========================
// TỔNG BÀI THI ĐÃ LÀM
// ========================

$totalExams = 0;

$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM exam_attempts
    WHERE student_id = ?
    AND submit_time IS NOT NULL
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

if($result){
    $totalExams = $result->fetch_assoc()['total'];
}

// ========================
// ĐIỂM TRUNG BÌNH
// ========================

$avgScore = 0;

$stmt = $conn->prepare("
    SELECT AVG(score) AS avg_score
    FROM exam_attempts
    WHERE student_id = ?
    AND submit_time IS NOT NULL
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

if($result){

    $data = $result->fetch_assoc();

    $avgScore = $data['avg_score']
        ? round($data['avg_score'], 1)
        : 0;
}

// ========================
// TỔNG ĐỀ THI
// ========================

$availableExams = $conn->query("
    SELECT COUNT(*) AS total
    FROM exams
    WHERE deleted = 0
")->fetch_assoc()['total'] ?? 0;

// ========================
// ĐỀ THI MỚI NHẤT
// ========================

$latestExams = $conn->query("
    SELECT
        e.id,
        e.title,
        e.duration,
        s.subject_name

    FROM exams e

    JOIN subjects s
        ON e.subject_id = s.id

    WHERE e.deleted = 0

    ORDER BY e.id DESC

    LIMIT 5
");

// ========================
// LỊCH SỬ THI
// ========================

$stmt = $conn->prepare("
    SELECT
        ea.id,
        ea.score,
        ea.submit_time,

        COALESCE(
            ea.exam_title_snapshot,
            e.title
        ) AS exam_title,

        COALESCE(
            ea.subject_snapshot,
            s.subject_name
        ) AS subject_name

    FROM exam_attempts ea

    LEFT JOIN exams e
        ON ea.exam_id = e.id

    LEFT JOIN subjects s
        ON e.subject_id = s.id

    WHERE ea.student_id = ?
    AND ea.submit_time IS NOT NULL

    ORDER BY ea.id DESC

    LIMIT 5
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$recentHistory = $stmt->get_result();

?>

<div class="container mt-5">

    <!-- HEADER -->
    <div class="mb-4">
        <h2 class="fw-bold">
            🎓 Dashboard Học sinh
        </h2>

        <p class="text-muted">
            Xin chào <?= htmlspecialchars($full_name) ?>,
            chúc bạn học tập hiệu quả 🚀
        </p>
    </div>

    <!-- STATS -->
    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="card p-4 shadow rounded-4 text-center">

                <h5>📄 Bài thi đã làm</h5>

                <h2>
                    <?= $totalExams ?>
                </h2>

            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 shadow rounded-4 text-center">

                <h5>📊 Điểm trung bình</h5>

                <h2>
                    <?= $avgScore ?>
                </h2>

            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 shadow rounded-4 text-center">

                <h5>📝 Đề thi hiện có</h5>

                <h2>
                    <?= $availableExams ?>
                </h2>

            </div>
        </div>

    </div>

    <!-- MENU -->
    <div class="mb-4">

        <a href="available_exams.php" class="btn btn-primary me-2">
            📝 Làm bài
        </a>

        <a href="history.php" class="btn btn-success me-2">
            📜 Lịch sử thi
        </a>

        <a href="../auth/logout.php" class="btn btn-danger">
            🚪 Đăng xuất
        </a>

    </div>

    <!-- ĐỀ THI MỚI -->
    <div class="card p-4 shadow mb-4">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h4>
                📚 Đề thi mới nhất
            </h4>

            <a href="available_exams.php"
               class="btn btn-outline-primary btn-sm">

                Xem tất cả

            </a>

        </div>

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th>ID</th>
                    <th>Tên đề</th>
                    <th>Môn học</th>
                    <th>Thời gian</th>
                </tr>

            </thead>

            <tbody>

            <?php if($latestExams && $latestExams->num_rows > 0): ?>

                <?php while($exam = $latestExams->fetch_assoc()): ?>

                    <tr>

                        <td>
                            <?= $exam['id'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($exam['title']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($exam['subject_name']) ?>
                        </td>

                        <td>
                            <?= $exam['duration'] ?> phút
                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>

                    <td colspan="4" class="text-center text-danger">

                        Chưa có đề thi nào

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

    <!-- LỊCH SỬ THI -->
    <div class="card p-4 shadow">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h4>
                📜 Lịch sử thi gần đây
            </h4>

            <a href="history.php"
               class="btn btn-outline-success btn-sm">

                Xem tất cả

            </a>

        </div>

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th>ID</th>
                    <th>Đề thi</th>
                    <th>Môn học</th>
                    <th>Điểm</th>
                    <th>Nộp lúc</th>
                </tr>

            </thead>

            <tbody>

            <?php if($recentHistory && $recentHistory->num_rows > 0): ?>

                <?php while($row = $recentHistory->fetch_assoc()): ?>

                    <tr>

                        <td>
                            <?= $row['id'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['exam_title']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['subject_name']) ?>
                        </td>

                        <td>

                            <span class="badge bg-success fs-6">

                                <?= $row['score'] ?>

                            </span>

                        </td>

                        <td>

                            <?= date(
                                "d/m/Y H:i",
                                strtotime($row['submit_time'])
                            ) ?>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>

                    <td colspan="5" class="text-center text-danger">

                        Chưa có lịch sử thi

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php include '../includes/footer.php'; ?>