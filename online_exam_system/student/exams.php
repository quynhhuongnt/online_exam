<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['student']);
include '../config/db.php';
include '../includes/header.php';

$student_id = $_SESSION['user_id'];

// Lấy giờ từ MySQL để đồng bộ
$timeResult = $conn->query("SELECT NOW() AS now_time");
$timeRow = $timeResult->fetch_assoc();
$current_time = $timeRow['now_time'];

$sql = "SELECT e.*, s.subject_name, u.full_name AS teacher_name,
        CASE 
            WHEN e.start_time <= '$current_time' AND e.end_time >= '$current_time' THEN 'Đang mở'
            WHEN e.start_time > '$current_time' THEN 'Chưa mở'
            ELSE 'Đã đóng'
        END AS exam_status
        FROM exams e
        JOIN subjects s ON e.subject_id = s.id
        JOIN users u ON e.teacher_id = u.id
        ORDER BY e.id DESC";

$result = $conn->query($sql);
?>

<div class="container mt-5">
    <div class="card p-4">
        <h2 class="mb-4">Danh sách bài thi</h2>

        <table class="table table-bordered table-hover bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tên đề thi</th>
                    <th>Môn học</th>
                    <th>Giáo viên</th>
                    <th>Thời gian</th>
                    <th>Số câu</th>
                    <th>Trạng thái</th>
                    <th>Làm bài</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($exam = $result->fetch_assoc()): ?>
                        <?php
                        $exam_id = $exam['id'];

                        // Kiểm tra học sinh đã nộp bài chưa
                        $check_sql = "SELECT id FROM exam_attempts 
                                      WHERE exam_id = $exam_id 
                                      AND student_id = $student_id 
                                      AND submit_time IS NOT NULL
                                      LIMIT 1";
                        $check_result = $conn->query($check_sql);
                        $done = ($check_result->num_rows > 0);
                        ?>
                        <tr>
                            <td><?= $exam['id'] ?></td>
                            <td><?= htmlspecialchars($exam['title']) ?></td>
                            <td><?= $exam['subject_name'] ?></td>
                            <td><?= $exam['teacher_name'] ?></td>
                            <td><?= $exam['duration'] ?> phút</td>
                            <td><?= $exam['total_questions'] ?></td>
                            <td>
                                <?php if ($exam['exam_status'] == 'Đang mở'): ?>
                                    <span class="badge bg-success"><?= $exam['exam_status'] ?></span>
                                <?php elseif ($exam['exam_status'] == 'Chưa mở'): ?>
                                    <span class="badge bg-warning text-dark"><?= $exam['exam_status'] ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger"><?= $exam['exam_status'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($done): ?>
                                    <span class="badge bg-secondary">Đã hoàn thành</span>
                                <?php elseif ($exam['exam_status'] == 'Đang mở'): ?>
                                    <a href="take_exam.php?id=<?= $exam['id'] ?>" class="btn btn-primary btn-sm">
                                        Bắt đầu làm bài
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-sm" disabled>Không khả dụng</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-danger">Hiện chưa có đề thi nào.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="dashboard.php" class="btn btn-secondary">← Quay lại Dashboard</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>