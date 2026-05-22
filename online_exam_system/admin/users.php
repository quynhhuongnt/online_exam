<?php
include '../includes/auth.php';
include '../includes/role_check.php';

requireRole(['admin']);

include '../config/db.php';
include '../includes/header.php';

$sql = "SELECT * FROM users ORDER BY id DESC";

$result = $conn->query($sql);
?>

<div class="container mt-5">

    <div class="card shadow p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Quản lý tài khoản</h2>

            <a href="add_user.php" class="btn btn-success">
                ➕ Thêm tài khoản
            </a>
        </div>

        <table class="table table-bordered table-hover align-middle bg-white">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th width="280">Thao tác</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($result->num_rows > 0): ?>

                <?php while($row = $result->fetch_assoc()): ?>

                    <tr>

                        <td><?= $row['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($row['full_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['email']) ?>
                        </td>

                        <!-- ROLE -->

                        <td>

                            <?php if ($row['role'] == 'admin'): ?>

                                <span class="badge bg-danger">
                                    Admin
                                </span>

                            <?php elseif ($row['role'] == 'teacher'): ?>

                                <span class="badge bg-primary">
                                    Giáo viên
                                </span>

                            <?php else: ?>

                                <span class="badge bg-success">
                                    Học sinh
                                </span>

                            <?php endif; ?>

                        </td>

                        <!-- STATUS -->

                        <td>

                            <?php if ($row['status'] == 'pending'): ?>

                                <span class="badge bg-warning text-dark">
                                    Chờ duyệt
                                </span>

                            <?php elseif ($row['status'] == 'active'): ?>

                                <span class="badge bg-success">
                                    Hoạt động
                                </span>

                            <?php else: ?>

                                <span class="badge bg-danger">
                                    Bị khóa
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>
                            <?= $row['created_at'] ?>
                        </td>

                        <!-- ACTION -->

                        <td>

                            <!-- Duyệt -->

                            <?php if ($row['status'] == 'pending'): ?>

                                <a href="approve_user.php?id=<?= $row['id'] ?>"
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('Duyệt tài khoản này?')">

                                   Duyệt
                                </a>

                            <?php endif; ?>

                            <!-- Khóa -->

                            <?php if ($row['status'] == 'active'): ?>

                                <a href="block_user.php?id=<?= $row['id'] ?>"
                                   class="btn btn-secondary btn-sm"
                                   onclick="return confirm('Khóa tài khoản này?')">

                                   Khóa
                                </a>

                            <?php endif; ?>

                            <!-- Mở khóa -->

                            <?php if ($row['status'] == 'blocked'): ?>

                                <a href="unblock_user.php?id=<?= $row['id'] ?>"
                                   class="btn btn-info btn-sm"
                                   onclick="return confirm('Mở khóa tài khoản này?')">

                                   Mở khóa
                                </a>

                            <?php endif; ?>

                            <!-- Sửa -->

                            <a href="edit_user.php?id=<?= $row['id'] ?>"
                               class="btn btn-warning btn-sm">

                               Sửa
                            </a>

                            <!-- Xóa -->

                            <a href="delete_user.php?id=<?= $row['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Bạn có chắc muốn xóa tài khoản này không?')">

                               Xóa
                            </a>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>

                    <td colspan="7" class="text-center text-danger">

                        Chưa có tài khoản nào.

                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

        <a href="dashboard.php" class="btn btn-secondary">

            ← Quay lại Dashboard

        </a>

    </div>

</div>

<?php include '../includes/footer.php'; ?>