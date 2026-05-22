```php
<?php

include '../includes/auth.php';
include '../includes/role_check.php';

requireRole(['teacher']);

include '../config/db.php';
include '../includes/header.php';

$teacher_id = $_SESSION['user_id'];

// ==============================
// SUBJECTS
// ==============================
$subjects = $conn->query("
    SELECT *
    FROM subjects
    ORDER BY subject_name ASC
");

// ==============================
// EXAMS
// ==============================
$stmt = $conn->prepare("
    SELECT
        e.*,
        s.subject_name
    FROM exams e
    JOIN subjects s
        ON e.subject_id = s.id
    WHERE e.teacher_id = ?
    ORDER BY e.id DESC
");

$stmt->bind_param("i", $teacher_id);
$stmt->execute();

$exam_result = $stmt->get_result();

?>

<div class="container mt-5">

    <!-- ========================= -->
    <!-- CREATE EXAM -->
    <!-- ========================= -->
    <div class="card shadow-lg border-0 rounded-4 p-4 mb-5">

        <h2 class="fw-bold mb-4">
            📝 Tạo đề thi mới
        </h2>

        <form
            action="save_exam.php"
            method="POST"
            onsubmit="return validateExamForm()"
        >

            <!-- TITLE -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Tên đề thi
                </label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    placeholder="Ví dụ: Đề kiểm tra giữa kỳ"
                    required
                >

            </div>

            <!-- DESCRIPTION -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Mô tả đề thi
                </label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="3"
                    placeholder="Mô tả ngắn về đề thi..."
                ></textarea>

            </div>

            <!-- SUBJECT -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Môn học
                </label>

                <select
                    name="subject_id"
                    id="subject_id"
                    class="form-select"
                    required
                    onchange="loadQuestions()"
                >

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

            <!-- DURATION -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Thời gian làm bài (phút)
                </label>

                <input
                    type="number"
                    name="duration"
                    class="form-control"
                    min="1"
                    value="30"
                    required
                >

            </div>

            <!-- START -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Thời gian bắt đầu
                </label>

                <input
                    type="datetime-local"
                    name="start_time"
                    id="start_time"
                    class="form-control"
                    required
                >

            </div>

            <!-- END -->
            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Thời gian kết thúc
                </label>

                <input
                    type="datetime-local"
                    name="end_time"
                    id="end_time"
                    class="form-control"
                    required
                >

            </div>

            <hr>

            <!-- QUESTIONS -->
            <div class="mb-3">

                <h4 class="fw-bold">
                    📚 Chọn câu hỏi
                </h4>

                <p class="text-muted">
                    Chọn môn học để tải danh sách câu hỏi.
                </p>

                <div
                    id="question_list"
                    class="border rounded-4 p-3 bg-light"
                >

                    <p class="text-muted mb-0">
                        Chưa có dữ liệu câu hỏi...
                    </p>

                </div>

            </div>

            <!-- BUTTON -->
            <button
                type="submit"
                class="btn btn-success px-4"
            >

                💾 Lưu đề thi

            </button>

            <a
                href="dashboard.php"
                class="btn btn-secondary px-4"
            >

                ← Quay lại

            </a>

        </form>

    </div>

    <!-- ========================= -->
    <!-- EXAM LIST -->
    <!-- ========================= -->
    <div class="card shadow-lg border-0 rounded-4 p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2 class="fw-bold mb-0">
                📋 Danh sách đề thi
            </h2>

        </div>

        <div class="table-responsive">

            <table class="table table-hover table-bordered align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>
                        <th>Tên đề</th>
                        <th>Môn học</th>
                        <th>Thời gian</th>
                        <th>Số câu</th>
                        <th>Bắt đầu</th>
                        <th>Kết thúc</th>
                        <th>Trạng thái</th>
                        <th width="220">Thao tác</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if($exam_result->num_rows > 0): ?>

                        <?php while($exam = $exam_result->fetch_assoc()): ?>

                            <?php

                            $now = date('Y-m-d H:i:s');

                            if($now < $exam['start_time']){

                                $status =
                                    "<span class='badge bg-warning text-dark'>
                                        Sắp mở
                                     </span>";

                            }elseif($now > $exam['end_time']){

                                $status =
                                    "<span class='badge bg-secondary'>
                                        Đã đóng
                                     </span>";

                            }else{

                                $status =
                                    "<span class='badge bg-success'>
                                        Đang mở
                                     </span>";
                            }

                            ?>

                            <tr>

                                <td>
                                    <?= $exam['id'] ?>
                                </td>

                                <td>

                                    <strong>
                                        <?= htmlspecialchars($exam['title']) ?>
                                    </strong>

                                </td>

                                <td>
                                    <?= htmlspecialchars($exam['subject_name']) ?>
                                </td>

                                <td>
                                    <?= $exam['duration'] ?> phút
                                </td>

                                <td>
                                    <?= $exam['total_questions'] ?>
                                </td>

                                <td>

                                    <?= date(
                                        "d/m/Y H:i",
                                        strtotime($exam['start_time'])
                                    ) ?>

                                </td>

                                <td>

                                    <?= date(
                                        "d/m/Y H:i",
                                        strtotime($exam['end_time'])
                                    ) ?>

                                </td>

                                <td>
                                    <?= $status ?>
                                </td>

                                <td>

                                    <a
                                        href="view_exam_questions.php?id=<?= $exam['id'] ?>"
                                        class="btn btn-info btn-sm"
                                    >

                                        Xem

                                    </a>

                                    <a
                                        href="edit_exam.php?id=<?= $exam['id'] ?>"
                                        class="btn btn-warning btn-sm"
                                    >

                                        Sửa

                                    </a>

                                    <a
                                        href="delete_exam.php?id=<?= $exam['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Bạn chắc chắn muốn xóa?')"
                                    >

                                        Xóa

                                    </a>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="9"
                                class="text-center text-danger"
                            >

                                Chưa có đề thi nào.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>

// =====================================
// LOAD QUESTIONS
// =====================================
function loadQuestions(){

    const subjectId =
        document.getElementById("subject_id").value;

    const questionList =
        document.getElementById("question_list");

    if(subjectId === ""){

        questionList.innerHTML =
            "<p class='text-muted'>Chưa có dữ liệu...</p>";

        return;
    }

    questionList.innerHTML =
        "<p class='text-primary'>Đang tải câu hỏi...</p>";

    fetch(
        "load_questions.php?subject_id=" + subjectId
    )

    .then(response => response.text())

    .then(data => {

        questionList.innerHTML = data;

    })

    .catch(error => {

        questionList.innerHTML =
            "<p class='text-danger'>Lỗi tải dữ liệu!</p>";
    });
}

// =====================================
// VALIDATE TIME
// =====================================
function validateExamForm(){

    const start =
        document.getElementById("start_time").value;

    const end =
        document.getElementById("end_time").value;

    if(start >= end){

        alert(
            "Thời gian kết thúc phải lớn hơn thời gian bắt đầu!"
        );

        return false;
    }

    return true;
}

</script>

<?php include '../includes/footer.php'; ?>
```
