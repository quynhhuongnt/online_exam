<?php

include '../includes/auth.php';
include '../includes/role_check.php';

requireRole(['student']);

include '../config/db.php';
include '../includes/header.php';

$student_id = $_SESSION['user_id'];

if (!isset($_GET['attempt_id'])) {
    die("Thiếu mã bài làm!");
}

$attempt_id = intval($_GET['attempt_id']);


// =====================================
// LẤY THÔNG TIN BÀI THI
// =====================================
$sql = "
SELECT 
    ea.*,
    e.title AS exam_title,
    s.subject_name,
    e.total_questions
FROM exam_attempts ea
JOIN exams e
ON ea.exam_id = e.id
JOIN subjects s
ON e.subject_id = s.id
WHERE ea.id = '$attempt_id'
AND ea.student_id = '$student_id'
LIMIT 1
";

$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Không tìm thấy bài làm!");
}

$attempt = $result->fetch_assoc();


// =====================================
// THỐNG KÊ
// =====================================
$total_questions =
intval($attempt['total_questions']);

$correct_count =
intval($attempt['correct_count']);

$wrong_count =
intval($attempt['wrong_count']);

$score =
floatval($attempt['score']);

$percent =
$total_questions > 0
? round(($correct_count / $total_questions) * 100)
: 0;


