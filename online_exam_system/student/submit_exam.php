<?php

include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['student']);
include '../config/db.php';

$student_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Truy cập không hợp lệ!");
}

if (!isset($_POST['attempt_id'])) {
    die("Thiếu dữ liệu bài thi!");
}

$attempt_id = intval($_POST['attempt_id']);
$exam_id = intval($_POST['exam_id'] ?? 0);

$answers = $_POST['answers'] ?? [];
$matching_answers = $_POST['matching'] ?? [];

/**
 * LẤY ATTEMPT + EXAM
 */
$attempt_sql = "
SELECT ea.*, e.duration, e.id AS exam_id
FROM exam_attempts ea
JOIN exams e ON ea.exam_id = e.id
WHERE ea.id = '$attempt_id'
AND ea.student_id = '$student_id'
LIMIT 1
";

$attempt_result = $conn->query($attempt_sql);

if (!$attempt_result || $attempt_result->num_rows == 0) {
    die("Không tìm thấy bài làm!");
}

$attempt = $attempt_result->fetch_assoc();
$exam_id = $attempt['exam_id'];

/**
 * CHẶN NỘP LẠI
 */
if (!empty($attempt['submit_time'])) {
    header("Location: result.php?attempt_id=".$attempt_id);
    exit();
}

/**
 * LẤY CÂU HỎI
 */
$question_sql = "
SELECT q.*
FROM exam_questions eq
JOIN questions q ON eq.question_id = q.id
WHERE eq.exam_id = '$exam_id'
";

$questions = $conn->query($question_sql);

$total_score = 0;
$correct_count = 0;
$wrong_count = 0;

$conn->begin_transaction();

try {

    $conn->query("DELETE FROM student_answers WHERE attempt_id='$attempt_id'");

    while ($q = $questions->fetch_assoc()) {

        $qid = $q['id'];
        $type = $q['question_type'];
        $score = floatval($q['score']);

        $is_correct = 0;
        $answer = '';

        /**
         * SNAPSHOT
         */
        $question_snapshot = [
            'question_text' => $q['question_text'],
            'question_type' => $q['question_type'],
            'score' => $q['score'],
            'level' => $q['level']
        ];

        $correct_answer_snapshot = '';

        // =====================================
        // SINGLE CHOICE
        // =====================================
        if ($type == 'single_choice') {

            $selected = intval($answers[$qid] ?? 0);
            $answer = $selected;

            $options = [];
            $correct_option_id = 0;

            $opt_sql = "
                SELECT *
                FROM options
                WHERE question_id='$qid'
            ";

            $opt_result = $conn->query($opt_sql);

            while ($opt = $opt_result->fetch_assoc()) {

                $options[] = [
                    'id' => $opt['id'],
                    'text' => $opt['option_text'],
                    'is_correct' => $opt['is_correct']
                ];

                if ($opt['is_correct']) {
                    $correct_option_id = $opt['id'];
                }
            }

            $question_snapshot['options'] = $options;
            $correct_answer_snapshot = $correct_option_id;

            if ($selected == $correct_option_id) {
                $is_correct = 1;
            }
        }

        // =====================================
        // MULTIPLE CHOICE
        // =====================================
        if ($type == 'multiple_choice') {

            $selected = $answers[$qid] ?? [];

            if (!is_array($selected)) {
                $selected = [];
            }

            $selected = array_map('intval', $selected);
            sort($selected);

            $answer = json_encode($selected);

            $options = [];
            $correct = [];

            $opt_sql = "
                SELECT *
                FROM options
                WHERE question_id='$qid'
            ";

            $opt_result = $conn->query($opt_sql);

            while ($opt = $opt_result->fetch_assoc()) {

                $options[] = [
                    'id' => $opt['id'],
                    'text' => $opt['option_text'],
                    'is_correct' => $opt['is_correct']
                ];

                if ($opt['is_correct']) {
                    $correct[] = intval($opt['id']);
                }
            }

            sort($correct);

            $question_snapshot['options'] = $options;
            $correct_answer_snapshot = json_encode($correct);

            if ($selected == $correct && !empty($selected)) {
                $is_correct = 1;
            }
        }

        // =====================================
        // FILL BLANK
        // =====================================
        if ($type == 'fill_blank') {

            $student = trim($answers[$qid] ?? '');
            $answer = $student;

            $correct_text = '';

            $res = $conn->query("
                SELECT correct_answer
                FROM fill_answers
                WHERE question_id='$qid'
                LIMIT 1
            ");

            if ($res && $res->num_rows > 0) {

                $row = $res->fetch_assoc();

                $correct_text = $row['correct_answer'];

                if (
                    mb_strtolower(trim($student))
                    ==
                    mb_strtolower(trim($correct_text))
                ) {
                    $is_correct = 1;
                }
            }

            $correct_answer_snapshot = $correct_text;
        }

        // =====================================
        // MATCHING
        // =====================================
        if ($type == 'matching') {

            $student = $matching_answers[$qid] ?? [];

            $answer = json_encode($student);

            $pairs = [];
            $all_correct = true;

            $pair_sql = "
                SELECT *
                FROM matching_pairs
                WHERE question_id='$qid'
            ";

            $pair_result = $conn->query($pair_sql);

            while ($pair = $pair_result->fetch_assoc()) {

                $pairs[] = [
                    'left' => $pair['left_item'],
                    'right' => $pair['right_item']
                ];

                $student_answer = $student[$pair['left_item']] ?? '';

                if ($student_answer != $pair['right_item']) {
                    $all_correct = false;
                }
            }

            $question_snapshot['pairs'] = $pairs;
            $correct_answer_snapshot = json_encode($pairs);

            if ($all_correct && !empty($pairs)) {
                $is_correct = 1;
            }
        }

        /**
         * TÍNH ĐIỂM
         */
        if ($is_correct) {
            $total_score += $score;
            $correct_count++;
        } else {
            $wrong_count++;
        }

        /**
         * LƯU STUDENT ANSWER + SNAPSHOT
         */
        $stmt = $conn->prepare("
            INSERT INTO student_answers
            (
                attempt_id,
                question_id,
                answer,
                is_correct,
                question_snapshot,
                correct_answer_snapshot,
                score_snapshot
            )
            VALUES
            (?, ?, ?, ?, ?, ?, ?)
        ");

        $question_snapshot_json = json_encode(
            $question_snapshot,
            JSON_UNESCAPED_UNICODE
        );

        $stmt->bind_param(
            "iisissd",
            $attempt_id,
            $qid,
            $answer,
            $is_correct,
            $question_snapshot_json,
            $correct_answer_snapshot,
            $score
        );

        $stmt->execute();
    }

    /**
     * UPDATE KẾT QUẢ
     */
    $update_sql = "
        UPDATE exam_attempts
        SET score='$total_score',
            correct_count='$correct_count',
            wrong_count='$wrong_count',
            submit_time=NOW()
        WHERE id='$attempt_id'
    ";

    $conn->query($update_sql);

    $conn->commit();

    header("Location: result.php?attempt_id=".$attempt_id);
    exit();

} catch (Exception $e) {

    $conn->rollback();

    die("Lỗi submit: " . $e->getMessage());
}
?>