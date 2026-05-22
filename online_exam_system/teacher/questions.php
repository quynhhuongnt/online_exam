<?php
include '../includes/auth.php';
include '../config/db.php';
include '../includes/header.php';

$teacher_id = $_SESSION['user_id'];

$sql = "SELECT q.*, s.subject_name 
        FROM questions q
        JOIN subjects s ON q.subject_id = s.id
        WHERE q.teacher_id = $teacher_id AND q.deleted = 0
        ORDER BY q.id DESC";

$result = $conn->query($sql);
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Quản lý câu hỏi</h2>
        <a href="add_question.php" class="btn btn-success">+ Thêm câu hỏi</a>
    </div>

    <table class="table table-bordered table-hover bg-white">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Môn học</th>
                <th>Nội dung câu hỏi</th>
                <th>Loại</th>
                <th>Mức độ</th>
                <th>Điểm</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['subject_name'] ?></td>
                    <td><?= htmlspecialchars($row['question_text']) ?></td>
                    <td><?= $row['question_type'] ?></td>
                    <td><?= $row['level'] ?></td>
                    <td><?= $row['score'] ?></td>
                    <td>

                        <a href="edit_answer.php?id=<?= $row['id'] ?>"
                        class="btn btn-warning btn-sm">

                        Sửa đáp án

                        </a>

                        <a href="delete_question.php?id=<?= $row['id'] ?>" 
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Bạn có chắc muốn xóa câu hỏi này?')">

                        Xóa

                        </a>

                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-secondary">← Quay lại Dashboard</a>
</div>

<?php include '../includes/footer.php'; ?>