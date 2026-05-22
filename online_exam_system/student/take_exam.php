<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['student']);

include '../config/db.php';
include '../includes/header.php';

if (!isset($_GET['id'])) {
    die("Thiếu mã đề thi!");
}

$exam_id = intval($_GET['id']);
$student_id = $_SESSION['user_id'];

// =========================
// CHECK ĐÃ NỘP
// =========================
$check = $conn->query("
SELECT id FROM exam_attempts
WHERE exam_id='$exam_id'
AND student_id='$student_id'
AND submit_time IS NOT NULL
LIMIT 1
");

if ($check->num_rows > 0) {
    echo "
    <script>
        alert('Bạn đã làm bài thi này!');
        window.location='history.php';
    </script>
    ";
    exit();
}

// =========================
// LẤY ĐỀ
// =========================
$exam = $conn->query("
SELECT * FROM exams
WHERE id='$exam_id'
")->fetch_assoc();

if (!$exam) {
    die("Không tìm thấy đề thi!");
}

// =========================
// ATTEMPT
// =========================
$attempt_rs = $conn->query("
SELECT *
FROM exam_attempts
WHERE exam_id='$exam_id'
AND student_id='$student_id'
AND submit_time IS NULL
LIMIT 1
");

if ($attempt_rs->num_rows > 0) {

    $attempt = $attempt_rs->fetch_assoc();
    $attempt_id = $attempt['id'];
    $start_time = $attempt['start_time'];

} else {

    $conn->query("
    INSERT INTO exam_attempts(
        exam_id,
        student_id,
        start_time,
        score,
        correct_count,
        wrong_count
    )
    VALUES(
        '$exam_id',
        '$student_id',
        NOW(),
        0,
        0,
        0
    )
    ");

    $attempt_id = $conn->insert_id;
    $start_time = date('Y-m-d H:i:s');
}

// =========================
// QUESTIONS
// =========================
$questions = $conn->query("
SELECT q.*
FROM exam_questions eq
JOIN questions q ON eq.question_id=q.id
WHERE eq.exam_id='$exam_id'
ORDER BY eq.id ASC
");

// =========================
// TIME
// =========================
$duration_seconds = $exam['duration'] * 60;

$elapsed = time() - strtotime($start_time);

$remaining = $duration_seconds - $elapsed;

if ($remaining < 0) {
    $remaining = 0;
}

// =========================
// SAVED ANSWERS
// =========================
$saved_answers = [];

$ans_rs = $conn->query("
SELECT *
FROM student_answers
WHERE attempt_id='$attempt_id'
");

while ($a = $ans_rs->fetch_assoc()) {
    $saved_answers[$a['question_id']] = $a['answer'];
}
?>

<div class="container mt-4">

    <div class="card shadow p-4 mb-4">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h2><?= htmlspecialchars($exam['title']) ?></h2>

                <p>
                    Thời gian:
                    <strong><?= $exam['duration'] ?> phút</strong>
                </p>

                <p>
                    Số câu:
                    <strong><?= $exam['total_questions'] ?></strong>
                </p>

            </div>

            <div class="bg-danger text-white p-3 rounded text-center">

                <h5>Thời gian</h5>

                <div id="countdown" class="fs-3 fw-bold">
                    --:--
                </div>

            </div>

        </div>

    </div>

    <form action="submit_exam.php" method="POST" id="examForm">

        <input type="hidden" name="attempt_id" value="<?= $attempt_id ?>">

        <?php
        $stt = 1;

        while ($q = $questions->fetch_assoc()):

            $qid = $q['id'];
            $saved = $saved_answers[$qid] ?? '';
        ?>

        <div class="card shadow-sm mb-4 p-4">

            <h5>
                Câu <?= $stt ?>:
                <?= htmlspecialchars($q['question_text']) ?>
            </h5>

            <p>
                <span class="badge bg-primary">
                    <?= $q['score'] ?> điểm
                </span>
            </p>

            <!-- SINGLE -->
            <?php if ($q['question_type'] == 'single_choice'): ?>

                <?php
                $options = $conn->query("
                    SELECT *
                    FROM options
                    WHERE question_id='$qid'
                ");

                while ($op = $options->fetch_assoc()):
                ?>

                <div class="form-check mb-2">

                    <input type="radio"
                           class="form-check-input"
                           name="answers[<?= $qid ?>]"
                           value="<?= $op['id'] ?>"
                           <?= ($saved == $op['id']) ? 'checked' : '' ?>>

                    <label class="form-check-label">
                        <?= htmlspecialchars($op['option_text']) ?>
                    </label>

                </div>

                <?php endwhile; ?>

            <?php endif; ?>

            <!-- MULTIPLE -->
            <?php if ($q['question_type'] == 'multiple_choice'): ?>

                <?php
                $saved_multi = !empty($saved)
                    ? json_decode($saved, true)
                    : [];

                $options = $conn->query("
                    SELECT *
                    FROM options
                    WHERE question_id='$qid'
                ");

                while ($op = $options->fetch_assoc()):
                ?>

                <div class="form-check mb-2">

                    <input type="checkbox"
                           class="form-check-input"
                           name="answers[<?= $qid ?>][]"
                           value="<?= $op['id'] ?>"
                           <?= in_array($op['id'], $saved_multi) ? 'checked' : '' ?>>

                    <label class="form-check-label">
                        <?= htmlspecialchars($op['option_text']) ?>
                    </label>

                </div>

                <?php endwhile; ?>

            <?php endif; ?>

            <!-- FILL -->
            <?php if ($q['question_type'] == 'fill_blank'): ?>

                <input type="text"
                       class="form-control"
                       name="answers[<?= $qid ?>]"
                       value="<?= htmlspecialchars($saved) ?>"
                       placeholder="Nhập đáp án...">

            <?php endif; ?>

            <!-- MATCHING -->
            <?php if ($q['question_type'] == 'matching'): ?>

                <?php
                $pairs = $conn->query("
                    SELECT *
                    FROM matching_pairs
                    WHERE question_id='$qid'
                ");

                $left = [];
                $right = [];

                while ($p = $pairs->fetch_assoc()) {
                    $left[] = $p['left_item'];
                    $right[] = $p['right_item'];
                }

                shuffle($right);
                ?>

                <div class="row mt-3">

                    <!-- LEFT -->
                    <div class="col-md-6">

                        <h6>Cột A</h6>

                        <?php foreach ($left as $i => $item): ?>

                            <div class="border p-2 mb-2 bg-light drag-item"
                                 draggable="true"
                                 data-question="<?= $qid ?>"
                                 data-left="<?= $i ?>"
                                 style="cursor:grab;">

                                <?= htmlspecialchars($item) ?>

                            </div>

                        <?php endforeach; ?>

                    </div>

                    <!-- RIGHT -->
                    <div class="col-md-6">

                        <h6>Cột B</h6>

                        <?php foreach ($right as $j => $item): ?>

                            <div class="border p-3 mb-2 drop-zone"
                                 data-question="<?= $qid ?>"
                                 data-right="<?= $j ?>"
                                 style="min-height:60px;">

                                <?= htmlspecialchars($item) ?>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

                <input type="hidden"
                       name="answers[<?= $qid ?>]"
                       id="match_<?= $qid ?>">

            <?php endif; ?>

        </div>

        <?php
        $stt++;
        endwhile;
        ?>

        <div class="text-center mb-5">

            <button class="btn btn-success btn-lg">
                Nộp bài
            </button>

            <a href="available_exams.php"
               class="btn btn-secondary btn-lg">
                Quay lại
            </a>

        </div>

    </form>

</div>

<script>
let timeLeft = <?= $remaining ?>;

const countdownEl = document.getElementById('countdown');

function updateCountdown() {

    let minutes = Math.floor(timeLeft / 60);
    let seconds = timeLeft % 60;

    countdownEl.innerHTML =
        String(minutes).padStart(2, '0') + ':' +
        String(seconds).padStart(2, '0');

    if (timeLeft <= 0) {
        document.getElementById('examForm').submit();
        return;
    }

    timeLeft--;
}

updateCountdown();
setInterval(updateCountdown, 1000);

// =========================
// MATCHING DRAG DROP
// =========================
let currentLeft = null;
let currentQuestion = null;

document.addEventListener("dragstart", function(e) {

    if (e.target.classList.contains("drag-item")) {

        currentLeft = e.target.dataset.left;
        currentQuestion = e.target.dataset.question;
    }
});

document.addEventListener("dragover", function(e) {

    if (e.target.classList.contains("drop-zone")) {
        e.preventDefault();
    }
});

document.addEventListener("drop", function(e) {

    if (!e.target.classList.contains("drop-zone")) {
        return;
    }

    e.preventDefault();

    let right = e.target.dataset.right;
    let qid = e.target.dataset.question;

    let input = document.getElementById("match_" + qid);

    let data = input.value
        ? JSON.parse(input.value)
        : {pairs: []};

    // xóa match cũ
    data.pairs = data.pairs.filter(
        p => p.left !== currentLeft
    );

    data.pairs.push({
        left: currentLeft,
        right: right
    });

    input.value = JSON.stringify(data);

    e.target.innerHTML += `
        <div class="text-success mt-2">
            ✔ Đã ghép
        </div>
    `;
});
</script>

<?php include '../includes/footer.php'; ?>