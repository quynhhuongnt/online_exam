<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['teacher']);

include '../config/db.php';

$teacher_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] != 'POST') {

    header("Location: questions.php");

    exit();

}

$question_id = intval($_POST['question_id']);

$q = $conn->query("
    SELECT *
    FROM questions
    WHERE id = $question_id
    AND teacher_id = $teacher_id
    LIMIT 1
");

if (!$q || $q->num_rows == 0) {

    die("Không tìm thấy câu hỏi!");

}

$question = $q->fetch_assoc();

// =====================================================
// SINGLE CHOICE
// =====================================================
if ($question['question_type'] == 'single_choice') {

    $correct_option =
        isset($_POST['correct_option'])
        ? intval($_POST['correct_option'])
        : 0;

    foreach ($_POST['option_text'] as $id => $text) {

        $id = intval($id);

        $text = $conn->real_escape_string(trim($text));

        $is_correct = ($id == $correct_option) ? 1 : 0;

        $conn->query("
            UPDATE options SET

                option_text = '$text',
                is_correct = '$is_correct'

            WHERE id = '$id'
            AND question_id = '$question_id'
        ");

    }

}

// =====================================================
// MULTIPLE CHOICE
// =====================================================
elseif ($question['question_type'] == 'multiple_choice') {

    $correct_options =
        isset($_POST['correct_options'])
        ? $_POST['correct_options']
        : [];

    foreach ($_POST['option_text'] as $id => $text) {

        $id = intval($id);

        $text = $conn->real_escape_string(trim($text));

        $is_correct =
            in_array($id, $correct_options)
            ? 1
            : 0;

        $conn->query("
            UPDATE options SET

                option_text = '$text',
                is_correct = '$is_correct'

            WHERE id = '$id'
            AND question_id = '$question_id'
        ");

    }

}

// =====================================================
// FILL BLANK
// =====================================================
elseif ($question['question_type'] == 'fill_blank') {

    $answer =
        $conn->real_escape_string(
            trim($_POST['fill_answer'])
        );

    $conn->query("
        UPDATE fill_answers SET

            correct_answer = '$answer'

        WHERE question_id = '$question_id'
    ");

}

// =====================================================
// MATCHING
// =====================================================
elseif ($question['question_type'] == 'matching') {

    foreach ($_POST['right_item'] as $id => $text) {

        $id = intval($id);

        $text = $conn->real_escape_string(trim($text));

        $conn->query("
            UPDATE matching_pairs SET

                right_item = '$text'

            WHERE id = '$id'
            AND question_id = '$question_id'
        ");

    }

}

echo "
<script>

    alert('✅ Cập nhật đáp án thành công!');

    window.location='questions.php';

</script>
";
?>