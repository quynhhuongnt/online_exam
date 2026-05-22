<?php

include '../includes/auth.php';
include '../includes/role_check.php';

requireRole(['student']);

include '../config/db.php';
include '../includes/header.php';

$user_id   = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];

date_default_timezone_set('Asia/Ho_Chi_Minh');

$now = time();

$stmt = $conn->prepare("
SELECT 
    e.id,
    e.title,
    e.description,
    e.duration,
    e.start_time,
    e.end_time,

    s.subject_name,

    (
        SELECT COUNT(*) 
        FROM exam_questions eq 
        WHERE eq.exam_id = e.id
    ) AS total_questions,

    (
        SELECT ea.id
        FROM exam_attempts ea
        WHERE ea.exam_id = e.id
        AND ea.student_id = ?
        ORDER BY ea.id DESC
        LIMIT 1
    ) AS attempt_id,

    (
        SELECT ea.submit_time
        FROM exam_attempts ea
        WHERE ea.exam_id = e.id
        AND ea.student_id = ?
        ORDER BY ea.id DESC
        LIMIT 1
    ) AS submit_time

FROM exams e

JOIN subjects s
ON e.subject_id = s.id

WHERE e.deleted = 0

ORDER BY e.id DESC
");

$stmt->bind_param("ii", $user_id, $user_id);

$stmt->execute();

$result = $stmt->get_result();

?>

<div class="container mt-5">

    <!-- HEADER -->
    <div class="mb-4">

        <h2 class="fw-bold">
            📝 Danh sách đề thi
        </h2>

        <p class="text-muted">

            Xin chào
            <strong>
                <?= htmlspecialchars($full_name) ?>
            </strong>

        </p>

    </div>


    <!-- LIST EXAMS -->
    <div class="row g-4">

    <?php while($exam = $result->fetch_assoc()): ?>

    <?php

    $start = strtotime($exam['start_time']);

    $end = strtotime($exam['end_time']);

    $isNotStarted = $now < $start;

    $isExpired = $now > $end;

    ?>

        <div class="col-md-4">

            <div class="card shadow border-0 rounded-4 h-100">

                <div class="card-body d-flex flex-column">

                    <!-- SUBJECT + STATUS -->
                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <span class="badge bg-dark">

                            <?= htmlspecialchars($exam['subject_name']) ?>

                        </span>

                        <?php if($exam['submit_time']): ?>

                            <span class="badge bg-success">

                                Đã nộp

                            </span>

                        <?php elseif($exam['attempt_id']): ?>

                            <span class="badge bg-warning text-dark">

                                Đang làm

                            </span>

                        <?php else: ?>

                            <span class="badge bg-primary">

                                Mới

                            </span>

                        <?php endif; ?>

                    </div>


                    <!-- TITLE -->
                    <h5 class="fw-bold mb-3">

                        <?= htmlspecialchars($exam['title']) ?>

                    </h5>


                    <!-- DESCRIPTION -->
                    <p class="text-muted flex-grow-1">

                        <?= htmlspecialchars(
                            $exam['description']
                            ?: 'Không có mô tả'
                        ) ?>

                    </p>


                    <!-- INFO -->
                    <div class="mb-3">

                        <p class="mb-2">

                            ⏱
                            <?= $exam['duration'] ?> phút

                        </p>

                        <p class="mb-2">

                            📌
                            <?= $exam['total_questions'] ?> câu hỏi

                        </p>

                        <p class="mb-2 text-muted">

                            🕒
                            <?= date(
                                "d/m/Y H:i",
                                strtotime($exam['start_time'])
                            ) ?>

                        </p>

                        <p class="text-muted">

                            🔒
                            <?= date(
                                "d/m/Y H:i",
                                strtotime($exam['end_time'])
                            ) ?>

                        </p>

                    </div>


                    <!-- BUTTON -->
                    <div class="mt-auto">

                    <?php if($exam['total_questions'] <= 0): ?>

                        <button
                            class="btn btn-dark w-100"
                            disabled
                        >

                            Chưa có câu hỏi

                        </button>

                    <?php elseif($isNotStarted): ?>

                        <button
                            class="btn btn-info w-100"
                            disabled
                        >

                            Chưa mở đề

                        </button>

                    <?php elseif($isExpired): ?>

                        <button
                            class="btn btn-danger w-100"
                            disabled
                        >

                            Đã hết hạn

                        </button>

                    <?php elseif(!empty($exam['submit_time'])): ?>

                        <a
                            href="result.php?attempt_id=<?= $exam['attempt_id'] ?>"
                            class="btn btn-success w-100"
                        >

                            Xem kết quả

                        </a>

                    <?php else: ?>

                        <a
                            href="take_exam.php?id=<?= $exam['id'] ?>"
                            class="btn btn-primary w-100"
                        >

                            <?= $exam['attempt_id']
                            ? "Tiếp tục làm bài"
                            : "Bắt đầu làm bài" ?>

                        </a>

                    <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    <?php endwhile; ?>

    </div>

</div>

<?php include '../includes/footer.php'; ?>