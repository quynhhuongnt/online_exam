<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['teacher']);
include '../config/db.php';

$teacher_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // =========================
    // LẤY DỮ LIỆU
    // =========================
    $exam_id = isset($_POST['exam_id']) ? intval($_POST['exam_id']) : 0;

    $title = trim($_POST['title']);
    $subject_id = intval($_POST['subject_id']);
    $duration = intval($_POST['duration']);
    $start_time = trim($_POST['start_time']);
    $end_time = trim($_POST['end_time']);

    // create_exam.php đang dùng questions[]
    $selected_questions = isset($_POST['questions'])
        ? $_POST['questions']
        : [];

    // =========================
    // KIỂM TRA DỮ LIỆU
    // =========================
    if (
        $title == "" ||
        $subject_id <= 0 ||
        $duration <= 0 ||
        $start_time == "" ||
        $end_time == ""
    ) {

        die("❌ Vui lòng nhập đầy đủ thông tin đề thi!");

    }

    // =========================
    // KIỂM TRA THỜI GIAN
    // =========================
    if (strtotime($start_time) >= strtotime($end_time)) {

        die("❌ Thời gian bắt đầu phải nhỏ hơn thời gian kết thúc!");

    }

    // =========================
    // KIỂM TRA CÂU HỎI
    // =========================
    if (count($selected_questions) == 0) {

        die("❌ Bạn phải chọn ít nhất 1 câu hỏi!");

    }

    // =========================
    // KIỂM TRA MÔN HỌC
    // =========================
    $check_subject = $conn->query("
        SELECT id
        FROM subjects
        WHERE id = $subject_id
        LIMIT 1
    ");

    if ($check_subject->num_rows == 0) {

        die("❌ Môn học không hợp lệ!");

    }

    // =========================
    // KIỂM TRA CÂU HỎI HỢP LỆ
    // =========================
    $valid_questions = [];

    foreach ($selected_questions as $qid) {

        $qid = intval($qid);

        if ($qid > 0) {

            $check_q = $conn->query("
                SELECT id
                FROM questions
                WHERE id = $qid
                AND subject_id = $subject_id
                LIMIT 1
            ");

            if ($check_q->num_rows > 0) {

                $valid_questions[] = $qid;

            }
        }
    }

    if (count($valid_questions) == 0) {

        die("❌ Không có câu hỏi hợp lệ nào!");

    }

    $total_questions = count($valid_questions);

    // Escape dữ liệu
    $title = $conn->real_escape_string($title);
    $start_time = $conn->real_escape_string($start_time);
    $end_time = $conn->real_escape_string($end_time);

    // ==================================================
    // UPDATE ĐỀ THI
    // ==================================================
    if ($exam_id > 0) {

        // Kiểm tra đề thi có thuộc giáo viên không
        $check_exam = $conn->query("
            SELECT id
            FROM exams
            WHERE id = $exam_id
            AND teacher_id = $teacher_id
            LIMIT 1
        ");

        if ($check_exam->num_rows == 0) {

            die("❌ Bạn không có quyền chỉnh sửa đề thi này!");

        }

        // =========================
        // UPDATE EXAM
        // =========================
        $update_sql = "
            UPDATE exams SET

                title = '$title',
                subject_id = '$subject_id',
                duration = '$duration',
                total_questions = '$total_questions',
                start_time = '$start_time',
                end_time = '$end_time'

            WHERE id = '$exam_id'
        ";

        if ($conn->query($update_sql) === TRUE) {

            // =========================
            // XÓA CÂU HỎI CŨ
            // =========================
            $conn->query("
                DELETE FROM exam_questions
                WHERE exam_id = '$exam_id'
            ");

            // =========================
            // THÊM LẠI CÂU HỎI
            // =========================
            foreach ($valid_questions as $question_id) {

                $conn->query("
                    INSERT INTO exam_questions(exam_id, question_id)
                    VALUES ('$exam_id', '$question_id')
                ");

            }

            echo "
            <script>

                alert('✅ Cập nhật đề thi thành công!');

                window.location='create_exam.php';

            </script>
            ";

            exit();

        } else {

            die("❌ Lỗi cập nhật đề thi: " . $conn->error);

        }

    }

    // ==================================================
    // THÊM MỚI ĐỀ THI
    // ==================================================
    else {

        $insert_sql = "
            INSERT INTO exams(

                title,
                subject_id,
                teacher_id,
                duration,
                total_questions,
                start_time,
                end_time

            )

            VALUES (

                '$title',
                '$subject_id',
                '$teacher_id',
                '$duration',
                '$total_questions',
                '$start_time',
                '$end_time'

            )
        ";

        if ($conn->query($insert_sql) === TRUE) {

            $new_exam_id = $conn->insert_id;

            // =========================
            // THÊM CÂU HỎI
            // =========================
            foreach ($valid_questions as $question_id) {

                $conn->query("
                    INSERT INTO exam_questions(exam_id, question_id)
                    VALUES ('$new_exam_id', '$question_id')
                ");

            }

            echo "
            <script>

                alert('✅ Tạo đề thi thành công!');

                window.location='create_exam.php';

            </script>
            ";

            exit();

        } else {

            die("❌ Lỗi khi tạo đề thi: " . $conn->error);

        }

    }

} else {

    header("Location: create_exam.php");

    exit();

}
?>