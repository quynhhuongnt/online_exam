<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['teacher']);

include '../config/db.php';
include '../includes/header.php';

$teacher_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    die("Thiếu ID câu hỏi!");
}

$question_id = intval($_GET['id']);

$sql = "
    SELECT *
    FROM questions
    WHERE id = $question_id
    AND teacher_id = $teacher_id
    LIMIT 1
";

$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Không tìm thấy câu hỏi!");
}

$q = $result->fetch_assoc();
?>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">✏️ Sửa đáp án</h2>

        <div class="alert alert-info">

            <strong>Câu hỏi:</strong><br>

            <?= htmlspecialchars($q['question_text']) ?>

        </div>

        <form action="update_answer.php" method="POST">

            <input type="hidden"
                   name="question_id"
                   value="<?= $q['id'] ?>">

<?php

// =====================================================
// SINGLE / MULTIPLE
// =====================================================
if (
    $q['question_type'] == 'single_choice' ||
    $q['question_type'] == 'multiple_choice'
) {

    $options = $conn->query("
        SELECT *
        FROM options
        WHERE question_id = $question_id
        ORDER BY id ASC
    ");

    while($opt = $options->fetch_assoc()) {
?>

    <div class="border rounded p-3 mb-3">

        <div class="mb-2">

            <label class="form-label">

                Nội dung đáp án

            </label>

            <input type="text"
                   name="option_text[<?= $opt['id'] ?>]"
                   class="form-control"
                   value="<?= htmlspecialchars($opt['option_text']) ?>"
                   required>

        </div>

        <div class="form-check">

            <input class="form-check-input"
                   type="<?= $q['question_type'] == 'single_choice' ? 'radio' : 'checkbox' ?>"
                   name="<?= $q['question_type'] == 'single_choice' ? 'correct_option' : 'correct_options[]' ?>"
                   value="<?= $opt['id'] ?>"
                   <?= $opt['is_correct'] ? 'checked' : '' ?>>

            <label class="form-check-label">

                Đáp án đúng

            </label>

        </div>

    </div>

<?php
    }
}

// =====================================================
// FILL BLANK
// =====================================================
elseif ($q['question_type'] == 'fill_blank') {

    $fill = $conn->query("
        SELECT *
        FROM fill_answers
        WHERE question_id = $question_id
        LIMIT 1
    ");

    $fill_answer = $fill->fetch_assoc();
?>

    <div class="mb-3">

        <label class="form-label">

            Đáp án đúng

        </label>

        <input type="text"
               name="fill_answer"
               class="form-control"
               value="<?= htmlspecialchars($fill_answer['correct_answer']) ?>"
               required>

    </div>

<?php
}

// =====================================================
// MATCHING
// =====================================================
elseif ($q['question_type'] == 'matching') {

    $pairs = $conn->query("
        SELECT *
        FROM matching_pairs
        WHERE question_id = $question_id
        ORDER BY id ASC
    ");

    while($pair = $pairs->fetch_assoc()) {
?>

    <div class="row mb-3">

        <div class="col-md-6">

            <input type="text"
                   class="form-control"
                   value="<?= htmlspecialchars($pair['left_item']) ?>"
                   readonly>

        </div>

        <div class="col-md-6">

            <input type="text"
                   name="right_item[<?= $pair['id'] ?>]"
                   class="form-control"
                   value="<?= htmlspecialchars($pair['right_item']) ?>"
                   required>

        </div>

    </div>

<?php
    }
}
?>

            <button type="submit"
                    class="btn btn-success">

                💾 Cập nhật đáp án

            </button>

            <a href="questions.php"
               class="btn btn-secondary">

               ← Quay lại

            </a>

        </form>

    </div>

</div>

<?php include '../includes/footer.php'; ?>