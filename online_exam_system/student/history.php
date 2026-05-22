<?php

include '../includes/auth.php';
include '../includes/role_check.php';

requireRole(['student']);

include '../config/db.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];


// =======================================
// TỔNG BÀI ĐÃ NỘP
// =======================================
$totalDone = 0;

$stmt = $conn->prepare("
SELECT COUNT(*) AS total
FROM exam_attempts
WHERE student_id = ?
AND submit_time IS NOT NULL
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result) {

    $row = $result->fetch_assoc();

    $totalDone = intval($row['total']);
}


// =======================================
// ĐIỂM TRUNG BÌNH
// =======================================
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

if ($result) {

    $data = $result->fetch_assoc();

    $avgScore =
    $data['avg_score']
    ? round($data['avg_score'], 1)
    : 0;
}


// =======================================
// BÀI ĐẠT
// =======================================
$totalPassed = 0;

$stmt = $conn->prepare("
SELECT COUNT(*) AS total
FROM exam_attempts
WHERE student_id = ?
AND score >= 5
AND submit_time IS NOT NULL
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result) {

    $row = $result->fetch_assoc();

    $totalPassed = intval($row['total']);
}


// =======================================
// LỊCH SỬ THI
// =======================================
$stmt = $conn->prepare("

SELECT

ea.id,
ea.exam_id,
ea.score,
ea.correct_count,
ea.wrong_count,
ea.start_time,
ea.submit_time,

e.title,
e.total_questions,

s.subject_name

FROM exam_attempts ea

JOIN exams e
ON ea.exam_id = e.id

JOIN subjects s
ON e.subject_id = s.id

WHERE ea.student_id = ?

ORDER BY ea.id DESC

");

$stmt->bind_param("i", $user_id);

$stmt->execute();

$history = $stmt->get_result();

?>

<div class="container mt-5">

    <!-- HEADER -->
    <div class="mb-4">

        <h2 class="fw-bold">
            📜 Lịch sử thi
        </h2>

        <p class="text-muted">
            Xin chào <?= htmlspecialchars($full_name) ?>
        </p>

    </div>


    <!-- STATS -->
    <div class="row g-4 mb-5">

        <div class="col-md-4">

            <div class="card p-4 shadow rounded-4 text-center">

                <h5>Bài đã nộp</h5>

                <h2>
                    <?= $totalDone ?>
                </h2>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card p-4 shadow rounded-4 text-center">

                <h5>Điểm trung bình</h5>

                <h2>
                    <?= $avgScore ?>
                </h2>

            </div>

        </div>


        <div class="col-md-4">

            <div class="card p-4 shadow rounded-4 text-center">

                <h5>Bài đạt</h5>

                <h2>
                    <?= $totalPassed ?>
                </h2>

            </div>

        </div>

    </div>


    <!-- TABLE -->
    <div class="card p-4 shadow">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h4>
                📚 Danh sách bài thi
            </h4>

            <a href="dashboard.php"
               class="btn btn-secondary">

               ← Dashboard

            </a>

        </div>


        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>

                        <th>Đề thi</th>

                        <th>Môn học</th>

                        <th>Điểm</th>

                        <th>Đúng / Sai</th>

                        <th>Bắt đầu</th>

                        <th>Nộp bài</th>

                        <th>Trạng thái</th>

                        <th width="150">
                            Thao tác
                        </th>

                    </tr>

                </thead>

                <tbody>

                <?php

                if ($history && $history->num_rows > 0):

                while ($row = $history->fetch_assoc()):

                    $score =
                    floatval($row['score']);

                    $isSubmitted =
                    !empty($row['submit_time']);

                    $status =
                    $score >= 5
                    ? "Đạt"
                    : "Chưa đạt";

                    $badge =
                    $score >= 5
                    ? "success"
                    : "danger";

                ?>

                    <tr>

                        <td>

                            <?= $row['id'] ?>

                        </td>

                        <td>

                            <?= htmlspecialchars($row['title']) ?>

                        </td>

                        <td>

                            <?= htmlspecialchars($row['subject_name']) ?>

                        </td>

                        <td>

                            <span class="badge bg-primary">

                                <?= $score ?>

                            </span>

                        </td>

                        <td>

                            <span class="text-success fw-bold">

                                <?= $row['correct_count'] ?>

                            </span>

                            /

                            <span class="text-danger fw-bold">

                                <?= $row['wrong_count'] ?>

                            </span>

                        </td>

                        <td>

                            <?= $row['start_time']
                            ? date(
                                "d/m/Y H:i",
                                strtotime($row['start_time'])
                            )
                            : '-' ?>

                        </td>

                        <td>

                            <?= $row['submit_time']
                            ? date(
                                "d/m/Y H:i",
                                strtotime($row['submit_time'])
                            )
                            : '-' ?>

                        </td>

                        <td>

                            <?php if ($isSubmitted): ?>

                                <span class="badge bg-<?= $badge ?>">

                                    <?= $status ?>

                                </span>

                            <?php else: ?>

                                <span class="badge bg-warning text-dark">

                                    Đang làm

                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <?php if ($isSubmitted): ?>

                                <a
                                    href="result.php?attempt_id=<?= $row['id'] ?>"
                                    class="btn btn-sm btn-primary"
                                >

                                    Xem

                                </a>

                            <?php else: ?>

                                <a
                                    href="take_exam.php?id=<?= $row['exam_id'] ?>"
                                    class="btn btn-sm btn-warning"
                                >

                                    Tiếp tục

                                </a>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php

                endwhile;

                else:

                ?>

                    <tr>

                        <td colspan="9"
                            class="text-center text-muted py-4">

                            Chưa có lịch sử làm bài

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>