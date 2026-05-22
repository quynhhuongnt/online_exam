<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['admin']);
include '../config/db.php';
include '../includes/header.php';

// =========================
// THỐNG KÊ HỆ THỐNG
// =========================
$total_users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$total_teachers = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'teacher'")->fetch_assoc()['total'];
$total_students = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'student'")->fetch_assoc()['total'];
$total_subjects = $conn->query("SELECT COUNT(*) AS total FROM subjects")->fetch_assoc()['total'];
$total_exams = $conn->query("SELECT COUNT(*) AS total FROM exams")->fetch_assoc()['total'];
$total_attempts = $conn->query("SELECT COUNT(*) AS total FROM exam_attempts WHERE submit_time IS NOT NULL")->fetch_assoc()['total'];

// =========================
// NGƯỜI DÙNG MỚI NHẤT
// =========================
$latest_users_sql = "SELECT * FROM users ORDER BY id DESC LIMIT 5";
$latest_users = $conn->query($latest_users_sql);

// =========================
// ĐỀ THI MỚI NHẤT
// =========================
$latest_exams_sql = "
    SELECT e.*, s.subject_name
    FROM exams e
    JOIN subjects s ON e.subject_id = s.id
    ORDER BY e.id DESC
    LIMIT 5
";
$latest_exams = $conn->query($latest_exams_sql);
?>

<div class="container mt-5">
    <h2 class="mb-4 fw-bold">👑 Bảng điều khiển Admin</h2>

    <!-- THỐNG KÊ -->
    <div class="row g-4 mb-4">
        <div class="col-md-4 col-lg-2">
            <div class="card text-center shadow border-0 rounded-4 p-4 h-100">
                <h5>👥</h5>
                <h3 class="text-primary"><?= $total_users ?></h3>
                <p class="text-muted mb-0">Tổng tài khoản</p>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card text-center shadow border-0 rounded-4 p-4 h-100">
                <h5>👨‍🏫</h5>
                <h3 class="text-success"><?= $total_teachers ?></h3>
                <p class="text-muted mb-0">Giáo viên</p>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card text-center shadow border-0 rounded-4 p-4 h-100">
                <h5>👨‍🎓</h5>
                <h3 class="text-danger"><?= $total_students ?></h3>
                <p class="text-muted mb-0">Học sinh</p>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card text-center shadow border-0 rounded-4 p-4 h-100">
                <h5>📚</h5>
                <h3 class="text-warning"><?= $total_subjects ?></h3>
                <p class="text-muted mb-0">Môn học</p>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card text-center shadow border-0 rounded-4 p-4 h-100">
                <h5>📝</h5>
                <h3 class="text-info"><?= $total_exams ?></h3>
                <p class="text-muted mb-0">Đề thi</p>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card text-center shadow border-0 rounded-4 p-4 h-100">
                <h5>📊</h5>
                <h3 class="text-dark"><?= $total_attempts ?></h3>
                <p class="text-muted mb-0">Lượt nộp bài</p>
            </div>
        </div>
    </div>

    <!-- QUICK ACTION -->
    <div class="card shadow border-0 rounded-4 p-4 mb-4">
        <h4 class="mb-3">⚡ Chức năng nhanh</h4>
        <div class="d-flex flex-wrap gap-3">
            <a href="users.php" class="btn btn-primary px-4">👥 Quản lý tài khoản</a>
            <a href="subjects.php" class="btn btn-success px-4">📚 Quản lý môn học</a>
            <a href="../teacher/create_exam.php" class="btn btn-warning px-4">📝 Xem đề thi</a>
            <a href="../teacher/results.php" class="btn btn-danger px-4">📊 Xem kết quả</a>
        </div>
    </div>

    <div class="row g-4">
        <!-- NGƯỜI DÙNG MỚI -->
        <div class="col-lg-6">
            <div class="card shadow border-0 rounded-4 p-4 h-100">
                <h4 class="mb-3">🆕 Người dùng mới nhất</h4>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Họ tên</th>
                                <th>Email</th>
                                <th>Vai trò</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($latest_users && $latest_users->num_rows > 0): ?>
                                <?php while($user = $latest_users->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $user['id'] ?></td>
                                        <td><?= htmlspecialchars($user['full_name']) ?></td>
                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                        <td>
                                            <?php if ($user['role'] == 'admin'): ?>
                                                <span class="badge bg-dark">Admin</span>
                                            <?php elseif ($user['role'] == 'teacher'): ?>
                                                <span class="badge bg-success">Teacher</span>
                                            <?php else: ?>
                                                <span class="badge bg-primary">Student</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Chưa có dữ liệu người dùng.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <a href="users.php" class="btn btn-outline-primary mt-2">Xem tất cả tài khoản</a>
            </div>
        </div>

        <!-- ĐỀ THI MỚI -->
        <div class="col-lg-6">
            <div class="card shadow border-0 rounded-4 p-4 h-100">
                <h4 class="mb-3">📝 Đề thi mới nhất</h4>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Tên đề</th>
                                <th>Môn học</th>
                                <th>Số câu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($latest_exams && $latest_exams->num_rows > 0): ?>
                                <?php while($exam = $latest_exams->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $exam['id'] ?></td>
                                        <td><?= htmlspecialchars($exam['title']) ?></td>
                                        <td><?= htmlspecialchars($exam['subject_name']) ?></td>
                                        <td><?= $exam['total_questions'] ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Chưa có đề thi nào.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <a href="../teacher/create_exam.php?view=list" class="btn btn-outline-success mt-2"> Xem danh sách đề thi </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>