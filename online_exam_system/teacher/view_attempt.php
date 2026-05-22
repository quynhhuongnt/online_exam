<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['teacher']);
include '../config/db.php';
include '../includes/header.php';

$teacher_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    die("Thiếu mã bài làm!");
}

$attempt_id = intval($_GET['id']);

/**
 * LẤY THÔNG TIN BÀI LÀM
 */
$sql = "
SELECT ea.*, 
       u.full_name AS student_name,
       e.title AS exam_title,
       s.subject_name,
       e.total_questions
FROM exam_attempts ea
JOIN users u ON ea.student_id = u.id
JOIN exams e ON ea.exam_id = e.id
JOIN subjects s ON e.subject_id = s.id
WHERE ea.id = $attempt_id
AND e.teacher_id = $teacher_id
";

$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Không tìm thấy bài làm!");
}

$attempt = $result->fetch_assoc();

/**
 * THỐNG KÊ
 */
$total_questions = intval($attempt['total_questions']);
$correct_count = intval($attempt['correct_count']);
$wrong_count = intval($attempt['wrong_count']);
$score = floatval($attempt['score']);

$percent = ($total_questions > 0)
    ? round(($correct_count / $total_questions) * 100)
    : 0;

/**
 * XẾP LOẠI
 */
if ($percent >= 90) {
    $rank = "Xuất sắc";
    $rank_color = "success";
} elseif ($percent >= 75) {
    $rank = "Giỏi";
    $rank_color = "primary";
} elseif ($percent >= 50) {
    $rank = "Khá";
    $rank_color = "warning";
} else {
    $rank = "Cần cố gắng";
    $rank_color = "danger";
}
?>

