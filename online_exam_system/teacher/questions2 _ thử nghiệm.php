<?php
include '../includes/auth.php';
include '../includes/role_check.php';
requireRole(['teacher']);

include '../config/db.php';
include '../includes/header.php';

$teacher_id = $_SESSION['user_id'];

$message = "";

// ==========================
// EDIT MODE
// ==========================
$is_edit = false;

$question = null;

$options_data = [];
$fill_answer_data = "";
$matching_data = [];

if (isset($_GET['id'])) {

    $question_id = intval($_GET['id']);

    $sql = "
        SELECT *
        FROM questions
        WHERE id = $question_id
        AND teacher_id = $teacher_id
        LIMIT 1
    ";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {

        $question = $result->fetch_assoc();

        $is_edit = true;

        // ==========================
        // OPTIONS
        // ==========================
        if (
            $question['question_type'] == 'single_choice'
            ||
            $question['question_type'] == 'multiple_choice'
        ) {

            $opt_sql = "
                SELECT *
                FROM options
                WHERE question_id = $question_id
                ORDER BY id ASC
            ";

            $opt_result = $conn->query($opt_sql);

            while($opt = $opt_result->fetch_assoc()) {

                $options_data[] = $opt;

            }
        }

        // ==========================
        // FILL BLANK
        // ==========================
        if ($question['question_type'] == 'fill_blank') {

            $fill_sql = "
                SELECT *
                FROM fill_answers
                WHERE question_id = $question_id
                LIMIT 1
            ";

            $fill_result = $conn->query($fill_sql);

            if ($fill_result && $fill_result->num_rows > 0) {

                $fill_row = $fill_result->fetch_assoc();

                $fill_answer_data =
                    $fill_row['correct_answer'];

            }
        }

        // ==========================
        // MATCHING
        // ==========================
        if ($question['question_type'] == 'matching') {

            $match_sql = "
                SELECT *
                FROM matching_pairs
                WHERE question_id = $question_id
                ORDER BY id ASC
            ";

            $match_result = $conn->query($match_sql);

            while($match = $match_result->fetch_assoc()) {

                $matching_data[] = $match;

            }
        }

    } else {

        die("Không tìm thấy câu hỏi!");

    }
}

