<?php

include '../includes/auth.php';
include '../includes/role_check.php';

requireRole(['admin']);

include '../config/db.php';
include '../includes/header.php';


// ======================================
// THÊM CỘT deleted NẾU CHƯA CÓ
// ======================================

$checkColumn = $conn->query("
    SHOW COLUMNS 
    FROM subjects 
    LIKE 'deleted'
");

if($checkColumn->num_rows == 0){

    $conn->query("
        ALTER TABLE subjects
        ADD deleted TINYINT(1) DEFAULT 0
    ");
}


// ======================================
// THÊM MÔN HỌC
// ======================================

if($_SERVER['REQUEST_METHOD'] == 'POST'
&& isset($_POST['subject_name'])){

    $subject_name = trim($_POST['subject_name']);

    if($subject_name != ''){

        $stmt = $conn->prepare("
            INSERT INTO subjects(subject_name)
            VALUES(?)
        ");

        $stmt->bind_param("s", $subject_name);

        $stmt->execute();

        echo "
        <script>
            alert('Thêm môn học thành công!');
            window.location='subjects.php';
        </script>
        ";

        exit();
    }
}


// ======================================
// ẨN MÔN HỌC
// ======================================

if(isset($_GET['hide'])){

    $id = intval($_GET['hide']);

    $conn->query("
        UPDATE subjects
        SET deleted = 1
        WHERE id = $id
    ");

    echo "
    <script>
        alert('Đã ẩn môn học!');
        window.location='subjects.php';
    </script>
    ";

    exit();
}


// ======================================
// HỦY ẨN MÔN HỌC
// ======================================

if(isset($_GET['restore'])){

    $id = intval($_GET['restore']);

    $conn->query("
        UPDATE subjects
        SET deleted = 0
        WHERE id = $id
    ");

    echo "
    <script>
        alert('Đã khôi phục môn học!');
        window.location='subjects.php';
    </script>
    ";

    exit();
}


// ======================================
// DANH SÁCH MÔN HỌC
// ======================================

$result = $conn->query("
    SELECT *
    FROM subjects
    ORDER BY deleted ASC, id DESC
");

?>


<div class="container mt-5">

    <div class="card shadow border-0 rounded-4 p-4">


        <!-- HEADER -->

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1">
                    📚 Quản lý môn học
                </h2>

                <p class="text-muted mb-0">
                    Thêm, chỉnh sửa và quản lý môn học trong hệ thống
                </p>

            </div>

            <a href="dashboard.php"
               class="btn btn-secondary rounded-pill px-4">

                ← Dashboard

            </a>

        </div>


        <!-- FORM -->

        <div class="card border-0 bg-light rounded-4 p-4 mb-4">

            <form method="POST">

                <div class="row g-3 align-items-center">

                    <div class="col-md-9">

                        <label class="form-label fw-semibold">
                            Tên môn học
                        </label>

                        <input
                            type="text"
                            name="subject_name"
                            class="form-control form-control-lg"
                            placeholder="Ví dụ: Toán học, Tiếng Anh..."
                            required
                        >

                    </div>

                    <div class="col-md-3">

                        <label class="form-label opacity-0">
                            Button
                        </label>

                        <button
                            type="submit"
                            class="btn btn-primary btn-lg w-100 rounded-3"
                        >

                            ➕ Thêm môn học

                        </button>

                    </div>

                </div>

            </form>

        </div>


        <!-- TABLE -->

        <div class="table-responsive">

            <table class="table align-middle table-hover">

                <thead class="table-dark">

                    <tr>

                        <th width="80">
                            ID
                        </th>

                        <th>
                            Tên môn học
                        </th>

                        <th width="140">
                            Trạng thái
                        </th>

                        <th width="260">
                            Thao tác
                        </th>

                    </tr>

                </thead>

                <tbody>

                <?php if($result && $result->num_rows > 0): ?>

                    <?php while($row = $result->fetch_assoc()): ?>

                        <tr 
                            class="<?= $row['deleted'] ? 'table-secondary' : '' ?>"
                        >

                            <td>

                                <span class="fw-bold">
                                    #<?= $row['id'] ?>
                                </span>

                            </td>

                            <td>

                                <div class="fw-semibold">

                                    <?= htmlspecialchars($row['subject_name']) ?>

                                </div>

                            </td>


                            <!-- STATUS -->

                            <td>

                                <?php if($row['deleted']): ?>

                                    <span class="badge bg-danger">
                                        Đã ẩn
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-success">
                                        Hoạt động
                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- ACTION -->

                            <td>

                                <div class="d-flex gap-2 flex-wrap">

                                    <!-- EDIT -->

                                    <a
                                        href="edit_subject.php?id=<?= $row['id'] ?>"
                                        class="btn btn-warning btn-sm rounded-pill px-3"
                                    >

                                        ✏️ Sửa

                                    </a>


                                    <?php if(!$row['deleted']): ?>

                                        <!-- HIDE -->

                                        <a
                                            href="subjects.php?hide=<?= $row['id'] ?>"
                                            class="btn btn-danger btn-sm rounded-pill px-3"

                                            onclick="return confirm(
                                                'Bạn có chắc muốn ẩn môn học này?'
                                            )"
                                        >

                                            🗑️ Ẩn

                                        </a>

                                    <?php else: ?>

                                        <!-- RESTORE -->

                                        <a
                                            href="subjects.php?restore=<?= $row['id'] ?>"
                                            class="btn btn-success btn-sm rounded-pill px-3"
                                        >

                                            ♻️ Khôi phục

                                        </a>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="4"
                            class="text-center py-5 text-muted">

                            Chưa có môn học nào

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<?php include '../includes/footer.php'; ?>