<div class="container mt-5">

    <!-- HEADER -->
    <div class="card shadow-lg border-0 rounded-4 p-4 mb-4">

        <div class="text-center mb-4">
            <h2 class="fw-bold text-primary">
                📄 CHI TIẾT BÀI LÀM
            </h2>

            <p class="text-muted mb-0">
                Xem lại toàn bộ đáp án học sinh đã nộp
            </p>
        </div>

        <div class="row g-3">

            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 text-center bg-light h-100">
                    <h6 class="text-muted">Học sinh</h6>
                    <h5 class="fw-bold">
                        <?= htmlspecialchars($attempt['student_name']) ?>
                    </h5>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 text-center bg-light h-100">
                    <h6 class="text-muted">Đề thi</h6>
                    <h5 class="fw-bold">
                        <?= htmlspecialchars($attempt['exam_title']) ?>
                    </h5>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 text-center bg-light h-100">
                    <h6 class="text-muted">Môn học</h6>
                    <h5 class="fw-bold">
                        <?= htmlspecialchars($attempt['subject_name']) ?>
                    </h5>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 text-center bg-<?= $rank_color ?> text-white h-100">
                    <h6>Xếp loại</h6>
                    <h4 class="fw-bold"><?= $rank ?></h4>
                </div>
            </div>

        </div>

        <div class="row g-3 mt-3 text-center">

            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 bg-success text-white">
                    <h6>Điểm số</h6>
                    <h2 class="fw-bold"><?= $score ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 bg-primary text-white">
                    <h6>Số câu đúng</h6>
                    <h2 class="fw-bold"><?= $correct_count ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 bg-danger text-white">
                    <h6>Số câu sai</h6>
                    <h2 class="fw-bold"><?= $wrong_count ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 bg-dark text-white">
                    <h6>Tỷ lệ đúng</h6>
                    <h2 class="fw-bold"><?= $percent ?>%</h2>
                </div>
            </div>

        </div>

        <div class="mt-4">

            <label class="fw-bold mb-2">
                Mức độ hoàn thành
            </label>

            <div class="progress" style="height: 28px;">
                <div class="progress-bar bg-<?= $rank_color ?> progress-bar-striped progress-bar-animated"
                     role="progressbar"
                     style="width: <?= $percent ?>%;">
                    <?= $percent ?>%
                </div>
            </div>

        </div>

        <div class="text-center mt-4">
            <p class="mb-0">
                <strong>Thời gian nộp bài:</strong>
                <?= date("d/m/Y H:i:s", strtotime($attempt['submit_time'])) ?>
            </p>
        </div>

    </div>

    <!-- CHI TIẾT -->
    <div class="card shadow border-0 rounded-4 p-4">

        <h3 class="fw-bold text-primary mb-4">
            📝 Chi tiết đáp án
        </h3>

        <?php

        $answer_sql = "
        SELECT *
        FROM student_answers
        WHERE attempt_id = '$attempt_id'
        ORDER BY id ASC
        ";

        $answers = $conn->query($answer_sql);

        $question_number = 1;

        while ($ans = $answers->fetch_assoc()):

            $snapshot = json_decode(
                $ans['question_snapshot'],
                true
            );

            if (!$snapshot) continue;

            $question_text = $snapshot['question_text'];
            $question_type = $snapshot['question_type'];
            $question_score = $snapshot['score'];

            $type_label = $question_type;

            if ($question_type == 'single_choice') {
                $type_label = '1 đáp án';
            }

            if ($question_type == 'multiple_choice') {
                $type_label = 'Nhiều đáp án';
            }

            if ($question_type == 'fill_blank') {
                $type_label = 'Điền khuyết';
            }

            if ($question_type == 'matching') {
                $type_label = 'Nối cặp';
            }
        ?>

            <div class="mb-5 p-4 rounded-4 shadow-sm border bg-light">

                <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                    <h5 class="fw-bold mb-2 mb-md-0">
                        Câu <?= $question_number ?>:
                        <?= htmlspecialchars($question_text) ?>
                    </h5>

                    <div>

                        <span class="badge bg-primary me-1">
                            <?= $type_label ?>
                        </span>

                        <span class="badge bg-secondary me-1">
                            <?= $question_score ?> điểm
                        </span>

                        <?php if ($ans['is_correct']): ?>

                            <span class="badge bg-success">
                                ✔ Đúng
                            </span>

                        <?php else: ?>

                            <span class="badge bg-danger">
                                ✘ Sai
                            </span>

                        <?php endif; ?>

                    </div>

                </div>

                <?php

                /**
                 * SINGLE
                 */
                if ($question_type == 'single_choice') {

                    $selected = intval($ans['answer']);

                    if (isset($snapshot['options'])) {

                        foreach ($snapshot['options'] as $opt) {

                            $checked =
                                ($selected == $opt['id'])
                                ? "checked"
                                : "";

                            $correct =
                                ($opt['is_correct'])
                                ? "text-success fw-bold"
                                : "";

                            $wrong =
                                (
                                    $selected == $opt['id']
                                    &&
                                    !$opt['is_correct']
                                )
                                ? "text-danger fw-bold"
                                : "";

                            echo '<div class="form-check mb-2">';
                            echo '<input class="form-check-input" type="radio" disabled '.$checked.'>';
                            echo '<label class="form-check-label '.$correct.' '.$wrong.'">';
                            echo htmlspecialchars($opt['text']);
                            echo '</label>';
                            echo '</div>';
                        }
                    }
                }

                /**
                 * MULTIPLE
                 */
                if ($question_type == 'multiple_choice') {

                    $selected = json_decode($ans['answer'], true);

                    if (!is_array($selected)) {
                        $selected = [];
                    }

                    if (isset($snapshot['options'])) {

                        foreach ($snapshot['options'] as $opt) {

                            $checked =
                                in_array($opt['id'], $selected)
                                ? "checked"
                                : "";

                            $correct =
                                ($opt['is_correct'])
                                ? "text-success fw-bold"
                                : "";

                            $wrong =
                                (
                                    $checked == "checked"
                                    &&
                                    !$opt['is_correct']
                                )
                                ? "text-danger fw-bold"
                                : "";

                            echo '<div class="form-check mb-2">';
                            echo '<input class="form-check-input" type="checkbox" disabled '.$checked.'>';
                            echo '<label class="form-check-label '.$correct.' '.$wrong.'">';
                            echo htmlspecialchars($opt['text']);
                            echo '</label>';
                            echo '</div>';
                        }
                    }
                }

                /**
                 * FILL BLANK
                 */
                if ($question_type == 'fill_blank') {

                    echo '
                    <div class="alert alert-info">
                        <strong>Học sinh trả lời:</strong>
                        '.htmlspecialchars($ans['answer'] ?: 'Chưa trả lời').'
                    </div>
                    ';

                    echo '
                    <div class="alert alert-success">
                        <strong>Đáp án đúng:</strong>
                        '.htmlspecialchars($ans['correct_answer_snapshot']).'
                    </div>
                    ';
                }

                /**
                 * MATCHING
                 */
                if ($question_type == 'matching') {

                    $student_pairs = json_decode(
                        $ans['answer'],
                        true
                    );

                    if (!is_array($student_pairs)) {
                        $student_pairs = [];
                    }

                    echo '<div class="table-responsive">';
                    echo '<table class="table table-bordered mt-3">';

                    echo '
                    <thead class="table-dark">
                        <tr>
                            <th>Vế trái</th>
                            <th>Học sinh chọn</th>
                            <th>Đáp án đúng</th>
                            <th>Kết quả</th>
                        </tr>
                    </thead>
                    ';

                    echo '<tbody>';

                    if (isset($snapshot['pairs'])) {

                        foreach ($snapshot['pairs'] as $pair) {

                            $left = $pair['left'];
                            $correct_right = $pair['right'];

                            $student_right =
                                $student_pairs[$left]
                                ?? '';

                            $isRowCorrect =
                                ($student_right == $correct_right);

                            $rowClass =
                                $isRowCorrect
                                ? "table-success"
                                : "table-danger";

                            echo "<tr class='$rowClass'>";

                            echo "<td>".htmlspecialchars($left)."</td>";

                            echo "<td>".
                                htmlspecialchars(
                                    $student_right ?: 'Chưa chọn'
                                ).
                            "</td>";

                            echo "<td>".
                                htmlspecialchars($correct_right).
                            "</td>";

                            echo "<td>".
                                ($isRowCorrect ? "✔ Đúng" : "✘ Sai").
                            "</td>";

                            echo "</tr>";
                        }
                    }

                    echo '</tbody>';
                    echo '</table>';
                    echo '</div>';
                }

                ?>

            </div>

        <?php
            $question_number++;
        endwhile;
        ?>

        <div class="text-center mt-4">
            <a href="results.php"
               class="btn btn-secondary btn-lg">
                ← Quay lại danh sách kết quả
            </a>
        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>