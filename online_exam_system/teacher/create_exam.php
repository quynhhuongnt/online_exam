<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['teacher', 'admin']);
include '../config/db.php';
include '../includes/header.php';

$teacher_id = $_SESSION['user_id'];

$edit_mode = false;
$exam_data = null;
$selected_questions = [];

// =======================
// LOAD DỮ LIỆU KHI SỬA
// =======================
if (isset($_GET['edit'])) {

    $edit_mode = true;

    $exam_id = (int)$_GET['edit'];

    // Lấy thông tin đề thi
    $exam_query = $conn->query("
        SELECT *
        FROM exams
        WHERE id = $exam_id
        AND teacher_id = $teacher_id
    ");

    if ($exam_query && $exam_query->num_rows > 0) {

        $exam_data = $exam_query->fetch_assoc();

        // Lấy danh sách câu hỏi đã chọn
        $question_query = $conn->query("
            SELECT question_id
            FROM exam_questions
            WHERE exam_id = $exam_id
        ");

        while ($row = $question_query->fetch_assoc()) {
            $selected_questions[] = $row['question_id'];
        }
    }
}

// =======================
// DANH SÁCH MÔN HỌC
// =======================
$subjects = $conn->query("
    SELECT *
    FROM subjects
    ORDER BY subject_name ASC
");

// =======================
// DANH SÁCH ĐỀ THI
// =======================
$exam_sql = "
    SELECT e.*, s.subject_name 
    FROM exams e
    JOIN subjects s ON e.subject_id = s.id
    WHERE e.teacher_id = $teacher_id
    AND e.deleted = 0
    ORDER BY e.id DESC
";

$exam_result = $conn->query($exam_sql);
?>

<div class="container mt-5">

    <!-- FORM -->
    <div class="card shadow p-4 mb-5">

        <h2 class="mb-4">
            <?= $edit_mode ? '✏️ Chỉnh sửa đề thi' : '📝 Tạo đề thi mới' ?>
        </h2>

        <form action="save_exam.php" method="POST">

            <?php if($edit_mode): ?>
                <input type="hidden" name="exam_id" value="<?= $exam_data['id'] ?>">
            <?php endif; ?>

            <!-- TÊN ĐỀ -->
            <div class="mb-3">
                <label class="form-label">Tên đề thi</label>

                <input type="text"
                       name="title"
                       class="form-control"
                       placeholder="Ví dụ: Đề kiểm tra Tin học giữa kỳ"
                       required
                       value="<?= $edit_mode ? htmlspecialchars($exam_data['title']) : '' ?>">
            </div>

            <!-- MÔN HỌC -->
            <div class="mb-3">
                <label class="form-label">Môn học</label>

                <select name="subject_id"
                        id="subject_id"
                        class="form-select"
                        required
                        onchange="loadQuestions()">

                    <option value="">-- Chọn môn học --</option>

                    <?php if ($subjects && $subjects->num_rows > 0): ?>

                        <?php while($sub = $subjects->fetch_assoc()): ?>

                            <option value="<?= $sub['id'] ?>"
                                <?= ($edit_mode && $exam_data['subject_id'] == $sub['id']) ? 'selected' : '' ?>>

                                <?= htmlspecialchars($sub['subject_name']) ?>

                            </option>

                        <?php endwhile; ?>

                    <?php endif; ?>

                </select>
            </div>

            <!-- THỜI GIAN -->
            <div class="mb-3">
                <label class="form-label">Thời gian làm bài (phút)</label>

                <input type="number"
                       name="duration"
                       class="form-control"
                       min="1"
                       required
                       value="<?= $edit_mode ? $exam_data['duration'] : 30 ?>">
            </div>

            <!-- START -->
            <div class="mb-3">
                <label class="form-label">Thời gian bắt đầu</label>

                <input type="datetime-local"
                       name="start_time"
                       class="form-control"
                       required
                       value="<?= $edit_mode ? date('Y-m-d\TH:i', strtotime($exam_data['start_time'])) : '' ?>">
            </div>

            <!-- END -->
            <div class="mb-3">
                <label class="form-label">Thời gian kết thúc</label>

                <input type="datetime-local"
                       name="end_time"
                       class="form-control"
                       required
                       value="<?= $edit_mode ? date('Y-m-d\TH:i', strtotime($exam_data['end_time'])) : '' ?>">
            </div>

            <hr>

            <!-- CÂU HỎI -->
            <h4>📚 Chọn câu hỏi cho đề thi</h4>

            <p class="text-muted">
                Chọn môn học trước để hiển thị danh sách câu hỏi phù hợp.
            </p>

            <div id="question_list" class="border rounded p-3 bg-light">

                <p class="text-muted mb-0">
                    Chưa có dữ liệu câu hỏi...
                </p>

            </div>

            <!-- BUTTON -->
            <button type="submit" class="btn btn-success mt-3">

                <?= $edit_mode ? '💾 Cập nhật đề thi' : '💾 Lưu đề thi' ?>

            </button>

            <?php if($edit_mode): ?>

                <a href="create_exam.php" class="btn btn-secondary mt-3">
                    ❌ Hủy chỉnh sửa
                </a>

            <?php else: ?>

                <a href="dashboard.php" class="btn btn-secondary mt-3">
                    ← Quay lại
                </a>

            <?php endif; ?>

        </form>
    </div>

    <!-- DANH SÁCH ĐỀ THI -->
    <div class="card shadow p-4">

        <h2 class="mb-4">📋 Danh sách đề thi đã tạo</h2>

        <table class="table table-bordered table-hover bg-white">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tên đề thi</th>
                    <th>Môn học</th>
                    <th>Thời gian</th>
                    <th>Số câu</th>
                    <th>Thời gian mở</th>
                    <th>Thời gian đóng</th>
                    <th width="250">Thao tác</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($exam_result && $exam_result->num_rows > 0): ?>

                <?php while($exam = $exam_result->fetch_assoc()): ?>

                    <tr>

                        <td><?= $exam['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($exam['title']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($exam['subject_name']) ?>
                        </td>

                        <td>
                            <?= $exam['duration'] ?> phút
                        </td>

                        <td>
                            <?= $exam['total_questions'] ?>
                        </td>

                        <td>
                            <?= date("d/m/Y H:i", strtotime($exam['start_time'])) ?>
                        </td>

                        <td>
                            <?= date("d/m/Y H:i", strtotime($exam['end_time'])) ?>
                        </td>

                        <td>

                            <!-- SỬA -->
                            <a href="?edit=<?= $exam['id'] ?>"
                               class="btn btn-warning btn-sm">

                               Sửa

                            </a>

                            <!-- XEM -->
                            <a href="view_exam_questions.php?id=<?= $exam['id'] ?>"
                               class="btn btn-info btn-sm">

                               Xem câu hỏi

                            </a>

                            <!-- XÓA -->
                            <a href="delete_exam.php?id=<?= $exam['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Bạn có chắc muốn xóa đề thi này không?')">

                               Xóa

                            </a>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>

                    <td colspan="8" class="text-center text-danger">

                        Chưa có đề thi nào được tạo.

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<script>

const selectedQuestions = <?= json_encode($selected_questions) ?>;

// =======================
// LOAD CÂU HỎI
// =======================
function loadQuestions() {

    const subjectId = document.getElementById("subject_id").value;

    const questionList = document.getElementById("question_list");

    if (subjectId === "") {

        questionList.innerHTML =
            "<p class='text-muted mb-0'>Chưa có dữ liệu câu hỏi...</p>";

        return;
    }

    questionList.innerHTML =
        "<p class='text-primary mb-0'>Đang tải câu hỏi...</p>";

    fetch(
        "view_exam_questions.php?subject_id=" +
        subjectId +
        "&ajax=1"
    )

    .then(response => response.text())

    .then(data => {

        questionList.innerHTML = data;

        // CHECK LẠI CÂU HỎI ĐÃ CHỌN
        if (selectedQuestions.length > 0) {

            selectedQuestions.forEach(function(id) {

                const checkbox =
                    document.querySelector(
                        'input[name="questions[]"][value="' + id + '"]'
                    );

                if (checkbox) {
                    checkbox.checked = true;
                }

            });

        }

    })

    .catch(error => {

        questionList.innerHTML =
            "<p class='text-danger mb-0'>Lỗi khi tải câu hỏi!</p>";

    });
}

// =======================
// AUTO LOAD KHI EDIT
// =======================
<?php if($edit_mode): ?>

window.onload = function() {
    loadQuestions();
};

<?php endif; ?>

</script>

<?php include '../includes/footer.php'; ?>