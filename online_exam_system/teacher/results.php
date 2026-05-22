<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['teacher']);
include '../config/db.php';
include '../includes/header.php';

$teacher_id = $_SESSION['user_id'];

/**
 * LẤY DANH SÁCH BÀI THI ĐÃ NỘP
 * FIX:
 * dùng LEFT JOIN để bài làm vẫn hiển thị
 * dù đề thi hoặc câu hỏi đã bị xóa
 */
$sql = "
SELECT 
    ea.id AS attempt_id,
    u.full_name AS student_name,

    COALESCE(e.title, '[Đề thi đã bị xóa]') AS exam_title,
    COALESCE(s.subject_name, '[Môn học đã bị xóa]') AS subject_name,

    ea.score,
    ea.correct_count,
    ea.wrong_count,
    ea.submit_time,

    e.teacher_id

FROM exam_attempts ea

JOIN users u 
ON ea.student_id = u.id

LEFT JOIN exams e
ON ea.exam_id = e.id

LEFT JOIN subjects s
ON e.subject_id = s.id

WHERE ea.submit_time IS NOT NULL

AND (
    e.teacher_id = '$teacher_id'
    OR e.id IS NULL
)

ORDER BY ea.id DESC
";

$result = $conn->query($sql);
?>

<div class="container mt-5">

    <div class="card shadow p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="mb-0">
                📊 Kết quả bài thi của học sinh
            </h2>

            <span class="badge bg-primary fs-6">
                <?= $result->num_rows ?> bài làm
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle bg-white">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Học sinh</th>
                        <th>Đề thi</th>
                        <th>Môn học</th>
                        <th>Điểm</th>
                        <th>Đúng</th>
                        <th>Sai</th>
                        <th>Thời gian nộp</th>
                        <th width="140">Chi tiết</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while($row = $result->fetch_assoc()): ?>

                            <?php

                            $score = floatval($row['score']);

                            if ($score >= 8) {
                                $score_color = "success";
                            }
                            elseif ($score >= 5) {
                                $score_color = "warning";
                            }
                            else {
                                $score_color = "danger";
                            }

                            ?>

                            <tr>

                                <td>
                                    <?= $row['attempt_id'] ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($row['student_name']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['exam_title']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row['subject_name']) ?>
                                </td>

                                <td>
                                    <span class="badge bg-<?= $score_color ?> fs-6">
                                        <?= $score ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="text-success fw-bold">
                                        <?= $row['correct_count'] ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="text-danger fw-bold">
                                        <?= $row['wrong_count'] ?>
                                    </span>
                                </td>

                                <td>
                                    <?= date(
                                        "d/m/Y H:i:s",
                                        strtotime($row['submit_time'])
                                    ) ?>
                                </td>

                                <td>

                                    <a href="view_attempt.php?id=<?= $row['attempt_id'] ?>"
                                       class="btn btn-primary btn-sm w-100">

                                        👁 Xem bài làm

                                    </a>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="9"
                                class="text-center text-danger py-4">

                                Chưa có học sinh nào nộp bài.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="mt-4">

            <a href="dashboard.php"
               class="btn btn-secondary">

               ← Quay lại Dashboard

            </a>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>