// ==========================
// SUBJECTS
// ==========================
$subjects = $conn->query("
    SELECT *
    FROM subjects
    ORDER BY subject_name ASC
");
?>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="mb-4">

            <?= $is_edit
                ? '✏️ Sửa đáp án'
                : '➕ Thêm câu hỏi mới'
            ?>

        </h2>

        <form method="POST"
              action="<?= $is_edit
                            ? 'update_answer.php'
                            : 'save_question.php'
                        ?>">

            <?php if ($is_edit): ?>

                <input type="hidden"
                       name="question_id"
                       value="<?= $question['id'] ?>">

            <?php endif; ?>

            <!-- SUBJECT -->
            <div class="mb-3">

                <label class="form-label">

                    Môn học

                </label>

                <select
                    name="subject_id"
                    class="form-control"
                    required
                    <?= $is_edit ? 'disabled' : '' ?>
                >

                    <option value="">
                        -- Chọn môn học --
                    </option>

                    <?php while($sub = $subjects->fetch_assoc()): ?>

                        <option value="<?= $sub['id'] ?>"

                            <?php
                            if (
                                $is_edit &&
                                $question['subject_id'] == $sub['id']
                            ) {
                                echo 'selected';
                            }
                            ?>

                        >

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
                    <?= $is_edit ? 'readonly' : '' ?>
                ><?= $is_edit
                        ? htmlspecialchars($question['question_text'])
                        : ''
                    ?></textarea>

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
                    <?= $is_edit ? 'disabled' : '' ?>
                >

                    <option value="">
                        -- Chọn loại --
                    </option>

                    <option value="single_choice"
                        <?= (
                            $is_edit &&
                            $question['question_type']
                            == 'single_choice'
                        ) ? 'selected' : '' ?>
                    >
                        Single Choice
                    </option>

                    <option value="multiple_choice"
                        <?= (
                            $is_edit &&
                            $question['question_type']
                            == 'multiple_choice'
                        ) ? 'selected' : '' ?>
                    >
                        Multiple Choice
                    </option>

                    <option value="fill_blank"
                        <?= (
                            $is_edit &&
                            $question['question_type']
                            == 'fill_blank'
                        ) ? 'selected' : '' ?>
                    >
                        Fill in the Blank
                    </option>

                    <option value="matching"
                        <?= (
                            $is_edit &&
                            $question['question_type']
                            == 'matching'
                        ) ? 'selected' : '' ?>
                    >
                        Matching
                    </option>

                </select>

            </div>

            <!-- LEVEL -->
            <div class="mb-3">

                <label class="form-label">

                    Mức độ

                </label>

                <select
                    name="level"
                    class="form-control"
                    <?= $is_edit ? 'disabled' : '' ?>
                >

                    <option value="easy"
                        <?= (
                            $is_edit &&
                            $question['level'] == 'easy'
                        ) ? 'selected' : '' ?>
                    >
                        Dễ
                    </option>

                    <option value="medium"
                        <?= (
                            $is_edit &&
                            $question['level'] == 'medium'
                        ) ? 'selected' : '' ?>
                    >
                        Trung bình
                    </option>

                    <option value="hard"
                        <?= (
                            $is_edit &&
                            $question['level'] == 'hard'
                        ) ? 'selected' : '' ?>
                    >
                        Khó
                    </option>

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
                    step="0.5"
                    value="<?= $is_edit
                                ? $question['score']
                                : 1
                            ?>"
                    <?= $is_edit ? 'readonly' : '' ?>
                >

            </div>

            <!-- CHOICE -->
            <div id="choice_fields"
                 style="display:none;">

                <h5 class="mt-4">

                    Đáp án

                </h5>

                <?php
                if ($is_edit) {

                    foreach ($options_data as $index => $opt) {
                ?>

                    <div class="mb-3 border rounded p-3">

                        <label>

                            Đáp án <?= chr(65 + $index) ?>

                        </label>

                        <input
                            type="text"
                            name="option_text[<?= $opt['id'] ?>]"
                            class="form-control"
                            value="<?= htmlspecialchars($opt['option_text']) ?>"
                        >

                        <div class="mt-2">

                            <?php
                            if (
                                $question['question_type']
                                == 'single_choice'
                            ) {
                            ?>

                                <input
                                    type="radio"
                                    name="correct_option"
                                    value="<?= $opt['id'] ?>"
                                    <?= $opt['is_correct']
                                        ? 'checked'
                                        : ''
                                    ?>
                                >

                            <?php
                            } else {
                            ?>

                                <input
                                    type="checkbox"
                                    name="correct_options[]"
                                    value="<?= $opt['id'] ?>"
                                    <?= $opt['is_correct']
                                        ? 'checked'
                                        : ''
                                    ?>
                                >

                            <?php } ?>

                            Đáp án đúng

                        </div>

                    </div>

                <?php
                    }

                } else {

                    for($i = 0; $i < 4; $i++) {
                ?>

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

                <?php
                    }
                ?>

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

                <?php } ?>

            </div>

            <!-- FILL -->
            <div id="fill_fields"
                 style="display:none;">

                <h5 class="mt-4">

                    Đáp án đúng

                </h5>

                <input
                    type="text"
                    name="fill_answer"
                    class="form-control"
                    value="<?= $is_edit
                                ? htmlspecialchars($fill_answer_data)
                                : ''
                            ?>"
                >

            </div>

            <!-- MATCH -->
            <div id="matching_fields"
                 style="display:none;">

                <h5 class="mt-4">

                    Các cặp ghép

                </h5>

                <?php
                if ($is_edit) {

                    foreach ($matching_data as $pair) {
                ?>

                    <div class="row mb-2">

                        <div class="col-md-6">

                            <input
                                type="text"
                                class="form-control"
                                value="<?= htmlspecialchars($pair['left_item']) ?>"
                                readonly
                            >

                        </div>

                        <div class="col-md-6">

                            <input
                                type="text"
                                name="right_item[<?= $pair['id'] ?>]"
                                class="form-control"
                                value="<?= htmlspecialchars($pair['right_item']) ?>"
                            >

                        </div>

                    </div>

                <?php
                    }

                } else {

                    for($i = 0; $i < 4; $i++) {
                ?>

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

                <?php
                    }
                }
                ?>

            </div>

            <button type="submit"
                    class="btn btn-primary mt-4">

                <?= $is_edit
                    ? '💾 Cập nhật đáp án'
                    : '💾 Lưu câu hỏi'
                ?>

            </button>

            <a href="questions.php"
               class="btn btn-secondary mt-4">

               ← Quay lại

            </a>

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

    let single =
        document.getElementById("single_correct");

    let multiple =
        document.getElementById("multiple_correct");

    if(single){
        single.style.display = "none";
    }

    if(multiple){
        multiple.style.display = "none";
    }

    if(type === "single_choice"){

        document.getElementById("choice_fields").style.display = "block";

        if(single){
            single.style.display = "block";
        }
    }

    if(type === "multiple_choice"){

        document.getElementById("choice_fields").style.display = "block";

        if(multiple){
            multiple.style.display = "block";
        }
    }

    if(type === "fill_blank"){

        document.getElementById("fill_fields").style.display = "block";
    }

    if(type === "matching"){

        document.getElementById("matching_fields").style.display = "block";
    }
}

window.onload = function(){

    showQuestionFields();

};

</script>

<?php include '../includes/footer.php'; ?>