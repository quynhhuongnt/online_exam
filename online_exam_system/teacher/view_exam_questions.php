<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['teacher']);
include '../config/db.php';

$teacher_id = $_SESSION['user_id'];

// =========================
// AJAX: LOAD DANH SÁCH CÂU HỎI THEO MÔN
// =========================
if (
    isset($_GET['ajax']) &&
    $_GET['ajax'] == 1 &&
    isset($_GET['subject_id'])
) {

    $subject_id = intval($_GET['subject_id']);

    if ($subject_id <= 0) {

        echo "<p class='text-danger mb-0'>Môn học không hợp lệ.</p>";

        exit();

    }

    $sql = "
        SELECT *
        FROM questions
        WHERE teacher_id = $teacher_id
        AND subject_id = $subject_id
        AND deleted = 0
        ORDER BY id DESC
    ";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {

        while($q = $result->fetch_assoc()) {

            $questionType = $q['question_type'];

            $typeLabel = '';

            switch ($questionType) {

                case 'single_choice':
                    $typeLabel = '1 đáp án đúng';
                    break;

                case 'multiple_choice':
                    $typeLabel = 'Nhiều đáp án đúng';
                    break;

                case 'fill_blank':
                    $typeLabel = 'Điền khuyết';
                    break;

                case 'matching':
                    $typeLabel = 'Nối cột';
                    break;

                default:
                    $typeLabel = $questionType;
                    break;
            }

            echo '

            <div class="form-check mb-3 p-2 border rounded bg-white">

                <input
                    class="form-check-input question-checkbox"
                    type="checkbox"
                    name="questions[]"
                    value="'.$q['id'].'"
                    id="q'.$q['id'].'"
                >

                <label class="form-check-label w-100" for="q'.$q['id'].'">

                    <div>

                        <strong>Câu '.$q['id'].':</strong>

                        '.htmlspecialchars($q['question_text']).'

                    </div>

                    <div class="mt-2">

                        <span class="badge bg-secondary">

                            '.$typeLabel.'

                        </span>

                        <span class="badge bg-info text-dark ms-2">

                            '.htmlspecialchars($q['level']).'

                        </span>

                        <span class="badge bg-primary ms-2">

                            '.$q['score'].' điểm

                        </span>

                    </div>

                </label>

            </div>

            ';
        }

    } else {

        echo "
        <p class='text-danger mb-0'>
            Chưa có câu hỏi nào cho môn học này.
        </p>
        ";

    }

    exit();
}

// =========================
// XEM CHI TIẾT CÂU HỎI TRONG ĐỀ THI
// =========================
include '../includes/header.php';

$exam = null;
$questions = null;

if (isset($_GET['id'])) {
    $exam_id = intval($_GET['id']);

    if ($exam_id <= 0) {
        die("ID đề thi không hợp lệ!");
    }

    $exam_sql = "SELECT e.*, s.subject_name 
                 FROM exams e
                 JOIN subjects s ON e.subject_id = s.id
                 WHERE e.id = $exam_id AND e.teacher_id = $teacher_id
                 LIMIT 1";
    $exam_result = $conn->query($exam_sql);

    if (!$exam_result || $exam_result->num_rows == 0) {
        die("Không tìm thấy đề thi hoặc bạn không có quyền truy cập!");
    }

    $exam = $exam_result->fetch_assoc();

    $question_sql = "SELECT q.*
                     FROM exam_questions eq
                     JOIN questions q ON eq.question_id = q.id
                     WHERE eq.exam_id = $exam_id
                     ORDER BY q.id ASC";
    $questions = $conn->query($question_sql);
} else {
    die("Thiếu ID đề thi!");
}
?>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2>📋 Chi tiết đề thi</h2>
        <hr>

        <p><strong>Tên đề:</strong> <?= htmlspecialchars($exam['title']) ?></p>
        <p><strong>Môn học:</strong> <?= htmlspecialchars($exam['subject_name']) ?></p>
        <p><strong>Thời gian làm bài:</strong> <?= $exam['duration'] ?> phút</p>
        <p><strong>Số câu:</strong> <?= $exam['total_questions'] ?></p>
        <p><strong>Thời gian mở:</strong> <?= date("d/m/Y H:i", strtotime($exam['start_time'])) ?></p>
        <p><strong>Thời gian đóng:</strong> <?= date("d/m/Y H:i", strtotime($exam['end_time'])) ?></p>

        <hr>
        <h4>📝 Danh sách câu hỏi</h4>

        <table class="table table-bordered table-hover bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nội dung câu hỏi</th>
                    <th>Loại</th>
                    <th>Mức độ</th>
                    <th>Điểm</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($questions && $questions->num_rows > 0): ?>
                    <?php while($q = $questions->fetch_assoc()): ?>
                        <?php
                            $typeLabel = '';
                            switch ($q['question_type']) {
                                case 'single':
                                    $typeLabel = '1 đáp án đúng';
                                    break;
                                case 'multiple':
                                    $typeLabel = 'Nhiều đáp án đúng';
                                    break;
                                case 'fill_blank':
                                    $typeLabel = 'Điền khuyết';
                                    break;
                                case 'matching':
                                    $typeLabel = 'Nối cột';
                                    break;
                                default:
                                    $typeLabel = $q['question_type'];
                                    break;
                            }
                        ?>
                        <tr>
                            <td><?= $q['id'] ?></td>
                            <td><?= htmlspecialchars($q['question_text']) ?></td>
                            <td><?= $typeLabel ?></td>
                            <td><?= htmlspecialchars($q['level']) ?></td>
                            <td><?= $q['score'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-danger">Chưa có câu hỏi nào trong đề thi này.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="create_exam.php" class="btn btn-secondary">← Quay lại</a>
    </div>
</div>



<?php include '../includes/footer.php'; ?>