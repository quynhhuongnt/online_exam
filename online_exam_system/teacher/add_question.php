```php
<?php
include '../includes/auth.php';
include '../config/db.php';
include '../includes/header.php';

$teacher_id = $_SESSION['user_id'];
$message = "";

// Danh sách môn học
$subjects = $conn->query("SELECT * FROM subjects");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $subject_id = intval($_POST['subject_id']);
    $question_text = trim($_POST['question_text']);
    $question_type = $_POST['question_type'];
    $level = $_POST['level'];
    $score = floatval($_POST['score']);

    // ==========================
    // INSERT QUESTION
    // ==========================
    $stmt = $conn->prepare("
        INSERT INTO questions
        (subject_id, teacher_id, question_text, question_type, level, score)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "iisssd",
        $subject_id,
        $teacher_id,
        $question_text,
        $question_type,
        $level,
        $score
    );

    if ($stmt->execute()) {

        $question_id = $conn->insert_id;

        // =====================================
        // SINGLE CHOICE / MULTIPLE CHOICE
        // =====================================
        if (
            $question_type == 'single_choice'
            ||
            $question_type == 'multiple_choice'
        ) {

            if (isset($_POST['options'])) {

                foreach ($_POST['options'] as $index => $option_text) {

                    $option_text = trim($option_text);

                    if ($option_text == '') {
                        continue;
                    }

                    $is_correct = 0;

                    // SINGLE
                    if (
                        $question_type == 'single_choice'
                        &&
                        isset($_POST['correct_single'])
                    ) {

                        if ($_POST['correct_single'] == $index) {
                            $is_correct = 1;
                        }
                    }

                    // MULTIPLE
                    if (
                        $question_type == 'multiple_choice'
                        &&
                        isset($_POST['correct_multiple'])
                    ) {

                        if (in_array($index, $_POST['correct_multiple'])) {
                            $is_correct = 1;
                        }
                    }

                    $stmt_option = $conn->prepare("
                        INSERT INTO options
                        (question_id, option_text, is_correct)
                        VALUES (?, ?, ?)
                    ");

                    $stmt_option->bind_param(
                        "isi",
                        $question_id,
                        $option_text,
                        $is_correct
                    );

                    $stmt_option->execute();
                }
            }
        }

        // =====================================
        // FILL IN THE BLANK
        // =====================================
        if ($question_type == 'fill_blank') {

            $correct_answer = trim($_POST['correct_answer']);

            $stmt_fill = $conn->prepare("
                INSERT INTO fill_answers
                (question_id, correct_answer)
                VALUES (?, ?)
            ");

            $stmt_fill->bind_param(
                "is",
                $question_id,
                $correct_answer
            );

            $stmt_fill->execute();
        }

        // =====================================
        // MATCHING
        // =====================================
        if ($question_type == 'matching') {

            if (
                isset($_POST['left_item'])
                &&
                isset($_POST['right_item'])
            ) {

                foreach ($_POST['left_item'] as $i => $left) {

                    $left = trim($left);
                    $right = trim($_POST['right_item'][$i]);

                    if ($left == '' || $right == '') {
                        continue;
                    }

                    $stmt_match = $conn->prepare("
                        INSERT INTO matching_pairs
                        (question_id, left_item, right_item)
                        VALUES (?, ?, ?)
                    ");

                    $stmt_match->bind_param(
                        "iss",
                        $question_id,
                        $left,
                        $right
                    );

                    $stmt_match->execute();
                }
            }
        }

        $message = "✅ Thêm câu hỏi thành công!";

    } else {

        $message = "❌ Lỗi: " . $conn->error;
    }
}
?>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">
            Thêm câu hỏi mới
        </h2>

        <?php if ($message != ""): ?>
            <div class="alert alert-info">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <!-- SUBJECT -->
            <div class="mb-3">
                <label class="form-label">
                    Môn học
                </label>

                <select name="subject_id"
                        class="form-control"
                        required>

                    <option value="">
                        -- Chọn môn học --
                    </option>

                    <?php while($sub = $subjects->fetch_assoc()): ?>

                        <option value="<?= $sub['id'] ?>">
                            <?= htmlspecialchars($sub['subject_name']) ?>
                        </option>

                    <?php endwhile; ?>

                </select>
            </div>

            <!-- QUESTION -->
            <div class="mb-3">

                <label class="form-label">
                    Nội dung câu hỏi
                </label>

                <textarea
                    name="question_text"
                    class="form-control"
                    rows="4"
                    required
                ></textarea>

            </div>

            <!-- TYPE -->
            <div class="mb-3">

                <label class="form-label">
                    Loại câu hỏi
                </label>

                <select
                    name="question_type"
                    id="question_type"
                    class="form-control"
                    required
                    onchange="showQuestionFields()"
                >

                    <option value="">
                        -- Chọn loại --
                    </option>

                    <option value="single_choice">
                        Single Choice
                    </option>

                    <option value="multiple_choice">
                        Multiple Choice
                    </option>

                    <option value="fill_blank">
                        Fill in the Blank
                    </option>

                    <option value="matching">
                        Matching
                    </option>

                </select>
            </div>

            <!-- LEVEL -->
            <div class="mb-3">

                <label class="form-label">
                    Mức độ
                </label>

                <select name="level"
                        class="form-control">

                    <option value="easy">Dễ</option>
                    <option value="medium">Trung bình</option>
                    <option value="hard">Khó</option>

                </select>
            </div>

            <!-- SCORE -->
            <div class="mb-3">

                <label class="form-label">
                    Điểm
                </label>

                <input
                    type="number"
                    name="score"
                    class="form-control"
                    value="1"
                    step="0.5"
                >

            </div>

            <!-- CHOICE -->
            <div id="choice_fields" style="display:none;">

                <h5 class="mt-4">
                    Đáp án
                </h5>

                <?php for($i = 0; $i < 4; $i++): ?>

                    <div class="mb-2">

                        <label>
                            Đáp án <?= chr(65 + $i) ?>
                        </label>

                        <input
                            type="text"
                            name="options[<?= $i ?>]"
                            class="form-control"
                        >

                    </div>

                <?php endfor; ?>

                <!-- SINGLE -->
                <div id="single_correct"
                     style="display:none;"
                     class="mb-3">

                    <label>
                        Đáp án đúng
                    </label>

                    <select name="correct_single"
                            class="form-control">

                        <option value="0">A</option>
                        <option value="1">B</option>
                        <option value="2">C</option>
                        <option value="3">D</option>

                    </select>

                </div>

                <!-- MULTIPLE -->
                <div id="multiple_correct"
                     style="display:none;"
                     class="mb-3">

                    <label>
                        Đáp án đúng
                    </label>

                    <br>

                    <?php for($i = 0; $i < 4; $i++): ?>

                        <label class="me-3">

                            <input
                                type="checkbox"
                                name="correct_multiple[]"
                                value="<?= $i ?>"
                            >

                            <?= chr(65 + $i) ?>

                        </label>

                    <?php endfor; ?>

                </div>

            </div>

            <!-- FILL -->
            <div id="fill_fields"
                 style="display:none;">

                <h5 class="mt-4">
                    Đáp án đúng
                </h5>

                <input
                    type="text"
                    name="correct_answer"
                    class="form-control"
                >

            </div>

            <!-- MATCH -->
            <div id="matching_fields"
                 style="display:none;">

                <h5 class="mt-4">
                    Các cặp ghép
                </h5>

                <?php for($i = 0; $i < 4; $i++): ?>

                    <div class="row mb-2">

                        <div class="col-md-6">

                            <input
                                type="text"
                                name="left_item[]"
                                class="form-control"
                                placeholder="Vế trái"
                            >

                        </div>

                        <div class="col-md-6">

                            <input
                                type="text"
                                name="right_item[]"
                                class="form-control"
                                placeholder="Vế phải"
                            >

                        </div>

                    </div>

                <?php endfor; ?>

            </div>

            <button type="submit"
                    class="btn btn-primary mt-4">

                Lưu câu hỏi

            </button>

        </form>

    </div>

</div>

<script>

function showQuestionFields(){

    let type =
        document.getElementById("question_type").value;

    document.getElementById("choice_fields").style.display = "none";
    document.getElementById("fill_fields").style.display = "none";
    document.getElementById("matching_fields").style.display = "none";
    document.getElementById("single_correct").style.display = "none";
    document.getElementById("multiple_correct").style.display = "none";

    if(type === "single_choice"){

        document.getElementById("choice_fields").style.display = "block";
        document.getElementById("single_correct").style.display = "block";
    }

    if(type === "multiple_choice"){

        document.getElementById("choice_fields").style.display = "block";
        document.getElementById("multiple_correct").style.display = "block";
    }

    if(type === "fill_blank"){

        document.getElementById("fill_fields").style.display = "block";
    }

    if(type === "matching"){

        document.getElementById("matching_fields").style.display = "block";
    }
}

</script>

<?php include '../includes/footer.php'; ?>
```