// =====================================
// XẾP LOẠI
// =====================================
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

        <div class="text-center">

            <h2 class="fw-bold text-primary mb-3">
                🎯 KẾT QUẢ BÀI THI
            </h2>

            <p class="text-muted">
                Chi tiết kết quả bài làm
            </p>

        </div>


        <div class="row mt-4 g-3">

            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm text-center p-3">

                    <h6 class="text-muted">
                        Đề thi
                    </h6>

                    <h5 class="fw-bold">
                        <?= htmlspecialchars($attempt['exam_title']) ?>
                    </h5>

                </div>
            </div>


            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm text-center p-3">

                    <h6 class="text-muted">
                        Môn học
                    </h6>

                    <h5 class="fw-bold">
                        <?= htmlspecialchars($attempt['subject_name']) ?>
                    </h5>

                </div>
            </div>


            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm text-center p-3 bg-success text-white">

                    <h6>Điểm số</h6>

                    <h2 class="fw-bold">
                        <?= $score ?>
                    </h2>

                </div>
            </div>


            <div class="col-md-3">
                <div class="card h-100 border-0 shadow-sm text-center p-3 bg-<?= $rank_color ?> text-white">

                    <h6>Xếp loại</h6>

                    <h4 class="fw-bold">
                        <?= $rank ?>
                    </h4>

                </div>
            </div>

        </div>


        <!-- THỐNG KÊ -->
        <div class="row mt-4 g-3 text-center">

            <div class="col-md-4">
                <div class="card bg-primary text-white border-0 shadow-sm p-3">

                    <h6>Số câu đúng</h6>

                    <h3 class="fw-bold">
                        <?= $correct_count ?>
                    </h3>

                </div>
            </div>


            <div class="col-md-4">
                <div class="card bg-danger text-white border-0 shadow-sm p-3">

                    <h6>Số câu sai</h6>

                    <h3 class="fw-bold">
                        <?= $wrong_count ?>
                    </h3>

                </div>
            </div>


            <div class="col-md-4">
                <div class="card bg-dark text-white border-0 shadow-sm p-3">

                    <h6>Tỷ lệ đúng</h6>

                    <h3 class="fw-bold">
                        <?= $percent ?>%
                    </h3>

                </div>
            </div>

        </div>


        <!-- PROGRESS -->
        <div class="mt-4">

            <label class="fw-bold mb-2">
                Mức độ hoàn thành
            </label>

            <div class="progress" style="height:28px;">

                <div
                    class="progress-bar progress-bar-striped progress-bar-animated bg-<?= $rank_color ?>"
                    style="width: <?= $percent ?>%;"
                >
                    <?= $percent ?>%
                </div>

            </div>

        </div>


        <div class="text-center mt-4">

            <strong>
                Thời gian nộp bài:
            </strong>

            <?= date(
                "d/m/Y H:i:s",
                strtotime($attempt['submit_time'])
            ) ?>

        </div>

    </div>



    <!-- CHI TIẾT -->
    <div class="card shadow border-0 rounded-4 p-4">

        <h3 class="fw-bold mb-4 text-primary">
            📋 Chi tiết bài làm
        </h3>

        <?php

        $answer_sql = "
        SELECT
            sa.*,
            q.question_text,
            q.question_type,
            q.score
        FROM student_answers sa
        JOIN questions q
        ON sa.question_id = q.id
        WHERE sa.attempt_id = '$attempt_id'
        ORDER BY sa.id ASC
        ";

        $answers =
        $conn->query($answer_sql);

        $question_number = 1;

        while ($ans = $answers->fetch_assoc()):

            $question_id =
            $ans['question_id'];

            $type_label =
            $ans['question_type'];

            if ($type_label == 'single_choice') {
                $type_label = '1 đáp án';
            }

            if ($type_label == 'multiple_choice') {
                $type_label = 'Nhiều đáp án';
            }

            if ($type_label == 'fill_blank') {
                $type_label = 'Điền khuyết';
            }

            if ($type_label == 'matching') {
                $type_label = 'Nối cặp';
            }

        ?>

        <div class="mb-5 p-4 rounded-4 shadow-sm border bg-light">

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">

                <h5 class="fw-bold">

                    Câu <?= $question_number ?>:

                    <?= htmlspecialchars($ans['question_text']) ?>

                </h5>

                <div>

                    <span class="badge bg-primary">
                        <?= $type_label ?>
                    </span>

                    <span class="badge bg-secondary">
                        <?= $ans['score'] ?> điểm
                    </span>

                    <?php if ($ans['is_correct']) { ?>

                        <span class="badge bg-success">
                            ✔ Đúng
                        </span>

                    <?php } else { ?>

                        <span class="badge bg-danger">
                            ✘ Sai
                        </span>

                    <?php } ?>

                </div>

            </div>


            <?php

            // =================================
            // SINGLE CHOICE
            // =================================
            if ($ans['question_type'] == 'single_choice') {

                $selected_option_id =
                intval($ans['answer']);

                $options = $conn->query("
                SELECT *
                FROM options
                WHERE question_id = '$question_id'
                ");

                while ($opt = $options->fetch_assoc()) {

                    $checked =
                    ($selected_option_id == $opt['id'])
                    ? 'checked'
                    : '';

                    $correct =
                    ($opt['is_correct'])
                    ? 'text-success fw-bold'
                    : '';

                    $wrongSelected =
                    (
                        $selected_option_id == $opt['id']
                        &&
                        !$opt['is_correct']
                    )
                    ? 'text-danger fw-bold'
                    : '';

                    ?>

                    <div class="form-check mb-2">

                        <input
                            type="radio"
                            class="form-check-input"
                            disabled
                            <?= $checked ?>
                        >

                        <label class="form-check-label <?= $correct ?> <?= $wrongSelected ?>">

                            <?= htmlspecialchars($opt['option_text']) ?>

                        </label>

                    </div>

                    <?php
                }
            }



            // =================================
            // MULTIPLE CHOICE
            // =================================
            if ($ans['question_type'] == 'multiple_choice') {

                $selected_options =
                json_decode($ans['answer'], true);

                if (!is_array($selected_options)) {
                    $selected_options = [];
                }

                $options = $conn->query("
                SELECT *
                FROM options
                WHERE question_id = '$question_id'
                ");

                while ($opt = $options->fetch_assoc()) {

                    $checked =
                    in_array($opt['id'], $selected_options)
                    ? 'checked'
                    : '';

                    $correct =
                    ($opt['is_correct'])
                    ? 'text-success fw-bold'
                    : '';

                    $wrongSelected =
                    (
                        $checked &&
                        !$opt['is_correct']
                    )
                    ? 'text-danger fw-bold'
                    : '';

                    ?>

                    <div class="form-check mb-2">

                        <input
                            type="checkbox"
                            class="form-check-input"
                            disabled
                            <?= $checked ?>
                        >

                        <label class="form-check-label <?= $correct ?> <?= $wrongSelected ?>">

                            <?= htmlspecialchars($opt['option_text']) ?>

                        </label>

                    </div>

                    <?php
                }
            }



            // =================================
            // FILL BLANK
            // =================================
            if ($ans['question_type'] == 'fill_blank') {

                $correct_result = $conn->query("
                SELECT correct_answer
                FROM fill_answers
                WHERE question_id = '$question_id'
                LIMIT 1
                ");

                $correct_data =
                $correct_result->fetch_assoc();

                ?>

                <div class="alert alert-info">

                    <strong>Bạn trả lời:</strong>

                    <?= htmlspecialchars(
                        $ans['answer']
                        ?: 'Chưa trả lời'
                    ) ?>

                </div>

                <div class="alert alert-success">

                    <strong>Đáp án đúng:</strong>

                    <?= htmlspecialchars(
                        $correct_data['correct_answer']
                    ) ?>

                </div>

                <?php
            }



            // =================================
            // MATCHING
            // =================================
            if ($ans['question_type'] == 'matching') {

                $student_pairs =
                json_decode($ans['answer'], true);

                if (!is_array($student_pairs)) {
                    $student_pairs = [];
                }

                $pairs = $conn->query("
                SELECT *
                FROM matching_pairs
                WHERE question_id = '$question_id'
                ");

                ?>

                <div class="table-responsive">

                    <table class="table table-bordered mt-3">

                        <thead class="table-dark">

                            <tr>
                                <th>Vế trái</th>
                                <th>Bạn chọn</th>
                                <th>Đáp án đúng</th>
                                <th>Kết quả</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        while ($pair =
                        $pairs->fetch_assoc()) {

                            $left =
                            $pair['left_item'];

                            $correct_right =
                            $pair['right_item'];

                            $student_right =
                            $student_pairs[$left]
                            ?? '';

                            $isRowCorrect =
                            (
                                mb_strtolower(trim($student_right))
                                ==
                                mb_strtolower(trim($correct_right))
                            );

                            $rowClass =
                            $isRowCorrect
                            ? 'table-success'
                            : 'table-danger';

                            ?>

                            <tr class="<?= $rowClass ?>">

                                <td>
                                    <?= htmlspecialchars($left) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $student_right
                                        ?: 'Chưa chọn'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($correct_right) ?>
                                </td>

                                <td>

                                    <?= $isRowCorrect
                                    ? '✔ Đúng'
                                    : '✘ Sai' ?>

                                </td>

                            </tr>

                            <?php
                        }

                        ?>

                        </tbody>

                    </table>

                </div>

                <?php
            }

            ?>

        </div>

        <?php

        $question_number++;

        endwhile;

        ?>


        <div class="text-center mt-4">

            <a
                href="history.php"
                class="btn btn-info btn-lg me-2"
            >
                📜 Lịch sử thi
            </a>

            <a
                href="available_exams.php"
                class="btn btn-primary btn-lg me-2"
            >
                📝 Đề khác
            </a>

            <a
                href="dashboard.php"
                class="btn btn-secondary btn-lg"
            >
                ← Dashboard
            </a>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>