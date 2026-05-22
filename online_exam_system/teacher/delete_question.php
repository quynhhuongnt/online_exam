<?php
include '../includes/auth.php';
include '../config/db.php';

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    // Soft delete
    $sql = "
        UPDATE questions
        SET deleted = 1
        WHERE id = $id
    ";

    if ($conn->query($sql) === TRUE) {

        header("Location: questions.php");
        exit();

    } else {

        echo "Lỗi xóa: " . $conn->error;
    }
}
?>